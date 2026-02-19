<?php

namespace App\Http\Controllers;

use App\Exports\LicencasMediaExport;
use App\Exports\LicencesEmitidasPorParceirosExport;
use App\Exports\ParceirosListAllExport;
use App\Exports\ParceirosReportVendasExport;
use App\Exports\ProvenienciaExport;
use App\Exports\SellerExport;
use App\Exports\UsersExport;
use App\Models\License;
use App\Models\Partner;
use App\Models\Proveniencia;
use App\Models\Seller;
use App\Models\User;
use App\Services\PartnerReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Carbon\Carbon;

class PartnerReportController extends Controller
{
    protected $partnerReportService;

    /**
     * Create a new controller instance.
     *
     * @param PartnerReportService $partnerReportService
     */
    public function __construct(PartnerReportService $partnerReportService)
    {
        $this->partnerReportService = $partnerReportService;
        /*$this->middleware('auth');
        $this->middleware('permission:view reports');*/
    }

    /**
     * Display the reports dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Partner::query();


        if ($request->startDate && $request->endDate)
        {
            $start = Carbon::parse($request->startDate)->startOfDay();
            $end = Carbon::parse($request->endDate)->endOfDay();

            $query->whereBetween('contract_start_date', [$start, $end]);
        }


        $partners = $query->with('user')
         ->where('is_active', 1)
         ->where('has_accepted_terms', 1)
         ->get();

        $totalPago = 0;
        foreach ($partners as $value)
        {
            $totalPago += $value->price;
        }

        return view('partner.report', compact('partners', 'totalPago'));
    }

    public function getPartners($startDate, $endDate)
    {
        $query = Partner::query();


        if ($startDate && $endDate)
        {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();

            $query->whereBetween('contract_start_date', [$start, $end]);
        }


        $partners = $query->where('is_active', 1)
         ->where('has_accepted_terms', 1)
         ->get();


        $totalPago = 0;
        foreach ($partners as $value)
        {
            $totalPago += $value->price;
        }

        return compact('totalPago', 'partners');
    }

    public function getLincenses($startDate, $endDate)
    {
        $query = License::query();
        if ($startDate && $endDate)
        {
            $query->whereDate('created_at', '>=', $startDate);
            $query->whereDate('created_at', '<=', $endDate);
        }

        $licenses = $query->with(['transaction', 'partner', 'company'])
        ->whereHas('transaction')
        ->whereHas('partner')
        ->get();

        $totalCusto = 0;
        foreach ($licenses as $key => $license)
        {
            $totalCusto += $license->transaction->amount;
        }

        return compact('totalCusto', 'licenses');
    }

    public function getLincensesMedia($startDate, $endDate) {
        $query = Partner::query();
        if ($startDate && $endDate)
        {
            $query->whereDate('created_at', '>=', $startDate);
            $query->whereDate('created_at', '<=', $endDate);
        }

        $partners = $query->with(['licenses' => function($q) {
            $q->where('situacao', '!=', 'Teste');
        }])->get();

        return compact('partners');
    }



    /**
     * Load partner reports dashboard data.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function partnershipReports(Request $request)
    {
        #dd("Teste");
        $period = $request->input('period', 'month');
        #dd($period);
        // Get data for the dashboard
        $revenueData = $this->partnerReportService->getRevenueByPartnership($period);
        $performanceData = $this->partnerReportService->getPartnershipPerformance($period);
        $topPartnersData = $this->partnerReportService->getTopPartners(10, $period);
        $salesReportData = $this->partnerReportService->getSalesByPartnerReport($period);

        return response()->json([
            'revenue_chart' => $revenueData['chart_data'],
            'performance_chart' => $performanceData['chart_data'],
            'top_partners_chart' => $topPartnersData['chart_data'],
            'sales_report' => $salesReportData['report_data'],
            'period' => $period
        ]);
    }

    /**
     * Get detailed report data.
     *
     * @param Request $request
     * @param string $reportType
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReportDetails(Request $request, $reportType)
    {
        $period = $request->input('period', 'month');

        switch ($reportType)
        {
            case 'partnership-revenue':
                $data = $this->partnerReportService->getRevenueByPartnership($period);
                return response()->json([
                    'title' => 'Receita por Parceria',
                    'period' => $period,
                    'chart_data' => $data['chart_data'],
                    'detailed_data' => $data['revenue_data']
                ]);

            case 'partnership-performance':
                $data = $this->partnerReportService->getPartnershipPerformance($period);
                return response()->json([
                    'title' => 'Desempenho das Parcerias',
                    'period' => $data['performance_data']['period'],
                    'chart_data' => $data['chart_data'],
                    'detailed_data' => $data['performance_data']
                ]);

            case 'top-partners':
                $data = $this->partnerReportService->getTopPartners(10, $period);
                return response()->json([
                    'title' => 'Top 10 Parceiros por Vendas',
                    'period' => $period,
                    'chart_data' => $data['chart_data'],
                    'detailed_data' => $data['top_partners']
                ]);

            case 'partner-sales':
                $data = $this->partnerReportService->getSalesByPartnerReport($period);
                return response()->json([
                    'title' => 'Relatório de Vendas por Parceiro',
                    'period' => $data['period'],
                    'detailed_data' => $data['report_data']
                ]);

            default:
                return response()->json([
                    'error' => 'Tipo de relatório inválido'
                ], 400);
        }
    }

    public function getReportProveniencia($startDate, $endDate)
    {
        $queryTotal = Partner::query();

        if ($startDate && $endDate)
        {
            $queryTotal->whereBetween('created_at', [
                $startDate,
                $endDate
            ]);
        }

        $totalParceirosGeral = $queryTotal->count();

        $proveniencias = Proveniencia::with(['partners' => function ($q) use ($startDate, $endDate)
        {
            if ($startDate && $endDate)
            {
                $q->whereBetween('created_at', [
                    $startDate,
                    $endDate
                ]);
            }
        }])->get();

        return compact('totalParceirosGeral', 'proveniencias');
    }

    public function getReportVendedores($startDate, $endDate)
    {
        $totalParceirosGeral = Partner::whereHas('seller', function ($q) use ($startDate, $endDate)
        {
            if ($startDate && $endDate)
            {
                $q->whereBetween('created_at', [
                    $startDate,
                    $endDate
                ]);
            }
        })->count();

        $query = Seller::query();

        if ($startDate && $endDate)
        {
            $query->whereBetween('created_at', [
                $startDate,
                $endDate
            ]);
        }

        $vendedores = $query
            ->with('partners.user') // caso precise do nível N1/N2
            ->get();

        return compact('totalParceirosGeral', 'vendedores');
    }

    /**
     * Export report to PDF.
     *
     * @param Request $request
     * @param string $reportType
     * @return \Illuminate\Http\Response
     */
    public function exportToPDF(Request $request, $reportType)
    {
        $period = $request->input('period', 'month');

        switch ($reportType)
        {
            case 'provenienvcia':
                $data = $this->getReportProveniencia($request->startDate, $request->endDate);
                $title = 'Relatório de Proveniência';
                $view = 'pdf.table-proveniencia';
                break;

            case 'vendedores':
                $data = $this->getReportVendedores($request->startDate, $request->endDate);
                $title = 'Relatório de Vendedores';
                $view = 'pdf.table-vendedores';
                break;

            case 'vendas':
                $data = $this->getPartners($request->startDate, $request->endDate);
                $title = 'Relatório de Vendas';
                $view = 'pdf.table-partners';
                break;

            case 'licenses':
                $data = $this->getLincenses($request->startDate, $request->endDate);
                $title = 'Relatório de Licenças';
                $view = 'pdf.table-licenses';
                break;

            case 'licenses-media':
                $data = $this->getLincensesMedia($request->startDate, $request->endDate);
                $title = 'Relatório de Licenças';
                $view = 'pdf.table-licencasMedia';
                break;

            case 'partners-list-all':
                $data = $this->getPartners(null, null);
                $title = 'Lista de Todos Os Parceiros';
                $view = 'pdf.table-partners-list-all';
                break;

            default:
                return response()->json([
                    'error' => 'Tipo de relatório inválido'
                ], 400);
        }

        $pdf = PDF::loadView($view, [
            'title' => $title,
            'period' => $period,
            'data' => $data,
            'date_generated' => now()->format('d/m/Y H:i:s'),
            'generated_by' => auth()->user()->name
        ]);

        return $pdf->stream($title . '_' . str_replace(' ', '_', $period) . '.pdf');
    }

