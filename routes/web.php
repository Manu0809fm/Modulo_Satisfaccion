<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Evaluacion\Satisfaccion\SurveyController;
use App\Http\Controllers\Evaluacion\Satisfaccion\ResponseController;
use App\Http\Controllers\Evaluacion\Satisfaccion\ReportController;
use App\Http\Controllers\Evaluacion\Satisfaccion\QuestionController;

// 🧠 CRUD de encuestas
Route::get('/surveys', [SurveyController::class, 'index']);
Route::get('/surveys/{id}', [SurveyController::class, 'show']);
Route::post('/surveys', [SurveyController::class, 'store']);
Route::put('/surveys/{id}', [SurveyController::class, 'update']);
Route::delete('/surveys/{id}', [SurveyController::class, 'destroy']);

// 📋 Obtener encuesta con preguntas (para el frontend)
Route::get('/surveys/{id}/questions', [ResponseController::class, 'show']);

// 🧾 Enviar respuestas de encuesta
Route::post('/surveys/{id}/responses', [ResponseController::class, 'store']);

// 📊 Consultar todas las respuestas (para dashboard)
Route::get('/responses', [ResponseController::class, 'index']);
Route::get('/responses/{id}', [ResponseController::class, 'showResponse']);

// 📈 (Opcional) Reportes / estadísticas
Route::get('/reports', [ReportController::class, 'index']);
Route::get('/reports/survey/{id}', [ReportController::class, 'generate']);
Route::get('/reports/survey/{id}/pdf', [ReportController::class, 'downloadPdf']);
Route::get('/reports/survey/{id}/excel', [ReportController::class, 'downloadExcel']);
// Listar preguntas de una encuesta (GET /api/surveys/{surveyId}/questions)
Route::get('/surveys/{surveyId}/questions', [QuestionController::class, 'index'])->name('api.surveys.questions.index');

// Crear (añadir) preguntas a una encuesta (POST /api/surveys/{surveyId}/questions)
Route::post('/surveys/{surveyId}/questions', [QuestionController::class, 'storeQuestions'])->name('api.surveys.questions.store');

// Eliminar una pregunta (DELETE /api/questions/{id})
Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])->name('api.questions.destroy');

