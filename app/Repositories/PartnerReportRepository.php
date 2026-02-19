<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PartnerReportRepository
{
    /**
     * Get licenses by partner for a given period
     *
     * @param string $startDate
     * @param string|null $endDate
     * @return \Illuminate\Support\Collection
     */
    public function getLicensesByPartner($startDate, $endDate = null)
    {
        $query = DB::table('licenses')
            ->join('partners', 'licenses.partner_id', '=', 'partners.id')
            ->select(
                'partners.id as partner_id',
                'partners.company_name',
                'partners.responsible_name',
                DB::raw('COUNT(licenses.id) as license_count'),
                DB::raw('SUM(licenses.tempo) as total_days')
            )
            ->where('licenses.created_at', '>=', $startDate);

        if ($endDate)
        {
            $query->where('licenses.created_at', '<', $endDate);
        }
       
        return $query->groupBy('partners.id', 'partners.company_name', 'partners.responsible_name')
            ->orderBy('license_count', 'desc')
            ->get();
    }

    /**
     * Get legacy licenses data from the secondary database
     *
     * @param string $startDate
     * @param string|null $endDate
     * @return \Illuminate\Support\Collection
     */
    public function getLegacyLicensesByPartner($startDate, $endDate = null)
    {
        $query = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->join('licenca_emitadas', 'ep_config.id_confi', '=', 'licenca_emitadas.licenca_id')
            ->join('partners', 'licenca_emitadas.partner_id', '=', 'partners.id')
            ->select(
                'partners.id as partner_id',
                'partners.company_name',
                DB::raw('COUNT(ep_config.id_confi) as license_count'),
                DB::raw('SUM(CAST(ep_config.tempo AS UNSIGNED)) as total_days')
            )
            ->where('ep_config.data_activacao', '>=', $startDate);

        if ($endDate)
        {
            $query->where('ep_config.data_activacao', '<', $endDate);
        }



        return $query->groupBy('partners.id', 'partners.company_name')
            ->orderBy('license_count', 'desc')
            ->get();
    }

    /**
     * Get combined license data from both new and legacy systems
     *
     * @param string $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getCombinedLicensesByPartner($startDate, $endDate = null)
    {
        $newSystemData = $this->getLicensesByPartner($startDate, $endDate);
        $legacySystemData = $this->getLegacyLicensesByPartner($startDate, $endDate);

        // Combine data from both systems
        $combinedData = [];

        // Process new system data
        foreach ($newSystemData as $data)
        {
            $partnerId = $data->partner_id;

            if (!isset($combinedData[$partnerId]))
            {
                $combinedData[$partnerId] = [
                    'partner_id' => $partnerId,
                    'company_name' => $data->company_name,
                    'responsible_name' => $data->responsible_name,
                    'license_count' => 0,
                    'total_days' => 0
                ];
            }

            $combinedData[$partnerId]['license_count'] += $data->license_count;
            $combinedData[$partnerId]['total_days'] += $data->total_days;
        }

        // Process legacy system data
        foreach ($legacySystemData as $data)
        {
            $partnerId = $data->partner_id;

            if (!isset($combinedData[$partnerId]))
            {
                $combinedData[$partnerId] = [
                    'partner_id' => $partnerId,
                    'company_name' => $data->company_name,
                    'responsible_name' => null, // Legacy system might not have this
                    'license_count' => 0,
                    'total_days' => 0
                ];
            }

            // The legacy system days might be encrypted or stored differently
            // Here we're assuming we managed to extract the value properly
            $combinedData[$partnerId]['license_count'] += $data->license_count;
            $combinedData[$partnerId]['total_days'] += $data->total_days;
        }

        // Convert to numeric array and sort by license count
        $result = array_values($combinedData);
        usort($result, function ($a, $b)
        {
            return $b['license_count'] <=> $a['license_count'];
        });

        return $result;
    }

    /**
     * Get monthly license count for all partners
     *
     * @param int $months Number of months to include
     * @return array
     */
    public function getMonthlyLicenseCount($months = 12)
    {
        $startDate = Carbon::now()->subMonths($months)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        // Build date range
        $dateRange = [];
        $current = $startDate->copy();

        while ($current->lte($endDate))
        {
            $dateRange[] = [
                'start' => $current->copy()->startOfMonth()->toDateString(),
                'end' => $current->copy()->endOfMonth()->toDateString(),
                'label' => $current->format('M Y')
            ];
            $current->addMonth();
        }

        // Get data for each month
        $result = [];

        foreach ($dateRange as $range)
        {
            // Get new system data
            $newSystemData = DB::table('licenses')
                ->select('partner_id', DB::raw('COUNT(id) as count'))
                ->whereBetween('created_at', [$range['start'], $range['end']])
                ->groupBy('partner_id')
                ->get()
                ->keyBy('partner_id')
                ->map(function ($item)
                {
                    return $item->count;
                })
                ->toArray();

            // Get legacy system data
            $legacySystemData = DB::connection('mysql_secondary')
                ->table('ep_config')
                ->join('licenca_emitadas', 'ep_config.id_confi', '=', 'licenca_emitadas.licenca_id')
                ->select('licenca_emitadas.partner_id', DB::raw('COUNT(ep_config.id_confi) as count'))
                ->whereBetween('ep_config.data_activacao', [$range['start'], $range['end']])
                ->groupBy('licenca_emitadas.partner_id')
                ->get()
                ->keyBy('partner_id')
                ->map(function ($item)
                {
                    return $item->count;
                })
                ->toArray();

            // Combine data
            $monthlyData = [];

            // First, add all partner IDs from new system
            foreach ($newSystemData as $partnerId => $count)
            {
                $monthlyData[$partnerId] = $count;
            }

            // Then add or update with legacy system data
            foreach ($legacySystemData as $partnerId => $count)
            {
                if (isset($monthlyData[$partnerId]))
                {
                    $monthlyData[$partnerId] += $count;
                }
                else
                {
                    $monthlyData[$partnerId] = $count;
                }
            }

            $result[] = [
                'month' => $range['label'],
                'data' => $monthlyData
            ];
        }

        return $result;
    }

    /**
     * Get partners with most growth in license issuance
     *
     * @param int $limit Number of partners to return
     * @return array
     */
    public function getPartnersWithMostGrowth($limit = 5)
    {
        // Get current month data
        $currentMonthStart = Carbon::now()->startOfMonth()->toDateString();
        $currentMonthEnd = Carbon::now()->endOfMonth()->toDateString();

        // Get previous month data
        $previousMonthStart = Carbon::now()->subMonth()->startOfMonth()->toDateString();
        $previousMonthEnd = Carbon::now()->subMonth()->endOfMonth()->toDateString();

        // Get partners with data in both months for proper growth calculation
        $partnersData = [];

        // Get partners from new system
        $newSystemPartners = DB::table('partners')
            ->select('id', 'company_name')
            ->get();

        foreach ($newSystemPartners as $partner)
        {
            $partnerId = $partner->id;

            // Current month counts
            $currentNewSystem = DB::table('licenses')
                ->where('partner_id', $partnerId)
                ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
                ->count();

            $currentLegacySystem = DB::connection('mysql_secondary')
                ->table('ep_config')
                ->join('licenca_emitadas', 'ep_config.id_confi', '=', 'licenca_emitadas.licenca_id')
                ->where('licenca_emitadas.partner_id', $partnerId)
                ->whereBetween('ep_config.data_activacao', [$currentMonthStart, $currentMonthEnd])
                ->count();

            $currentTotal = $currentNewSystem + $currentLegacySystem;

            // Previous month counts
            $previousNewSystem = DB::table('licenses')
                ->where('partner_id', $partnerId)
                ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
                ->count();

            $previousLegacySystem = DB::connection('mysql_secondary')
                ->table('ep_config')
                ->join('licenca_emitadas', 'ep_config.id_confi', '=', 'licenca_emitadas.licenca_id')
                ->where('licenca_emitadas.partner_id', $partnerId)
                ->whereBetween('ep_config.data_activacao', [$previousMonthStart, $previousMonthEnd])
                ->count();

            $previousTotal = $previousNewSystem + $previousLegacySystem;

            // Calculate growth
            $growth = 0;
            if ($previousTotal > 0)
            {
                $growth = (($currentTotal - $previousTotal) / $previousTotal) * 100;
            }
            elseif ($currentTotal > 0)
            {
                $growth = 100; // If there were no licenses before but there are now, that's 100% growth
            }

            $partnersData[] = [
                'partner_id' => $partnerId,
                'partner_name' => $partner->company_name,
                'current_month' => $currentTotal,
                'previous_month' => $previousTotal,
                'growth' => round($growth, 2)
            ];
        }

        // Sort by growth (descending)
        usort($partnersData, function ($a, $b)
        {
            return $b['growth'] <=> $a['growth'];
        });

        // Return top partners
        return array_slice($partnersData, 0, $limit);
    }
}