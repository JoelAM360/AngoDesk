<?php

namespace App\Services;

use App\Repositories\LicenseRepository;
use App\Repositories\PartnerRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PartnerReportService
{
    protected $licenseRepository;
    protected $partnerRepository;

    /**
     * PartnerReportService constructor.
     *
     * @param LicenseRepository $licenseRepository
     * @param PartnerRepository $partnerRepository
     */
    public function __construct(
        LicenseRepository $licenseRepository,
        PartnerRepository $partnerRepository
    ) {
        $this->licenseRepository = $licenseRepository;
        $this->partnerRepository = $partnerRepository;
    }

    /**
     * Get revenue by partnership data for charts
     *
     * @param string $period 'month', 'quarter', 'year'
     * @return array
     */
    public function getRevenueByPartnership($period = 'month')
    {
        $startDate = $this->getStartDateByPeriod($period);

        // Get all licenses issued after start date
        $query = DB::table('licenses')
            ->join('partners', 'licenses.partner_id', '=', 'partners.id')
            ->select(
                'partners.id',
                'partners.company_name',
                DB::raw('COUNT(licenses.id) as license_count'),
                DB::raw('SUM(licenses.tempo) as total_days')
            )
            ->where('licenses.created_at', '>=', $startDate);

        //Verficar se user é parceiro ou tecnico:
       /* if (isset(auth()->user()->level))
        {
            if (auth()->user()->level == 1 || auth()->user()->level == 2)
            {

                $partner = auth()->user()->loadMissing('partner')->partner;
                $partner_id = $partner ? $partner->id : null;
                $technician_id = null;

                if (auth()->user()->loadMissing('technician')->technician)
                {
                    $technician = auth()->user()->technician;
                    $technician_id = $technician ? $technician->id : null;
                    $partner_id = $technician->partner_id;
                }
            }

            if ($technician_id)
            {
                $query->where('licenses.technician_id', $technician_id);
            }

            if ($partner_id)
            {
                $query->where('licenses.partner_id', $partner_id);
            }
        }*/

        $licenses = $query->groupBy('partners.id', 'partners.company_name')
            ->orderBy('license_count', 'desc')
            ->get();

        #dd($licenses);
        // Calculate revenue based on license days
        // Assumes pricing: 30 days = 10,000 AOA, etc.
        $revenue = [];
        $labels = [];
        $data = [];
        $colors = $this->generateChartColors(count($licenses));

        foreach ($licenses as $index => $license)
        {
            $estimatedRevenue = $this->calculateRevenue($license->total_days);
            $revenue[] = [
                'partner_id' => $license->id,
                'partner_name' => $license->company_name,
                'license_count' => $license->license_count,
                'total_days' => $license->total_days,
                'revenue' => $estimatedRevenue
            ];

            $labels[] = $license->company_name;
            $data[] = $estimatedRevenue;
        }

        return [
            'revenue_data' => $revenue,
            'chart_data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Receita (AOA)',
                        'data' => $data,
                        'backgroundColor' => $colors
                    ]
                ]
            ]
        ];
    }

    /**
     * Get partnership performance data
     *
     * @param string $period 'month', 'quarter', 'year'
     * @return array
     */
    public function getPartnershipPerformance($period = 'month')
    {
        $startDate = $this->getStartDateByPeriod($period);
        $previousStartDate = $this->getStartDateByPeriod($period, 2);

        // Get current period data
        $currentPeriodData = $this->getLicensesByPeriod($startDate);

        // Get previous period data
        $previousPeriodData = $this->getLicensesByPeriod($previousStartDate, $startDate);

        // Calculate growth
        $labels = [];
        $currentData = [];
        $previousData = [];
        $growthData = [];

        // Combine both periods' data
        $allPartners = collect($currentPeriodData)->pluck('partner_id')->merge(
            collect($previousPeriodData)->pluck('partner_id')
        )->unique();

        foreach ($allPartners as $partnerId)
        {

            if (!$partnerId)
                continue;

            $partner = $this->partnerRepository->findById($partnerId);

            if (!$partner)
                continue;

            $currentPartnerData = collect($currentPeriodData)->firstWhere('partner_id', $partnerId);
            $previousPartnerData = collect($previousPeriodData)->firstWhere('partner_id', $partnerId);

            $currentCount = $currentPartnerData ? $currentPartnerData['license_count'] : 0;
            $previousCount = $previousPartnerData ? $previousPartnerData['license_count'] : 0;

            // Calculate growth percentage
            $growth = $previousCount > 0
                ? round((($currentCount - $previousCount) / $previousCount) * 100, 2)
                : ($currentCount > 0 ? 100 : 0);

            $labels[] = $partner->company_name;
            $currentData[] = $currentCount;
            $previousData[] = $previousCount;
            $growthData[] = $growth;
        }

        return [
            'performance_data' => [
                'period' => $this->getPeriodLabel($period),
                'partners' => $labels,
                'current_licenses' => $currentData,
                'previous_licenses' => $previousData,
                'growth' => $growthData
            ],
            'chart_data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Período Atual',
                        'data' => $currentData,
                        'backgroundColor' => 'rgba(54, 162, 235, 0.7)',
                        'borderColor' => 'rgba(54, 162, 235, 1)',
                        'borderWidth' => 1
                    ],
                    [
                        'label' => 'Período Anterior',
                        'data' => $previousData,
                        'backgroundColor' => 'rgba(255, 206, 86, 0.7)',
                        'borderColor' => 'rgba(255, 206, 86, 1)',
                        'borderWidth' => 1
                    ]
                ]
            ]
        ];
    }

    /**
     * Get top partners by sales
     *
     * @param int $limit Number of top partners to get
     * @param string $period 'month', 'quarter', 'year'
     * @return array
     */
    public function getTopPartners($limit = 10, $period = 'year')
    {
        $startDate = $this->getStartDateByPeriod($period);

        // Get all licenses issued after start date
        $partners = DB::table('licenses')
            ->join('partners', 'licenses.partner_id', '=', 'partners.id')
            ->select(
                'partners.id',
                'partners.company_name',
                'partners.responsible_name',
                DB::raw('COUNT(licenses.id) as license_count'),
                DB::raw('SUM(licenses.tempo) as total_days')
            )
            ->where('licenses.created_at', '>=', $startDate)
            ->groupBy('partners.id', 'partners.company_name', 'partners.responsible_name')
            ->orderBy('license_count', 'desc')
            ->limit($limit)
            ->get();

        // Calculate revenue based on license days
        $labels = [];
        $data = [];
        $colors = $this->generateChartColors($limit);
        $partnersData = [];

        foreach ($partners as $index => $partner)
        {
            $estimatedRevenue = $this->calculateRevenue($partner->total_days);
            $averagePerLicense = $partner->license_count > 0
                ? round($estimatedRevenue / $partner->license_count, 2)
                : 0;

            $partnersData[] = [
                'partner_id' => $partner->id,
                'partner_name' => $partner->company_name,
                'responsible_name' => $partner->responsible_name,
                'license_count' => $partner->license_count,
                'total_days' => $partner->total_days,
                'revenue' => $estimatedRevenue,
                'average_per_license' => $averagePerLicense
            ];

            $labels[] = $partner->company_name;
            $data[] = $partner->license_count;
        }

        return [
            'top_partners' => $partnersData,
            'chart_data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Número de Licenças',
                        'data' => $data,
                        'backgroundColor' => $colors,
                        'borderWidth' => 1
                    ]
                ]
            ]
        ];
    }

    /**
     * Get sales by partner detailed report
     *
     * @param string $period 'month', 'quarter', 'year'
     * @return array
     */
    public function getSalesByPartnerReport($period = 'year')
    {
        $startDate = $this->getStartDateByPeriod($period);
        $previousStartDate = $this->getStartDateByPeriod($period, 2);

        // Get current period data
        $currentPeriodData = $this->getLicensesByPeriod($startDate);

        // Get previous period data for growth calculation
        $previousPeriodData = $this->getLicensesByPeriod($previousStartDate, $startDate);

        // Calculate growth and prepare report data
        $report = [];

        foreach ($currentPeriodData as $partnerData)
        {
            if (!$partnerData['partner_id'])
                continue;
            $partner = $this->partnerRepository->findById($partnerData['partner_id']);
            if (!$partner)
                continue;

            $previousPartnerData = collect($previousPeriodData)
                ->firstWhere('partner_id', $partnerData['partner_id']);

            $previousCount = $previousPartnerData ? $previousPartnerData['license_count'] : 0;

            // Calculate growth percentage
            $growth = $previousCount > 0
                ? round((($partnerData['license_count'] - $previousCount) / $previousCount) * 100, 2)
                : ($partnerData['license_count'] > 0 ? 100 : 0);

            $revenue = $this->calculateRevenue($partnerData['total_days']);
            $averagePerLicense = $partnerData['license_count'] > 0
                ? round($revenue / $partnerData['license_count'], 2)
                : 0;

            $report[] = [
                'partner_id' => $partnerData['partner_id'],
                'partner_name' => $partner->company_name,
                'sales_count' => $partnerData['license_count'],
                'total_revenue' => $revenue,
                'total_licenses' => $partnerData['license_count'],
                'average_per_sale' => $averagePerLicense,
                'growth' => $growth,
                'growth_direction' => $growth >= 0 ? 'up' : 'down'
            ];
        }

        // Sort by sales count (descending)
        usort($report, function ($a, $b)
        {
            return $b['sales_count'] <=> $a['sales_count'];
        });

        return [
            'period' => $this->getPeriodLabel($period),
            'report_data' => $report
        ];
    }

    /**
     * Get licenses data grouped by period and partner
     *
     * @param string $startDate
     * @param string|null $endDate
     * @return array
     */
    protected function getLicensesByPeriod($startDate, $endDate = null)
    {
        $query = DB::table('licenses')
            ->select(
                'partner_id',
                DB::raw('COUNT(id) as license_count'),
                DB::raw('SUM(tempo) as total_days')
            )
            ->where('created_at', '>=', $startDate);

        if ($endDate)
        {
            $query->where('created_at', '<', $endDate);
        }

        return $query->groupBy('partner_id')
            ->get()
            ->map(function ($item)
            {
                return [
                    'partner_id' => $item->partner_id,
                    'license_count' => $item->license_count,
                    'total_days' => $item->total_days
                ];
            })
            ->toArray();
    }

    /**
     * Get start date based on period
     *
     * @param string $period 'month', 'quarter', 'year'
     * @param int $multiplier How many periods back
     * @return string
     */
    protected function getStartDateByPeriod($period, $multiplier = 1)
    {
        $now = Carbon::now();

        switch ($period)
        {
            case 'month':
                return $now->copy()->subMonths($multiplier)->startOfMonth()->toDateTimeString();
            case 'quarter':
                return $now->copy()->subQuarters($multiplier)->startOfQuarter()->toDateTimeString();
            case 'year':
                return $now->copy()->subYears($multiplier)->startOfYear()->toDateTimeString();
            default:
                return $now->copy()->subMonths($multiplier)->startOfMonth()->toDateTimeString();
        }
    }

    /**
     * Get human-readable period label
     *
     * @param string $period
     * @return string
     */
    protected function getPeriodLabel($period)
    {
        $now = Carbon::now();

        switch ($period)
        {
            case 'month':
                return $now->format('F Y'); // Month Year (ex: January 2023)
            case 'quarter':
                $quarter = ceil($now->month / 3);
                return 'Q' . $quarter . ' ' . $now->year;
            case 'year':
                return $now->year;
            default:
                return $now->format('F Y');
        }
    }

    /**
     * Calculate revenue based on license days
     *
     * @param int $totalDays
     * @return float
     */
    protected function calculateRevenue($totalDays)
    {
        // Pricing model: 30 days = 10,000 AOA
        $pricePerDay = 10000 / 30;
        return round($pricePerDay * $totalDays, 2);
    }

    /**
     * Generate colors for chart
     *
     * @param int $count
     * @return array
     */
    protected function generateChartColors($count)
    {
        $colors = [
            'rgba(54, 162, 235, 0.7)',   // Blue
            'rgba(255, 99, 132, 0.7)',   // Red
            'rgba(255, 206, 86, 0.7)',   // Yellow
            'rgba(75, 192, 192, 0.7)',   // Green
            'rgba(153, 102, 255, 0.7)',  // Purple
            'rgba(255, 159, 64, 0.7)',   // Orange
            'rgba(199, 199, 199, 0.7)',  // Gray
            'rgba(83, 102, 255, 0.7)',   // Blue-purple
            'rgba(255, 99, 255, 0.7)',   // Pink
            'rgba(99, 255, 132, 0.7)',   // Light green
        ];

        // If we need more colors than in our palette, we'll generate them
        if ($count > count($colors))
        {
            for ($i = count($colors); $i < $count; $i++)
            {
                $r = rand(0, 255);
                $g = rand(0, 255);
                $b = rand(0, 255);
                $colors[] = "rgba($r, $g, $b, 0.7)";
            }
        }

        return array_slice($colors, 0, $count);
    }
}