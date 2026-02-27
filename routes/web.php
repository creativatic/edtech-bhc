<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\Admin\QuestionController;

// Colaborador / Instructor
use App\Http\Controllers\Colaborador\CourseController as ColaboradorCourseController;
use App\Http\Controllers\Colaborador\VideoController as ColaboradorVideoController;
use App\Http\Controllers\Colaborador\EvaluationController;

/*
|--------------------------------------------------------------------------
| Redirect raíz
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| Autenticación (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Rutas protegidas
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMINISTRADOR
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->middleware('role:administrador')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('users', UserController::class);

            Route::resource('courses', AdminCourseController::class);

            Route::get('courses/{course}/assign-users',
                [AdminCourseController::class, 'showAssignUsers']
            )->name('courses.assign-users.form');

            Route::post('courses/{course}/assign-users',
                [AdminCourseController::class, 'assignUsers']
            )->name('courses.assign-users');

            // Secciones
            Route::post('courses/{course}/sections', [SectionController::class, 'store'])
                ->name('sections.store');
            Route::put('sections/{section}', [SectionController::class, 'update'])
                ->name('sections.update');
            Route::delete('sections/{section}', [SectionController::class, 'destroy'])
                ->name('sections.destroy');

            // Videos
            Route::post('sections/{section}/videos', [AdminVideoController::class, 'store'])
                ->name('videos.store');
            Route::put('videos/{video}', [AdminVideoController::class, 'update'])
                ->name('videos.update');
            Route::delete('videos/{video}', [AdminVideoController::class, 'destroy'])
                ->name('videos.destroy');

            // Preguntas (balotario)
            Route::prefix('courses/{course}/questions')->name('questions.')->group(function () {
                Route::get('/', [QuestionController::class, 'index'])->name('index');
                Route::get('/create', [QuestionController::class, 'create'])->name('create');
                Route::post('/', [QuestionController::class, 'store'])->name('store');
            });

            Route::get('questions/{question}/edit', [QuestionController::class, 'edit'])
                ->name('questions.edit');
            Route::put('questions/{question}', [QuestionController::class, 'update'])
                ->name('questions.update');
            Route::delete('questions/{question}', [QuestionController::class, 'destroy'])
                ->name('questions.destroy');
        });

    /*
    |--------------------------------------------------------------------------
    | COLABORADOR / INSTRUCTOR
    |--------------------------------------------------------------------------
    */
    Route::prefix('colaborador')
        ->middleware('role:colaborador|instructor')
        ->name('colaborador.')
        ->group(function () {

            // Cursos
            Route::get('/cursos', [ColaboradorCourseController::class, 'index'])
                ->name('courses.index');

            Route::get('/cursos/{course}', [ColaboradorCourseController::class, 'show'])
                ->name('courses.show');

            // Videos
            Route::get('/videos/{video}', [ColaboradorVideoController::class, 'show'])
                ->name('videos.show');
            Route::post('/videos/{video}/progress', [ColaboradorVideoController::class, 'updateProgress'])
                ->name('videos.progress');
            Route::post('/videos/{video}/complete', [ColaboradorVideoController::class, 'complete'])
                ->middleware('auth');

            // Evaluaciones
            Route::prefix('cursos/{course}/evaluacion')->name('evaluations.')->group(function () {
            Route::get('/', [EvaluationController::class, 'show'])->name('show');
            Route::post('/iniciar', [EvaluationController::class, 'start'])->name('start');
            Route::get('/rendir', [EvaluationController::class, 'take'])->name('take');
            Route::post('/enviar', [EvaluationController::class, 'submit'])->name('submit');
            //Route::post('/colaborador/cursos/{course}/evaluacion', [EvaluationController::class, 'submit'])->name('colaborador.evaluations.submit');
            Route::get('/resultados', [EvaluationController::class, 'results'])->name('results');

        });
    });




    /*
    |--------------------------------------------------------------------------
    | PERFIL
    |--------------------------------------------------------------------------
    */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
});
