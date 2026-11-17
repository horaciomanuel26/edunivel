<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_delete_a_category(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), ['nome' => 'Marketing digital'])
            ->assertRedirect(route('admin.categories.index'));

        $categoria = Category::query()->where('nome', 'Marketing digital')->sole();

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Marketing digital');

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $categoria))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }

    public function test_admin_can_not_create_a_duplicated_category(): void
    {
        $admin = User::factory()->admin()->create();
        Category::create(['nome' => 'Design']);

        $this->actingAs($admin)
            ->from(route('admin.categories.index'))
            ->post(route('admin.categories.store'), ['nome' => 'Design'])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('nome');

        $this->assertDatabaseCount('categorias', 1);
    }

    public function test_renaming_a_category_updates_its_courses(): void
    {
        $admin = User::factory()->admin()->create();
        $categoria = Category::create(['nome' => 'Programação']);
        $curso = $this->criarCurso(['category' => 'Programação']);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $categoria), ['nome' => 'Programação Web'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSame('Programação Web', $categoria->fresh()->nome);
        $this->assertSame('Programação Web', $curso->fresh()->category);
    }

    public function test_category_with_courses_can_not_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $categoria = Category::create(['nome' => 'Escritório']);
        $this->criarCurso(['category' => 'Escritório']);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $categoria))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categorias', ['id' => $categoria->id]);
    }

    public function test_admin_can_list_formadores_and_suspend_or_reactivate_them(): void
    {
        $admin = User::factory()->admin()->create();
        $formador = User::factory()->create([
            'name' => 'Carla Formadora',
            'role' => 'formador',
            'formador_code' => 'FORM-0007',
            'status' => 'ativo',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.instructors.index'))
            ->assertOk()
            ->assertSee('Carla Formadora')
            ->assertSee('FORM-0007');

        $this->actingAs($admin)
            ->post(route('admin.students.status', $formador))
            ->assertRedirect();

        $this->assertSame('suspenso', $formador->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.students.status', $formador))
            ->assertRedirect();

        $this->assertSame('ativo', $formador->fresh()->status);
    }

    public function test_admin_can_upload_and_remove_a_course_cover(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        Category::create(['nome' => 'Design']);

        $this->actingAs($admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Curso com capa',
                'category' => 'Design',
                'instructor' => 'Ana Domingos',
                'hours' => 8,
                'price' => 15000,
                'description' => 'Curso de design.',
                'active' => 1,
                'cover' => UploadedFile::fake()->create('capa.jpg', 200, 'image/jpeg'),
            ])
            ->assertSessionHasNoErrors();

        $curso = Course::query()->where('title', 'Curso com capa')->sole();

        $this->assertNotNull($curso->cover_path);
        Storage::disk('public')->assertExists($curso->cover_path);

        $caminho = $curso->cover_path;

        $this->actingAs($admin)
            ->put(route('admin.courses.update', $curso), [
                'title' => $curso->title,
                'category' => $curso->category,
                'instructor' => $curso->instructor,
                'hours' => $curso->hours,
                'price' => $curso->price,
                'description' => $curso->description,
                'active' => 1,
                'remove_cover' => 1,
            ])
            ->assertSessionHasNoErrors();

        $this->assertNull($curso->fresh()->cover_path);
        Storage::disk('public')->assertMissing($caminho);
    }

    public function test_course_requires_a_category_created_by_the_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.courses.create'))
            ->post(route('admin.courses.store'), [
                'title' => 'Curso sem categoria',
                'category' => 'Categoria inexistente',
                'instructor' => 'Ana Domingos',
                'hours' => 8,
                'price' => 15000,
                'description' => 'Curso de teste.',
                'active' => 1,
            ])
            ->assertRedirect(route('admin.courses.create'))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('cursos', 0);
    }

    public function test_admin_course_forms_render_the_category_select(): void
    {
        $admin = User::factory()->admin()->create();
        Category::create(['nome' => 'Design']);

        $this->actingAs($admin)
            ->get(route('admin.courses.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.courses.create'))
            ->assertOk()
            ->assertSee('Design')
            ->assertSee('Capa do curso');
    }

    /**
     * @param  array<string, mixed>  $override
     */
    private function criarCurso(array $override = []): Course
    {
        return Course::create(array_merge([
            'slug' => 'curso-de-teste',
            'title' => 'Curso de teste',
            'category' => 'Programação',
            'instructor' => 'Carlos Mateus',
            'hours' => 8,
            'price' => 1000,
            'description' => null,
            'active' => true,
        ], $override));
    }
}
