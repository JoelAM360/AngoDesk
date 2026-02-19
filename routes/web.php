<?php
// routes/web.php

use App\Http\Controllers\LicenseAIController;
use App\Http\Controllers\NotificacaoController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PartnerTechnicianReportController;
use App\Http\Controllers\ProvenienciaController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\UserANGController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\PartnerReportController;
use App\Http\Controllers\PartnerBalanceController;

Route::get('/', function ()
{
    return view('auth.login');
});

// Rotas para os termos de uso
Route::middleware(['auth'/*, 'verified'*/])->group(function ()
{
    Route::get('/terms', [App\Http\Controllers\TermsController::class, 'show'])->name('partners.terms.show');
    Route::post('/terms/accept', [App\Http\Controllers\TermsController::class, 'accept'])->name('partners.terms.accept');
});

//Rotas de Confirma de Email:
Route::get('/email/verify', function ()
{
    return redirect('/dashboard');
    #return view('auth.verify'); // aqui tu podes criar a tua view
})->middleware('auth')->name('verification.notice');

// Link de verificação (quando usuário clica no email)
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request)
{
    $request->fulfill();
    return redirect('/dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

// Reenviar link de verificação
Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request)
{
    $request->user()->sendEmailVerificationNotification();

    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Rotas para relatórios de uso
Route::middleware(['auth', /*'permission:view usage reports' */])->group(function ()
{
    Route::get('/reports/usage', [App\Http\Controllers\UsageReportController::class, 'index'])->name('reports.usage');
    Route::get('/reports/usage/export', [App\Http\Controllers\UsageReportController::class, 'exportCsv'])->name('reports.usage.export');
});



Route::middleware(['auth' , 'active.partner', 'terms.acceptance', 'check-balance-free.partner' /*,'verified'*/])->group(function ()
{
    Route::get('/dashboard', 'App\Http\Controllers\DashboardController@index')->name('dashboard');
    Route::get('/home', 'App\Http\Controllers\DashboardController@index')->name('home');
    Route::get('/ajuda', 'App\Http\Controllers\DashboardController@ajuda')->name('ajuda');

    //Licença AI Routes
    Route::resource('license-ai', LicenseAIController::class);
    Route::put('license-ai/{license_ai}/extend', [LicenseAIController::class, 'extend'])->name('license-ai.extend');
    Route::get('license-ai/{license_ai}/extend', [LicenseAIController::class, 'viewExtend'])->name('license-ai.viewExtend');
    Route::put('license-ai/{license_ai}/renew', [LicenseAIController::class, 'renew'])->name('license-ai.renew');
    Route::get('license-ai/{license_ai}/renew', [LicenseAIController::class, 'viewRenew'])->name('license-ai.viewRenew');
    Route::get('license-ai/{license_ai}/toggle-status', [LicenseAIController::class, 'toggleStatus'])->name('license-ai.toggle-status');

    // Rotas para usuários
    Route::resource('users', UserController::class);
    Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::patch('users/{id_empresa}/configura-whatsapp', [UserANGController::class, 'updateWhastApp'])->name('users.whatsapp');

    // Visualização do perfil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    // Atualização de perfil
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Ativar/Desativar conta
    Route::put('/profile/toggle-active', [ProfileController::class, 'toggleActive'])->name('profile.toggle-active');

    // Atualizar nível (apenas administradores)
    Route::put('/users/{user}/update-level', [ProfileController::class, 'updateLevel'])
        ->name('users.update-level')
        ->middleware('can:manage-users');

    // Partner Routes
    Route::resource('partners', PartnerController::class);
    Route::patch('partners/{partner}/toggle-status', [PartnerController::class, 'toggleStatus'])->name('partners.toggle-status');
    Route::get('licencas-dos-parceiros', [PartnerController::class, 'indexParceria'])->name('indexParceria');
    Route::put('partners/{partner}/extend-contract', [PartnerController::class, 'extendContract'])->name('partners.extend-contract');
    Route::get('partners/{partner}/historico-de-licencas', [PartnerController::class, 'historyLicenses'])->name('partner.history');
    
    Route::put('partners/{partner}/saldo', [PartnerController::class, 'saldo'])->name('partners.saldo');
    Route::put('partners/{partner}/saldo-ia', [PartnerController::class, 'saldoIA'])->name('partners.saldo-ia');
    Route::post('partners/{partner}/saldo-free', [PartnerController::class, 'saldoStoreFree'])->name('partners.saldo-store-free');
    Route::put('partners/{partner}/saldo-free', [PartnerController::class, 'saldoFree'])->name('partners.saldo-free');
    Route::get('partners/{partner}/reports', [PartnerController::class, 'gerarRelatorio'])->name('partners.gerarRelatorio');
    

    Route::resource('sellers', SellerController::class);  
    Route::get('sellers/reports', [SellerController::class, 'reports'])->name('sellers.reports2');
    Route::get('relatorio-de-vendedores', [SellerController::class, 'reports'])->name('sellers.reports');
    Route::resource('proveniencias', ProvenienciaController::class);
    Route::get('relatorio-de-proveniencias', [ProvenienciaController::class, 'reports'])->name('proveniencias.reports');

    // Partner Balance Routes
    Route::prefix('partner/{partner}/balance')->name('partner.balance.')->group(function () {
        Route::get('/', [PartnerBalanceController::class, 'dashboard'])->name('dashboard');
        Route::get('/transactions', [PartnerBalanceController::class, 'transactions'])->name('transactions');
        Route::get('/recharges', [PartnerBalanceController::class, 'recharges'])->name('recharges');
        Route::get('/recharges/create', [PartnerBalanceController::class, 'createRecharge'])->name('create-recharge');
        Route::post('/recharges', [PartnerBalanceController::class, 'storeRecharge'])->name('store-recharge');
        Route::get('/recharges/{recharge}', [PartnerBalanceController::class, 'showRecharge'])->name('show-recharge');
        Route::get('/license-cost', [PartnerBalanceController::class, 'getLicenseCost'])->name('license-cost');
    });
    
    Route::get('partner/{partner}/depositar-saldo', [PartnerBalanceController::class, 'depositarSaldo'])->name('partners.deposit');

    // Admin Balance Routes (only for level 4 users) ->middleware('can:manage-partners')
    Route::prefix('admin/balance')->name('admin.balance.')->group(function () {
        Route::get('/pending-recharges', [PartnerBalanceController::class, 'pendingRecharges'])->name('pending-recharges');
        Route::get('/recharges/{recharge}/show', [PartnerBalanceController::class, 'processRechargeForm'])->name('partner.balance.show-recharge');
        Route::get('/recharges/{recharge}/process', [PartnerBalanceController::class, 'processRechargeForm'])->name('process-recharge-form');
        Route::post('/recharges/{recharge}/process', [PartnerBalanceController::class, 'processRecharge'])->name('process-recharge');
    });


    // Rotas para licenças
    Route::resource('/licenses', LicenseController::class);
    Route::get('/licenses/filter/{type}', 'App\Http\Controllers\LicenseController@filter')->name('licenses.filter');
    
    // Rotas para licenças
    Route::prefix('licencas')->group(function ()
    {
        Route::get('/', [LicenseController::class, 'index'])->name('licencas.index');
        Route::get('/show/{id}', [LicenseController::class, 'show'])->name('licencas.show');
        Route::get('/toggle-status/{id}', [LicenseController::class, 'toggleStatus'])->name('licencas.toggle-status');

        Route::get('/extend/{id}', [LicenseController::class, 'extend'])->name('licencas.extend');
        Route::post('/extend/{id}', [LicenseController::class, 'processExtend'])->name('licencas.process-extend');

        Route::get('/renew/{id}', [LicenseController::class, 'renew'])->name('licencas.renew');
        Route::post('/renew/{id}', [LicenseController::class, 'processRenew'])->name('licencas.process-renew');


        // Rotas para criação de nova licença
        Route::get('/create', [LicenseController::class, 'create'])->name('licencas.create');
        Route::post('/store', [LicenseController::class, 'store'])->name('licencas.store');
        Route::post('/search', [LicenseController::class, 'search'])->name('licencas.search');

        #Route::get('/search', [LicenseController::class, 'search'])->name('licencas.search');
        #Route::post('/search', [LicenseController::class, 'search'])->name('licencas.search');
        // Rota para destruir/excluir uma licença
        Route::delete('/destroy/{id}', [LicenseController::class, 'destroy'])->name('licencas.destroy');

        //Listar Empresas Com Situação de Teste
        Route::get('/teste', [LicenseController::class, 'indexLicencasDeTeste'])->name('empresas.empresa-teste');

        //Tabela de Preços:
        Route::get('/precos', [LicenseController::class, 'tablePrices'])->name('licencas.table-prices');
    });

    Route::prefix('/partner/reports')->group(function ()
    {
        // Reports Dashboard
        Route::get('/', [PartnerReportController::class, 'index'])->name('reports.indexPartner');

        // Export Reports to PDF
        Route::get('/export/{reportType}', [PartnerReportController::class, 'exportToPDF'])
            ->name('reports.export');

        Route::get('/export/vendas', [PartnerReportController::class, 'exportToPDF'])
            ->name('partner.reports.pdf');

        Route::get('/export/excel/{reportType}', [PartnerReportController::class, 'exportToExcel'])
            ->name('partner.reports.excel');     
    });    

    // Rotas para gerenciamento de empresas
    Route::prefix('empresas')->group(function ()
    {
        // Visualizar detalhes da empresa
        Route::get('/show/{id}', [CompanyController::class, 'show'])->name('licencas.show-empresa');

        // Formulário para editar empresa
        Route::get('/edit/{id}', [CompanyController::class, 'edit'])->name('licencas.edit-empresa');

        // Atualizar dados da empresa
        Route::put('/update/{id}', [CompanyController::class, 'update'])->name('licencas.update-empresa');

        // Listar todas as empresas
        Route::get('/', [CompanyController::class, 'index'])->name('licencas.empresas');

        // Excluir empresa (opcional, implementar com cuidado devido a referências em licenças)
        Route::delete('/destroy/{id}', [CompanyController::class, 'destroy'])->name('licencas.destroy-empresa');
    });

    Route::resource('empresasV2', CompanyController::class);

    // Rotas para relatórios
    Route::prefix('reports')->group(function ()
    {
        Route::get('/', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('/localizacao', [ReportsController::class, 'getClientesPorLocalizacao']);
        Route::get('/evolucao', [ReportsController::class, 'getEvolucaoClientes']);
        Route::get('/engajamento', [ReportsController::class, 'getEngajamento']);
        Route::get('/cidades', [ReportsController::class, 'getClientesPorCidade']);
        Route::get('/licencas', [ReportsController::class, 'getTotalLicencas']);
        Route::get('/renovacao', [ReportsController::class, 'getPrevisaoRenovacao']);
        Route::get('/detalhes', [ReportsController::class, 'getReportDetails']);
        Route::get('/parceiros', [ReportsController::class, 'getEvolucaoParceiros']);

        // Rotas para exportação
        Route::post('/export-pdf/{tipo}', [ReportsController::class, 'exportToPDF'])->name('reports.export.pdf');
        Route::post('/export-excel/{tipo}', [ReportsController::class, 'exportToExcel'])->name('reports.export.excel');
    });

    // Rotas Notificações
    Route::resource('notificacoes', NotificacaoController::class);

    // Rota principal para a página de relatórios
    Route::get('/reports/partners-technicians', [PartnerTechnicianReportController::class, 'index'])->name('reports.partners-technicians');

    // Exportação de relatórios (existentes)
    Route::get('/reports/export/{reportType}/{format}', [PartnerTechnicianReportController::class, 'exportReport']);
    Route::get('/reports/export-all/{format}', [PartnerTechnicianReportController::class, 'exportAllReports']);
    Route::get('/reports/export-table/{tableId}/{format}', [PartnerTechnicianReportController::class, 'exportTable']);

    // Exportação dos novos relatórios
    Route::get('/reports/export-top-modules/{format}', [PartnerTechnicianReportController::class, 'exportTopModules']);
    Route::get('/reports/export-performance/{format}', [PartnerTechnicianReportController::class, 'exportPerformanceReport']);
    Route::get('/reports/export-current-month-licenses/{format}', [PartnerTechnicianReportController::class, 'exportCurrentMonthLicenses']);
    Route::get('/reports/export-detail/{reportType}', [PartnerTechnicianReportController::class, 'exportReport']);

    // Adicione estas rotas ao arquivo routes/api.php

    // API para relatórios (existentes)
    Route::get('/reports/partner-licenses', [PartnerTechnicianReportController::class, 'partnerLicenses']);
    Route::get('/reports/partner-performance', [PartnerTechnicianReportController::class, 'partnerPerformance']);
    Route::get('/reports/technicians-by-region', [PartnerTechnicianReportController::class, 'techniciansByRegion']);
    Route::get('/reports/technician-licenses', [PartnerTechnicianReportController::class, 'technicianLicenses']);
    Route::get('/reports/partner-license-types', [PartnerTechnicianReportController::class, 'partnerLicenseTypes']);
    Route::get('/reports/technician-activities', [PartnerTechnicianReportController::class, 'technicianActivities']);
    Route::get('/reports/technician-performance', [PartnerTechnicianReportController::class, 'technicianPerformance']);
    Route::get('/reports/details/{reportType}', [PartnerTechnicianReportController::class, 'reportDetails']);

    // API para os novos relatórios
    Route::get('/reports/top-modules', [PartnerTechnicianReportController::class, 'topModules']);
    Route::get('/reports/performance-report', [PartnerTechnicianReportController::class, 'performanceReport']);
    Route::get('/reports/current-month-licenses', [PartnerTechnicianReportController::class, 'currentMonthLicenses']);

    // Rotas para técnicos
    Route::resource('technicians', TechnicianController::class);

    // Rota para alternar o status de ativo/inativo
    Route::patch('technicians/{technician}/toggle-status', [TechnicianController::class, 'toggleStatus'])
        ->name('technicians.toggle-status');

    // Rotas para relatórios
    /*Route::get('/reports/clients', 'App\Http\Controllers\ReportController@clients')->name('reports.clients');
    Route::get('/reports/modules', 'App\Http\Controllers\ReportController@modules')->name('reports.modules');
    Route::get('/reports/partners', 'App\Http\Controllers\ReportController@partners')->name('reports.partners');
    Route::get('/reports/cities', 'App\Http\Controllers\ReportController@cities')->name('reports.cities');*/

    Route::prefix('notifications')->group(function ()
    {
        Route::redirect('/', '/dashboard');
        Route::redirect('/count', '/dashboard');

        /*Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/count', [NotificationController::class, 'unreadCount'])->name('notifications.count');
        Route::post('/mark-read/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::get('/check', [NotificationController::class, 'checkLicenses'])->name('notifications.check-licenses');*/
    });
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
    Route::get('/details/v1/top-partners', [PartnerTechnicianReportController::class, 'topVendedores']);
});

require __DIR__ . '/suggestion.php';

// Rotas de autenticação
Auth::routes();