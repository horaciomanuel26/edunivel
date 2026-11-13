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
Route::get('/cursos/{course}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/verificar/{code?}', [VerificationController::class, 'show'])->name('certificates.verify');

/*
|--------------------------------------------------------------------------
| Área do aluno
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/meus', [DashboardController::class, 'index'])->name('meus');

    Route::get('/carteira', [WalletController::class, 'index'])->name('wallet');
    Route::post('/carteira', [WalletController::class, 'topUp'])->name('wallet.topup');

    Route::post('/cursos/{course}/comprar', [PurchaseController::class, 'store'])->name('courses.buy');

    Route::get('/sala/{course}', [ClassroomController::class, 'show'])->name('classroom');
    Route::post('/sala/{course}/aula/{lesson}', [ClassroomController::class, 'toggle'])->name('classroom.toggle');

    Route::get('/certificado/{course}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificado/{course}/pdf', [CertificateController::class, 'pdf'])->name('certificates.pdf');

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/perfil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Área de administração
|--------------------------------------------------------------------------
| As rotas de cursos são declaradas antes do "catch-all" /admin/{section},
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
        Route::get('/cursos/{course}/editar', [AdminCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/cursos/{course}', [AdminCourseController::class, 'update'])->name('courses.update');
        Route::delete('/cursos/{course}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');

        Route::post('/cursos/{course}/aulas', [AdminCourseController::class, 'storeLesson'])->name('lessons.store');
        Route::put('/cursos/{course}/aulas/{lesson}', [AdminCourseController::class, 'updateLesson'])->name('lessons.update');
        Route::delete('/cursos/{course}/aulas/{lesson}', [AdminCourseController::class, 'destroyLesson'])->name('lessons.destroy');

        Route::get('/relatorios/{report}', [AdminController::class, 'pdf'])->name('pdf');

        Route::get('/{section}', [AdminController::class, 'section'])->name('section');
        Route::get('/{section}/csv', [AdminController::class, 'csv'])->name('csv');

        Route::post('/alunos/{user}/estado', [AdminController::class, 'toggleStatus'])->name('students.status');
    });

require __DIR__.'/auth.php';
