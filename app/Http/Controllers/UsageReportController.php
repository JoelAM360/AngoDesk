<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\PartnerUsageStat;
use App\Models\PartnerUsageLog;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class UsageReportController extends Controller
{
    /**
     * Exibir página de relatórios de uso dos parceiros
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Obter filtros da requisição
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());
        $partnerId = $request->input('partner_id');
        $reportType = $request->input('report_type', 'summary');

        // Lista de parceiros para o filtro
        $partners = Partner::orderBy('company_name')->get();

        // Inicializar dados do relatório vazios
        $reportData = null;
        $chartData = null;

        // Se houver filtros, gerar o relatório
        if ($request->has('generate_report'))
        {
            if ($partnerId)
            {
                // Relatório para um parceiro específico
                $partner = Partner::findOrFail($partnerId);
                $reportData = $this->generatePartnerReport($partner, $startDate, $endDate, $reportType);
                $chartData = $this->generateChartData($partner, $startDate, $endDate, $reportType);
            }
            else
            {
                // Relatório comparativo de todos os parceiros
                $reportData = $this->generateComparativeReport($startDate, $endDate);
                $chartData = $this->generateComparativeChartData($startDate, $endDate);
            }
        }

        return view('report.report-use', compact(
            'partners',
            'startDate',
            'endDate',
            'partnerId',
            'reportType',
            'reportData',
            'chartData'
        ));
    }

    /**
     * Gerar relatório para um parceiro específico
     *
     * @param  \App\Models\Partner  $partner
     * @param  string  $startDate
     * @param  string  $endDate
     * @param  string  $reportType
     * @return array
     */
    protected function generatePartnerReport($partner, $startDate, $endDate, $reportType)
    {
        // Obter estatísticas agregadas para o período
        $aggregatedStats = PartnerUsageStat::getStatsForDateRange(
            $partner->id,
            $startDate,
            $endDate
        );

        // Relatório detalhado por dia
        $dailyStats = [];
        if ($reportType == 'daily')
        {
            $period = CarbonPeriod::create($startDate, $endDate);

            foreach ($period as $date)
            {
                $dateStr = $date->toDateString();
                $stat = PartnerUsageStat::where('partner_id', $partner->id)
                    ->where('date', $dateStr)
                    ->first();

                if ($stat)
                {
                    $dailyStats[] = [
                        'date' => $dateStr,
                        'total_sessions' => $stat->total_sessions,
                        'total_time' => $stat->formatted_total_time,
                        'avg_session_time' => $stat->formatted_avg_session_time,
                        'peak_hour' => $stat->peak_hour,
                    ];
                }
                else
                {
                    $dailyStats[] = [
                        'date' => $dateStr,
                        'total_sessions' => 0,
                        'total_time' => '0 horas, 0 minutos',
                        'avg_session_time' => '0 minutos, 0 segundos',
                        'peak_hour' => 'N/A',
                    ];
                }
            }
        }

        // Sessões mais recentes
        $recentSessions = PartnerUsageLog::where('partner_id', $partner->id)
            ->whereBetween('session_start', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('session_start', 'desc')
            ->take(10)
            ->get();

        return [
            'partner' => $partner,
            'period' => [
                'start' => Carbon::parse($startDate)->format('d/m/Y'),
                'end' => Carbon::parse($endDate)->format('d/m/Y'),
            ],
            'summary' => $aggregatedStats,
            'daily_stats' => $dailyStats,
            'recent_sessions' => $recentSessions,
        ];
    }

    /**
     * Gerar dados para os gráficos do relatório de um parceiro
     *
     * @param  \App\Models\Partner  $partner
     * @param  string  $startDate
     * @param  string  $endDate
     * @param  string  $reportType
     * @return array
     */
    protected function generateChartData($partner, $startDate, $endDate, $reportType)
    {
        // Dados para gráfico de distribuição por hora do dia
        $hourlyData = PartnerUsageStat::where('partner_id', $partner->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->reduce(function ($carry, $item)
            {
                $hourly = $item->hourly_distribution ?: array_fill(0, 24, 0);

                for ($i = 0; $i < 24; $i++)
                {
                    $carry[$i] += $hourly[$i] ?? 0;
                }

                return $carry;
            }, array_fill(0, 24, 0));

        // Converter para horas e tornar adequado para gráficos
        $hourlyChartData = [];
        for ($i = 0; $i < 24; $i++)
        {
            $hourlyChartData[] = [
                'hour' => sprintf('%02d:00', $i),
                'usage' => round($hourlyData[$i] / 3600, 1), // Converter segundos para horas
            ];
        }

        // Dados para gráfico de distribuição por dia da semana
        $weekdayData = PartnerUsageStat::where('partner_id', $partner->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->reduce(function ($carry, $item)
            {
                $weekday = $item->weekday_distribution ?: array_fill(0, 7, 0);

                for ($i = 0; $i < 7; $i++)
                {
                    $carry[$i] += $weekday[$i] ?? 0;
                }

                return $carry;
            }, array_fill(0, 7, 0));

        // Converter para horas e formatar para gráficos
        $weekdayNames = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
        $weekdayChartData = [];
        for ($i = 0; $i < 7; $i++)
        {
            $weekdayChartData[] = [
                'day' => $weekdayNames[$i],
                'usage' => round($weekdayData[$i] / 3600, 1), // Converter segundos para horas
            ];
        }

        // Se for relatório diário, adicionar também dados de uso diário
        $dailyUsageData = [];
        if ($reportType == 'daily')
        {
            $period = CarbonPeriod::create($startDate, $endDate);

            foreach ($period as $date)
            {
                $dateStr = $date->toDateString();
                $stat = PartnerUsageStat::where('partner_id', $partner->id)
                    ->where('date', $dateStr)
                    ->first();

                $dailyUsageData[] = [
                    'date' => $date->format('d/m'),
                    'usage' => $stat ? round($stat->total_time_seconds / 3600, 1) : 0, // Horas
                    'sessions' => $stat ? $stat->total_sessions : 0,
                ];
            }
        }

        return [
            'hourly' => $hourlyChartData,
            'weekday' => $weekdayChartData,
            'daily' => $dailyUsageData,
        ];
    }

    /**
     * Gerar relatório comparativo de todos os parceiros
     *
     * @param  string  $startDate
     * @param  string  $endDate
     * @return array
     */
    protected function generateComparativeReport($startDate, $endDate)
    {
        // Obter todos os parceiros
        $partners = Partner::orderBy('company_name')->get();

        // Dados de uso por parceiro
        $partnerStats = [];

        foreach ($partners as $partner)
        {
            $stats = PartnerUsageStat::getStatsForDateRange(
                $partner->id,
                $startDate,
                $endDate
            );

            // Calcular engajamento médio semanal
            $totalDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
            $totalWeeks = $totalDays / 7;
            $weeklyEngagement = $totalWeeks > 0 ? $stats['total_time_seconds'] / (3600 * $totalWeeks) : 0;

            $partnerStats[] = [
                'partner' => $partner,
                'total_sessions' => $stats['total_sessions'],
                'total_time' => $stats['formatted_total_time'],
                'avg_session_time' => $stats['formatted_avg_session_time'],
                'weekly_engagement_hours' => round($weeklyEngagement, 1),
                'peak_hour' => $stats['peak_hour'],
                'most_active_day' => $stats['most_active_day'],
            ];
        }

        // Ordenar pelo tempo total de uso (decrescente)
        usort($partnerStats, function ($a, $b)
        {
            return $b['total_sessions'] <=> $a['total_sessions'];
        });

        return [
            'period' => [
                'start' => Carbon::parse($startDate)->format('d/m/Y'),
                'end' => Carbon::parse($endDate)->format('d/m/Y'),
            ],
            'partner_stats' => $partnerStats,
        ];
    }

    /**
     * Gerar dados para gráficos do relatório comparativo
     *
     * @param  string  $startDate
     * @param  string  $endDate
     * @return array
     */
    protected function generateComparativeChartData($startDate, $endDate)
    {
        // Obter todos os parceiros
        $partners = Partner::orderBy('company_name')->get();

        // Dados para gráfico de uso total por parceiro
        $usageByPartner = [];

        foreach ($partners as $partner)
        {
            $stats = PartnerUsageStat::getStatsForDateRange(
                $partner->id,
                $startDate,
                $endDate
            );

            // Só incluir parceiros que tiveram algum uso
            if ($stats['total_time_seconds'] > 0)
            {
                $usageByPartner[] = [
                    'partner' => $partner->company_name,
                    'hours' => round($stats['total_time_seconds'] / 3600, 1),
                    'sessions' => $stats['total_sessions'],
                ];
            }
        }

        // Ordenar por tempo de uso
        usort($usageByPartner, function ($a, $b)
        {
            return $b['hours'] <=> $a['hours'];
        });

        // Limitar aos 10 parceiros mais ativos
        $usageByPartner = array_slice($usageByPartner, 0, 10);

        // Dados para gráfico de engajamento semanal médio
        $weeklyEngagement = [];
        $totalDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
        $totalWeeks = $totalDays / 7;

        foreach ($partners as $partner)
        {
            $stats = PartnerUsageStat::getStatsForDateRange(
                $partner->id,
                $startDate,
                $endDate
            );

            $weeklyHours = $totalWeeks > 0 ? $stats['total_time_seconds'] / (3600 * $totalWeeks) : 0;

            // Só incluir parceiros com engajamento significativo
            if ($weeklyHours >= 0.1)
            {
                $weeklyEngagement[] = [
                    'partner' => $partner->company_name,
                    'hours' => round($weeklyHours, 1),
                ];
            }
        }

        // Ordenar por engajamento semanal
        usort($weeklyEngagement, function ($a, $b)
        {
            return $b['hours'] <=> $a['hours'];
        });

        // Limitar aos 10 parceiros com maior engajamento
        $weeklyEngagement = array_slice($weeklyEngagement, 0, 10);

        return [
            'usage_by_partner' => $usageByPartner,
            'weekly_engagement' => $weeklyEngagement,
        ];
    }

    /**
     * Exportar relatório de uso em CSV
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportCsv(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());
        $partnerId = $request->input('partner_id');

        // Nome do arquivo
        $filename = 'relatorio-uso-parceiros_' . date('Y-m-d') . '.csv';

        // Configurar resposta CSV
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        // Gerar CSV
        $callback = function () use ($startDate, $endDate, $partnerId)
        {
            $file = fopen('php://output', 'w');

            // Adicionar BOM para UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Cabeçalhos CSV
            fputcsv($file, [
                'Parceiro',
                'Total de Sessões',
                'Tempo Total (horas)',
                'Tempo Médio por Sessão (min)',
                'Engajamento Semanal (horas)',
                'Hora Pico',
                'Dia Mais Ativo',
            ]);

            // Dados
            $partners = $partnerId
                ? Partner::where('id', $partnerId)->get()
                : Partner::orderBy('company_name')->get();

            $totalDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
            $totalWeeks = $totalDays / 7;

            foreach ($partners as $partner)
            {
                $stats = PartnerUsageStat::getStatsForDateRange(
                    $partner->id,
                    $startDate,
                    $endDate
                );

                $totalHours = round($stats['total_time_seconds'] / 3600, 2);
                $avgMinutes = round($stats['avg_session_seconds'] / 60, 2);
                $weeklyHours = $totalWeeks > 0 ? round($stats['total_time_seconds'] / (3600 * $totalWeeks), 2) : 0;

                fputcsv($file, [
                    $partner->company_name,
                    $stats['total_sessions'],
                    $totalHours,
                    $avgMinutes,
                    $weeklyHours,
                    $stats['peak_hour'],
                    $stats['most_active_day'],
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}