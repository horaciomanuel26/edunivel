<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['phone' => '900000000'],
            [
                'name' => 'Administrador',
                'email' => 'admin@edunivel.ao',
                'province' => 'Cabinda',
                'role' => 'admin',
                'status' => 'ativo',
                'balance' => 0,
                'password' => 'password',
            ]
        );

        $maria = User::updateOrCreate(
            ['phone' => '923000111'],
            [
                'name' => 'Maria Fernandes',
                'email' => null,
                'province' => 'Luanda',
                'role' => 'aluno',
                'status' => 'ativo',
                'balance' => 17000,
                'password' => 'password',
            ]
        );

        $joao = User::updateOrCreate(
            ['phone' => '924000222'],
            [
                'name' => 'João Kiala',
                'email' => null,
                'province' => 'Huíla',
                'role' => 'aluno',
                'status' => 'ativo',
                'balance' => 18000,
                'password' => 'password',
            ]
        );

        foreach (['Programação', 'Design', 'Escritório'] as $nome) {
            Category::firstOrCreate(['nome' => $nome]);
        }

        $courses = [
            [
                'slug' => 'laravel-para-iniciantes',
                'title' => 'Laravel para iniciantes',
                'category' => 'Programação',
                'instructor' => 'Carlos Mateus',
                'hours' => 12,
                'price' => 18000,
                'description' => 'Instala o Laravel, cria rotas, controladores, views Blade e modelos Eloquent, do zero até ao primeiro projeto funcional.',
                'lessons' => [
                    'Instalação e primeiro projeto',
                    'Rotas e controladores',
                    'Blade e layouts',
                    'Eloquent e migrações',
                ],
            ],
            [
                'slug' => 'design-para-redes-sociais',
                'title' => 'Design para redes sociais',
                'category' => 'Design',
                'instructor' => 'Ana Domingos',
                'hours' => 8,
                'price' => 15000,
                'description' => 'Princípios de composição, cor e tipografia aplicados a publicações para Instagram e Facebook.',
                'lessons' => [
                    'Composição e grelha',
                    'Cor e tipografia',
                    'Publicações que convertem',
                ],
            ],
            [
                'slug' => 'excel-do-basico-ao-avancado',
                'title' => 'Excel do básico ao avançado',
                'category' => 'Escritório',
                'instructor' => 'Paulo Kiala',
                'hours' => 10,
                'price' => 12000,
                'description' => 'Fórmulas, tabelas dinâmicas, gráficos e automação com macros para o dia a dia profissional.',
                'lessons' => [
                    'Fórmulas essenciais',
                    'Tabelas dinâmicas',
                    'Gráficos e macros',
                ],
            ],
        ];

        $models = [];

        foreach ($courses as $data) {
            $lessons = $data['lessons'];
            unset($data['lessons']);

            $course = Course::updateOrCreate(
                ['slug' => $data['slug']],
                $data + ['active' => true]
            );

            foreach ($lessons as $index => $title) {
                Lesson::updateOrCreate(
                    ['course_id' => $course->id, 'position' => $index + 1],
                    ['title' => $title, 'youtube_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ']
                );
            }

            $models[$course->slug] = $course;
        }

        $laravel = $models['laravel-para-iniciantes'];
        $design = $models['design-para-redes-sociais'];
        $excel = $models['excel-do-basico-ao-avancado'];

        /*
         * Matrícula em andamento: Maria, curso de Laravel (2 de 4 aulas).
         */
        $mariaLaravel = Enrollment::updateOrCreate(
            ['user_id' => $maria->id, 'course_id' => $laravel->id],
            ['price_paid' => $laravel->price, 'enrolled_at' => now()->subDays(21)]
        );

        foreach ($laravel->lessons()->take(2)->get() as $lesson) {
            LessonProgress::updateOrCreate(
                ['user_id' => $maria->id, 'lesson_id' => $lesson->id],
                ['completed_at' => now()->subDays(15)]
            );
        }

        /*
         * Curso concluído: Maria, curso de Design (todas as aulas + certificado).
         */
        Enrollment::updateOrCreate(
            ['user_id' => $maria->id, 'course_id' => $design->id],
            ['price_paid' => $design->price, 'enrolled_at' => now()->subMonths(2)]
        );

        foreach ($design->lessons as $lesson) {
            LessonProgress::updateOrCreate(
                ['user_id' => $maria->id, 'lesson_id' => $lesson->id],
                ['completed_at' => now()->subDays(10)]
            );
        }

        $designEnrollment = Enrollment::where('user_id', $maria->id)->where('course_id', $design->id)->firstOrFail();
        $certificate = Certificate::forEnrollment($designEnrollment);
        $certificate->forceFill(['issued_at' => now()->subDays(9)])->save();

        /*
         * Matrícula iniciada: João, curso de Excel (1 de 3 aulas).
         */
        Enrollment::updateOrCreate(
            ['user_id' => $joao->id, 'course_id' => $excel->id],
            ['price_paid' => $excel->price, 'enrolled_at' => now()->subDays(5)]
        );

        LessonProgress::updateOrCreate(
            ['user_id' => $joao->id, 'lesson_id' => $excel->lessons()->first()->id],
            ['completed_at' => now()->subDays(3)]
        );

        /*
         * Movimentos de exemplo, espalhados por três meses para os gráficos.
         */
        Transaction::forceCreate([
            'user_id' => $maria->id,
            'type' => 'carga',
            'amount' => 50000,
            'description' => 'Carregamento Express',
            'method' => config('brand.payment'),
            'status' => 'concluido',
            'created_at' => now()->subMonths(2),
            'updated_at' => now()->subMonths(2),
        ]);

        Transaction::forceCreate([
            'user_id' => $maria->id,
            'course_id' => $design->id,
            'type' => 'compra',
            'amount' => $design->price,
            'description' => $design->title,
            'method' => config('brand.wallet'),
            'status' => 'concluido',
            'created_at' => now()->subMonths(2)->addHour(),
            'updated_at' => now()->subMonths(2)->addHour(),
        ]);

        Transaction::forceCreate([
            'user_id' => $maria->id,
            'course_id' => $laravel->id,
            'type' => 'compra',
            'amount' => $laravel->price,
            'description' => $laravel->title,
            'method' => config('brand.wallet'),
            'status' => 'concluido',
            'created_at' => now()->subDays(21),
            'updated_at' => now()->subDays(21),
        ]);

        Transaction::forceCreate([
            'user_id' => $joao->id,
            'type' => 'carga',
            'amount' => 30000,
            'description' => 'Carregamento Express',
            'method' => config('brand.payment'),
            'status' => 'concluido',
            'created_at' => now()->subDays(6),
            'updated_at' => now()->subDays(6),
        ]);

        Transaction::forceCreate([
            'user_id' => $joao->id,
            'course_id' => $excel->id,
            'type' => 'compra',
            'amount' => $excel->price,
            'description' => $excel->title,
            'method' => config('brand.wallet'),
            'status' => 'concluido',
            'created_at' => now()->subDays(5),
            'updated_at' => now()->subDays(5),
        ]);

        Transaction::forceCreate([
            'user_id' => $joao->id,
            'type' => 'carga',
            'amount' => 10000,
            'description' => 'Carregamento Express',
            'method' => config('brand.payment'),
            'status' => 'pendente',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ]);

        $this->command?->info('Contas de demonstração:');
        $this->command?->line('  Admin: 900000000 / password');
        $this->command?->line('  Aluna: 923000111 / password');
        $this->command?->line('  Aluno: 924000222 / password');
        $this->command?->line('Certificado de exemplo: '.$certificate->code);
    }
}
