<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\ClassroomController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\PurchaseController;
use App\Http\Controllers\Student\WalletController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Área pública
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/cursos', [CourseController::class, 'index'])->name('courses.index');
Route::get('/cursos/{curso}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/verificar/{codigo?}', [VerificationController::class, 'show'])->name('certificates.verify');

/*
|--------------------------------------------------------------------------
| Área do aluno
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/meus', [DashboardController::class, 'index'])->name('meus');

    Route::get('/carteira', [WalletController::class, 'index'])->name('wallet');
    Route::post('/carteira', [WalletController::class, 'topUp'])->name('wallet.topup');

    Route::post('/cursos/{curso}/comprar', [PurchaseController::class, 'store'])->name('courses.buy');

    Route::get('/sala/{curso}', [ClassroomController::class, 'show'])->name('classroom');
    Route::post('/sala/{curso}/aula/{aula}', [ClassroomController::class, 'toggle'])->name('classroom.toggle');

    Route::get('/certificado/{curso}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificado/{curso}/pdf', [CertificateController::class, 'pdf'])->name('certificates.pdf');

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/perfil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Área de administração
|--------------------------------------------------------------------------
| As rotas de cursos são declaradas antes do "catch-all" /admin/{seccao},
| para que /admin/cursos não seja interpretado como uma secção.
*/

Route::middleware(['auth', 'active', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/cursos', [AdminCourseController::class, 'index'])->name('courses.index');
        Route::get('/cursos/novo', [AdminCourseController::class, 'create'])->name('courses.create');
        Route::post('/cursos', [AdminCourseController::class, 'store'])->name('courses.store');
        Route::get('/cursos/{curso}/editar', [AdminCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/cursos/{curso}', [AdminCourseController::class, 'update'])->name('courses.update');
        Route::delete('/cursos/{curso}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');

        Route::post('/cursos/{curso}/aulas', [AdminCourseController::class, 'storeLesson'])->name('lessons.store');
        Route::put('/cursos/{curso}/aulas/{aula}', [AdminCourseController::class, 'updateLesson'])->name('lessons.update');
        Route::delete('/cursos/{curso}/aulas/{aula}', [AdminCourseController::class, 'destroyLesson'])->name('lessons.destroy');

        Route::get('/relatorios/{relatorio}', [AdminController::class, 'pdf'])->name('pdf');

        Route::get('/{seccao}', [AdminController::class, 'section'])->name('section');
        Route::get('/{seccao}/csv', [AdminController::class, 'csv'])->name('csv');

        Route::post('/alunos/{aluno}/estado', [AdminController::class, 'toggleStatus'])->name('students.status');
    });

require __DIR__.'/auth.php';
