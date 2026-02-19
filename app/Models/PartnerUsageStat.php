<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerUsageStat extends Model
{
    use HasFactory;

    protected $fillable = [
    'partner_id',
    'date',
    'total_sessions',
    'total_time_seconds',
    'avg_session_seconds',
    'hourly_distribution',
    'weekday_distribution',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
    'date' => 'date',
    'total_sessions' => 'integer',
    'total_time_seconds' => 'integer',
    'avg_session_seconds' => 'integer',
    'hourly_distribution' => 'array',
    'weekday_distribution' => 'array',
    ];

    /**
     * Get the partner that these stats belong to.
     */
    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Get formatted total time
     */
    public function getFormattedTotalTimeAttribute()
    {
        $hours = floor($this->total_time_seconds / 3600);
        $minutes = floor(($this->total_time_seconds % 3600) / 60);

        return sprintf('%d horas, %d minutos', $hours, $minutes);
    }

    /**
     * Get formatted average session time
     */
    public function getFormattedAvgSessionTimeAttribute()
    {
        $minutes = floor($this->avg_session_seconds / 60);
        $seconds = $this->avg_session_seconds % 60;

        return sprintf('%d minutos, %d segundos', $minutes, $seconds);
    }

    /**
     * Get peak hour of usage
     */
    public function getPeakHourAttribute()
    {
        if (!$this->hourly_distribution)
        {
            return null;
        }

        $maxUsage = max($this->hourly_distribution);
        $peakHour = array_search($maxUsage, $this->hourly_distribution);

        return sprintf('%02d:00 - %02d:00', $peakHour, ($peakHour + 1) % 24);
    }

    /**
     * Get most active day of the week
     */
    public function getMostActiveDayAttribute()
    {
        if (!$this->weekday_distribution)
        {
            return null;
        }

        $maxUsage = max($this->weekday_distribution);
        $dayIndex = array_search($maxUsage, $this->weekday_distribution);

        $days = [
            'Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira',
            'Quinta-feira', 'Sexta-feira', 'Sábado'
        ];

        return $days[$dayIndex];
    }

    /**
     * Obter estatísticas para um intervalo de datas
     *
     * @param int $partnerId
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public static function getStatsForDateRange($partnerId, $startDate, $endDate)
    {
        $stats = self::where('partner_id', $partnerId)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        if ($stats->isEmpty())
        {
            return [
                'total_sessions' => 0,
                'total_time_seconds' => 0,
                'avg_session_seconds' => 0,
                'hourly_distribution' => array_fill(0, 24, 0),
                'weekday_distribution' => array_fill(0, 7, 0),
                'formatted_total_time' => '0 horas, 0 minutos',
                'formatted_avg_session_time' => '0 minutos, 0 segundos',
                'peak_hour' => 'N/A',
                'most_active_day' => 'N/A',
            ];
        }

        // Agregar estatísticas
        $totalSessions = $stats->sum('total_sessions');
        $totalTimeSeconds = $stats->sum('total_time_seconds');
        $avgSessionSeconds = $totalSessions > 0 ? $totalTimeSeconds / $totalSessions : 0;

        // Agregar distribuição por hora
        $hourlyDist = array_fill(0, 24, 0);
        foreach ($stats as $stat)
        {
            if ($stat->hourly_distribution)
            {
                foreach ($stat->hourly_distribution as $hour => $seconds)
                {
                    $hourlyDist[$hour] += $seconds;
                }
            }
        }

        // Agregar distribuição por dia da semana
        $weekdayDist = array_fill(0, 7, 0);
        foreach ($stats as $stat)
        {
            if ($stat->weekday_distribution)
            {
                foreach ($stat->weekday_distribution as $day => $seconds)
                {
                    $weekdayDist[$day] += $seconds;
                }
            }
        }

        // Formatar tempos
        $hours = floor($totalTimeSeconds / 3600);
        $minutes = floor(($totalTimeSeconds % 3600) / 60);
        $formattedTotalTime = sprintf('%d horas, %d minutos', $hours, $minutes);

        $avgMinutes = floor($avgSessionSeconds / 60);
        $avgSeconds = floor($avgSessionSeconds % 60);
        $formattedAvgSessionTime = sprintf('%d minutos, %d segundos', $avgMinutes, $avgSeconds);

        // Encontrar pico de hora
        $maxHourlyUsage = max($hourlyDist);
        $peakHour = array_search($maxHourlyUsage, $hourlyDist);
        $formattedPeakHour = sprintf('%02d:00 - %02d:00', $peakHour, ($peakHour + 1) % 24);

        // Encontrar dia mais ativo
        $maxWeekdayUsage = max($weekdayDist);
        $mostActiveDay = array_search($maxWeekdayUsage, $weekdayDist);
        $days = [
            'Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira',
            'Quinta-feira', 'Sexta-feira', 'Sábado'
        ];
        $formattedMostActiveDay = $days[$mostActiveDay];

        return [
            'total_sessions' => $totalSessions,
            'total_time_seconds' => $totalTimeSeconds,
            'avg_session_seconds' => $avgSessionSeconds,
            'hourly_distribution' => $hourlyDist,
            'weekday_distribution' => $weekdayDist,
            'formatted_total_time' => $formattedTotalTime,
            'formatted_avg_session_time' => $formattedAvgSessionTime,
            'peak_hour' => $formattedPeakHour,
            'most_active_day' => $formattedMostActiveDay,
        ];
    }
}