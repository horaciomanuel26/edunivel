<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\CertificateLayout;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_the_certificate_layout(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.certificate-layout.edit'))
            ->assertOk()
            ->assertSee('Layout do certificado');

        $this->actingAs($admin)
            ->put(route('admin.certificate-layout.update'), $this->dadosLayout([
                'title' => 'Diploma',
                'orientation' => 'portrait',
                'show_qr' => 0,
                'student_signature_label' => 'Assinado digitalmente',
            ]))
            ->assertRedirect(route('admin.certificate-layout.edit'))
            ->assertSessionHas('status');

        $layout = CertificateLayout::current();

        $this->assertSame('Diploma', $layout->title);
        $this->assertSame('portrait', $layout->orientation);
        $this->assertFalse($layout->show_qr);
        $this->assertTrue($layout->show_logo);
        $this->assertTrue($layout->show_description);
        $this->assertTrue($layout->show_hours);
        $this->assertTrue($layout->show_student_signature);
        $this->assertSame('Assinado digitalmente', $layout->student_signature_label);
    }

    public function test_admin_cannot_save_an_invalid_color(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.certificate-layout.update'), $this->dadosLayout([
                'primary_color' => 'vermelho',
            ]))
            ->assertRedirect()
            ->assertSessionHasErrors('primary_color');
    }

    public function test_student_can_download_the_certificate_as_a_pdf(): void
    {
        [$aluno, $curso] = $this->cursoConcluido();

        $resposta = $this->actingAs($aluno)
            ->get(route('certificates.download', $curso));

        $resposta->assertOk();
        $resposta->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString(
            'attachment; filename="certificado-',
            (string) $resposta->headers->get('Content-Disposition')
        );
        $this->assertStringStartsWith('%PDF', (string) $resposta->getContent());
    }

    public function test_student_can_open_the_certificate_inline(): void
    {
        [$aluno, $curso] = $this->cursoConcluido();

        $resposta = $this->actingAs($aluno)
            ->get(route('certificates.pdf', $curso));

        $resposta->assertOk();
        $this->assertStringContainsString(
            'inline; filename="certificado-',
            (string) $resposta->headers->get('Content-Disposition')
        );
    }

    public function test_student_cannot_download_before_finishing_all_lessons(): void
    {
        [$aluno, $curso] = $this->cursoConcluido(false);

        $this->actingAs($aluno)
            ->get(route('certificates.download', $curso))
            ->assertRedirect(route('classroom', $curso))
            ->assertSessionHas('error');
    }

    public function test_certificate_page_shows_digital_issuer_and_participant_name(): void
    {
        [$aluno, $curso] = $this->cursoConcluido();
        Certificate::forEnrollment(Enrollment::firstOrFail());

        $this->actingAs($aluno)
            ->get(route('certificates.show', $curso))
            ->assertOk()
            ->assertSee('Emitido digitalmente por')
            ->assertSee($aluno->name);
    }

    public function test_certificate_text_replaces_all_placeholders(): void
    {
        [$aluno, $curso] = $this->cursoConcluido();
        $matricula = Enrollment::firstOrFail();
        $certificado = Certificate::forEnrollment($matricula);

        $texto = certificate_text(
            '{aluno}|{curso}|{descricao}|{horas}|{formador}|{codigo}',
            $certificado
        );

        $this->assertStringContainsString($aluno->name, $texto);
        $this->assertStringContainsString($curso->title, $texto);
        $this->assertStringContainsString($curso->description, $texto);
        $this->assertStringContainsString('4', $texto);
        $this->assertStringContainsString($curso->instructor, $texto);
        $this->assertStringContainsString($certificado->code, $texto);
    }

    public function test_guest_cannot_download_a_certificate(): void
    {
        $curso = $this->criarCurso();

        $this->get(route('certificates.download', $curso))
            ->assertRedirect(route('login'));
    }

    /**
     * @param  array<string, mixed>  $substituicoes
     * @return array<string, mixed>
     */
    private function dadosLayout(array $substituicoes = []): array
    {
        return array_merge([
            'orientation' => 'landscape',
            'frame_style' => 'double',
            'title' => 'Certificado',
            'eyebrow' => 'Certificado de conclusão',
            'lead' => 'Certifica-se que',
            'body' => 'concluiu o curso {curso}.',
            'primary_color' => '#35015d',
            'accent_color' => '#ab43fb',
            'show_logo' => 1,
            'logo' => 'assets/logo-cor.png',
            'show_qr' => 1,
            'show_code' => 1,
            'show_description' => 1,
            'show_hours' => 1,
            'show_signatures' => 1,
            'show_student_signature' => 1,
            'signature_left' => 'Direção pedagógica',
            'signature_right' => '{formador}',
            'student_signature_label' => 'Assinatura do participante',
            'footer' => '',
            'title_size' => 30,
            'name_size' => 24,
        ], $substituicoes);
    }

    /**
     * @return array{0: User, 1: Course}
     */
    private function cursoConcluido(bool $concluido = true): array
    {
        $aluno = User::factory()->create(['role' => 'aluno', 'status' => 'ativo']);
        $curso = $this->criarCurso();

        $aula = Lesson::create([
            'course_id' => $curso->id,
            'position' => 1,
            'title' => 'Aula de teste',
            'youtube_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
        ]);

        Enrollment::create([
            'user_id' => $aluno->id,
            'course_id' => $curso->id,
            'price_paid' => $curso->price,
        ]);

        if ($concluido) {
            LessonProgress::create([
                'user_id' => $aluno->id,
                'lesson_id' => $aula->id,
                'completed_at' => now(),
            ]);
        }

        return [$aluno, $curso];
    }

    private function criarCurso(): Course
    {
        return Course::create([
            'slug' => 'curso-de-teste-certificado',
            'title' => 'Curso de teste',
            'description' => 'Formação de teste sobre Laravel.',
            'category' => 'Teste',
            'instructor' => 'Formador de teste',
            'hours' => 4,
            'price' => 10000,
            'active' => true,
        ]);
    }
}