    public function exportToExcel(Request $request, $reportType)
    {

        switch ($reportType)
        {
            case 'provenienvcia':
                $data = $this->getReportProveniencia($request->startDate, $request->endDate);
                $title = 'Relatório de Proveniência';
                $file = 'reports_proveniencia';
                $excel = Excel::download(new ProvenienciaExport($data), "$file.xlsx");
                break;
            case 'vendedores':
                $data = $this->getReportVendedores($request->startDate, $request->endDate);
                $title = 'Relatório de Vendedores';
                $file = 'reports_vendedores';
                $excel = Excel::download(new SellerExport($data), "$file.xlsx");
                break;

            case 'vendas':
                $data = $this->getPartners($request->startDate, $request->endDate);
                $title = 'Relatório de Vendas';
                $file = 'reports_vendas';
                $excel = Excel::download(new ParceirosReportVendasExport($data), "$file.xlsx");
                break;

            case 'licenses':
                $data = $this->getLincenses($request->startDate, $request->endDate);
                $title = 'Relatório de Licenças';
                $file = 'licensas_emitidas_por_parceiro';
                $excel = Excel::download(new LicencesEmitidasPorParceirosExport($data), "$file.xlsx");
                break;

            case 'licenses-media':
                $data = $this->getLincensesMedia($request->startDate, $request->endDate);
                $title = 'Relatório de Licenças';
                $file = 'licensas_media';
                $excel = Excel::download(new LicencasMediaExport($data), "$file.xlsx");
                break;

            case 'partners-list-all':
                $data = $this->getPartners(null, null);
                $title = 'Lista de Todos Os Parceiros';
                $file = 'lista_de_todos_os_parceiros';
                $excel = Excel::download(new ParceirosListAllExport($data), "$file.xlsx");
                break;

            default:
                return response()->json([
                    'error' => 'Tipo de relatório inválido'
                ], 400);

        }

        return $excel;
    }

}