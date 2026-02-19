<?php

use App\Http\Controllers\Api\ApiLicenseController;
use App\Http\Controllers\PartnerTechnicianReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartnerReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API Routes for Reports Data
Route::prefix('/reports')->group(function ()
{
    // Get Partnership Reports Data
    Route::get('/partnerships', [App\Http\Controllers\PartnerReportController::class, 'partnershipReports'])
        ->name('api.reports.partnerships');

    // Get Report Details
    Route::get('/details/{reportType}', [App\Http\Controllers\PartnerReportController::class, 'getReportDetails'])
        ->name('api.reports.details');
});

// Get Partnership Reports Data
Route::get('/partnerships', [PartnerReportController::class, 'partnershipReports']);

// Adicione estas rotas ao seu arquivo routes/api.php

// Rotas para API de relatórios de parceiros e técnicos
Route::prefix('reports')->group(function ()
{
    // Dados para gráficos
    Route::get('/partner-licenses/{id}', [PartnerTechnicianReportController::class, 'partnerLicenses']);
    Route::get('/partner-performance', [PartnerTechnicianReportController::class, 'partnerPerformance']);
    Route::get('/technicians-by-region', [PartnerTechnicianReportController::class, 'techniciansByRegion']);
    Route::get('/technician-licenses', [PartnerTechnicianReportController::class, 'technicianLicenses']);
    Route::get('/partner-license-types', [PartnerTechnicianReportController::class, 'partnerLicenseTypes']);
    Route::get('/technician-activities', [PartnerTechnicianReportController::class, 'technicianActivities']);

    // Dados para tabelas
    Route::get('/technician-performance', [PartnerTechnicianReportController::class, 'technicianPerformance']);

    // Detalhes de relatórios
    Route::get('/details/{reportType}', [PartnerTechnicianReportController::class, 'reportDetails']);
});

// Rotas para licenças e parceiros
Route::prefix('v1')->group(function ()
{
    // Licenças
    Route::post('/licenses/generate', [ApiLicenseController::class, 'generateLicense']);
    Route::post('/licenses/activate', [ApiLicenseController::class, 'activateLicense']);
    Route::post('/licenses/toggle-status', [ApiLicenseController::class, 'toggleLicenseStatus']);
    Route::post('/licenses/get', [ApiLicenseController::class, 'getLicense']);
    Route::post('/licenses/list', [ApiLicenseController::class, 'listLicenses']);


    // Parceiros
    Route::get('/partners/list', [ApiLicenseController::class, 'listPartners']);
});
