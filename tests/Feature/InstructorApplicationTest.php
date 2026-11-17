<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\InstructorApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstructorApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_the_application_form(): void
    {
        $aluno = User::factory()->create();

        $this->actingAs($aluno)
            ->get(route('formador.candidatura'))
            ->assertOk()
            ->assertSee('Quero ser formador');
    }

    public function test_student_can_submit_an_application_with_a_certificate(): void
    {
        Storage::fake('local');

        $aluno = User::factory()->create();

        $this->actingAs($aluno)
            ->post(route('formador.candidatura.store'), $this->dadosCandidatura([
                'certificado' => UploadedFile::fake()->create('certificado.pdf', 100, 'application/pdf'),
            ]))
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors();

        $candidatura = InstructorApplication::query()->sole();

        $this->assertSame($aluno->id, $candidatura->user_id);
        $this->assertSame(InstructorApplication::ESTADO_PENDENTE, $candidatura->estado);
        $this->assertNotNull($candidatura->certificado_path);

        Storage::disk('local')->assertExists($candidatura->certificado_path);
    }

    public function test_application_requires_a_certificate(): void
    {
        $aluno = User::factory()->create();

        $this->actingAs($aluno)
            ->from(route('formador.candidatura'))
            ->post(route('formador.candidatura.store'), $this->dadosCandidatura())
            ->assertRedirect(route('formador.candidatura'))
            ->assertSessionHasErrors('certificado');

        $this->assertDatabaseCount('candidaturas_formador', 0);
    }

    public function test_student_can_not_submit_two_pending_applications(): void
    {
        Storage::fake('local');

        $aluno = User::factory()->create();

        $this->criarCandidatura($aluno, InstructorApplication::ESTADO_PENDENTE);

        $this->actingAs($aluno)
            ->post(route('formador.candidatura.store'), $this->dadosCandidatura([
                'certificado' => UploadedFile::fake()->create('certificado.pdf', 100, 'application/pdf'),
            ]))
            ->assertRedirect(route('profile.edit'));

        $this->assertDatabaseCount('candidaturas_formador', 1);
    }

    public function test_admin_can_view_the_applications_list_and_detail(): void
    {
        $admin = User::factory()->admin()->create();
        $aluno = User::factory()->create();
        $candidatura = $this->criarCandidatura($aluno);

        $this->actingAs($admin)
            ->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee($candidatura->nome_completo);

        $this->actingAs($admin)
            ->get(route('admin.applications.show', $candidatura))
            ->assertOk()
            ->assertSee('Aprovar candidatura')
            ->assertSee('Rejeitar candidatura');
    }

    public function test_admin_can_approve_an_application(): void
    {
        $admin = User::factory()->admin()->create();
        $aluno = User::factory()->create();
        $candidatura = $this->criarCandidatura($aluno);

        $this->actingAs($admin)
            ->post(route('admin.applications.approve', $candidatura))
            ->assertRedirect(route('admin.applications.index'));

        $aluno->refresh();
        $candidatura->refresh();

        $this->assertSame('formador', $aluno->role);
        $this->assertSame('FORM-0001', $aluno->formador_code);
        $this->assertSame(InstructorApplication::ESTADO_APROVADO, $candidatura->estado);
        $this->assertNotNull($candidatura->analisado_em);
    }

    public function test_admin_can_reject_an_application_with_a_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $aluno = User::factory()->create();
        $candidatura = $this->criarCandidatura($aluno);

        $this->actingAs($admin)
            ->post(route('admin.applications.reject', $candidatura), [
                'motivo_rejeicao' => 'O certificado está ilegível.',
            ])
            ->assertRedirect(route('admin.applications.index'));

        $candidatura->refresh();

        $this->assertSame(InstructorApplication::ESTADO_REJEITADO, $candidatura->estado);
        $this->assertSame('O certificado está ilegível.', $candidatura->motivo_rejeicao);
        $this->assertSame('aluno', $aluno->fresh()->role);
    }

    public function test_rejection_requires_a_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $aluno = User::factory()->create();
        $candidatura = $this->criarCandidatura($aluno);

        $this->actingAs($admin)
            ->from(route('admin.applications.show', $candidatura))
            ->post(route('admin.applications.reject', $candidatura), [
                'motivo_rejeicao' => '',
            ])
            ->assertRedirect(route('admin.applications.show', $candidatura))
            ->assertSessionHasErrors('motivo_rejeicao');

        $this->assertSame(InstructorApplication::ESTADO_PENDENTE, $candidatura->fresh()->estado);
    }

    public function test_rejected_student_sees_the_reason_and_can_apply_again(): void
    {
        Storage::fake('local');

        $aluno = User::factory()->create();
        $candidatura = $this->criarCandidatura($aluno, InstructorApplication::ESTADO_REJEITADO, [
            'motivo_rejeicao' => 'Falta o ano do certificado.',
        ]);

        $this->actingAs($aluno)
            ->get(route('formador.candidatura'))
            ->assertOk()
            ->assertSee('Falta o ano do certificado.');

        $this->actingAs($aluno)
            ->post(route('formador.candidatura.store'), $this->dadosCandidatura([
                'certificado' => UploadedFile::fake()->create('certificado.pdf', 100, 'application/pdf'),
            ]))
            ->assertRedirect(route('profile.edit'));

        $this->assertDatabaseCount('candidaturas_formador', 2);
    }

    public function test_only_admins_can_view_the_application_certificate(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $aluno = User::factory()->create();
        $candidatura = $this->criarCandidatura($aluno);

        $this->get(route('admin.applications.certificate', $candidatura))
            ->assertRedirect(route('login'));

        $this->actingAs($aluno)
            ->get(route('admin.applications.certificate', $candidatura))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.applications.certificate', $candidatura))
            ->assertOk();
    }

    public function test_students_can_not_access_the_formador_area(): void
    {
        $aluno = User::factory()->create();

        $this->actingAs($aluno)
            ->get(route('formador.dashboard'))
            ->assertForbidden();
    }

    public function test_formador_can_create_and_manage_their_own_courses(): void
    {
        $formador = User::factory()->create([
            'role' => 'formador',
            'formador_code' => 'FORM-0001',
        ]);

        Category::firstOrCreate(['nome' => 'Programação']);

        $this->actingAs($formador)
            ->get(route('formador.dashboard'))
            ->assertOk();

        $this->actingAs($formador)
            ->get(route('formador.courses.create'))
            ->assertOk()
            ->assertSee('Capa do curso');

        $this->actingAs($formador)
            ->post(route('formador.courses.store'), [
                'title' => 'Curso de Teste',
                'category' => 'Programação',
                'hours' => 8,
                'price' => 5000,
                'description' => 'Descrição do curso.',
                'active' => 1,
            ])
            ->assertSessionHasNoErrors();

        $curso = Course::query()->where('title', 'Curso de Teste')->sole();

        $this->assertSame($formador->id, $curso->formador_id);
        $this->assertSame($formador->name, $curso->instructor);

        $this->actingAs($formador)
            ->get(route('formador.courses.edit', $curso))
            ->assertOk();
    }

    public function test_formador_can_not_manage_another_formadors_course(): void
    {
        $formador = User::factory()->create([
            'role' => 'formador',
            'formador_code' => 'FORM-0001',
        ]);

        $outro = User::factory()->create([
            'role' => 'formador',
            'formador_code' => 'FORM-0002',
        ]);

        $curso = Course::create([
            'formador_id' => $outro->id,
            'slug' => 'curso-do-outro',
            'title' => 'Curso do Outro',
            'category' => 'Programação',
            'instructor' => $outro->name,
            'hours' => 8,
            'price' => 0,
            'description' => null,
            'active' => true,
        ]);

        $this->actingAs($formador)
            ->get(route('formador.courses.edit', $curso))
            ->assertForbidden();

        $this->actingAs($formador)
            ->delete(route('formador.courses.destroy', $curso))
            ->assertForbidden();

        $this->assertDatabaseHas('cursos', ['id' => $curso->id]);
    }

    /**
     * @return array<string, mixed>
     */
    private function dadosCandidatura(array $override = []): array
    {
        return array_merge([
            'nome_completo' => 'Ana Formadora',
            'bi' => '000000000LA000',
            'data_nascimento' => '1990-05-10',
            'genero' => 'Feminino',
            'provincia' => 'Luanda',
            'municipio' => 'Belas',
            'telefone' => '923 000 111',
            'email' => 'ana@example.com',
            'area_atuacao' => 'Programação',
            'apresentacao' => 'Tenho experiência a formar jovens em programação.',
            'certificado_entidade' => 'INEFOP',
            'certificado_ano' => 2022,
        ], $override);
    }

    private function criarCandidatura(
        User $aluno,
        string $estado = InstructorApplication::ESTADO_PENDENTE,
        array $extra = []
    ): InstructorApplication {
        Storage::fake('local');
        Storage::disk('local')->put('candidaturas/'.$aluno->id.'/certificado.pdf', 'conteudo');

        return $aluno->instructorApplications()->create(array_merge([
            'nome_completo' => $aluno->name,
            'bi' => '000000000LA000',
            'data_nascimento' => '1990-05-10',
            'genero' => 'Feminino',
            'provincia' => 'Luanda',
            'municipio' => 'Belas',
            'telefone' => $aluno->phone,
            'email' => null,
            'area_atuacao' => 'Programação',
            'apresentacao' => 'Tenho experiência a formar jovens em programação.',
            'certificado_path' => 'candidaturas/'.$aluno->id.'/certificado.pdf',
            'certificado_entidade' => 'INEFOP',
            'certificado_ano' => 2022,
            'estado' => $estado,
        ], $extra));
    }
}
