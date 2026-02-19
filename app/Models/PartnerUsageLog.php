<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PartnerUsageLog extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'partner_id',
    'session_start',
    'session_end',
    'duration_seconds',
    'ip_address',
    'user_agent',
    'session_id',
    'actions_performed',
    'exit_method',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
    'session_start' => 'datetime',
    'session_end' => 'datetime',
    'actions_performed' => 'array',
    'duration_seconds' => 'integer',
    ];

    /**
     * Get the user that this log entry belongs to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the partner that this log entry belongs to.
     */
    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Finaliza a sessão atual
     *
     * @param string $exitMethod
     * @return bool
     */
    public function endSession($exitMethod = 'normal')
    {
        if ($this->session_end === null)
        {
            $this->session_end = now();
            $this->exit_method = $exitMethod;

            // Calcular duração em segundos
            $start = Carbon::parse($this->session_start);
            $end = Carbon::parse($this->session_end);
            $this->duration_seconds = $end->diffInSeconds($start);

            // Atualizar estatísticas do parceiro
            if ($this->partner_id)
            {
                $partner = Partner::find($this->partner_id);
                if ($partner)
                {
                    $partner->total_usage_seconds += $this->duration_seconds;
                    $partner->total_sessions += 1;
                    $partner->last_activity_at = now();
                    $partner->save();

                    // Atualizar estatísticas diárias
                    $this->updateDailyStats($partner);
                }
            }

            return $this->save();
        }

        return false;
    }

    /**
     * Atualiza ou cria estatísticas diárias para o parceiro
     *
     * @param Partner $partner
     * @return void
     */
    protected function updateDailyStats(Partner $partner)
    {
        $date = Carbon::parse($this->session_start)->toDateString();

        // Encontrar ou criar registro de estatística para esta data
        $stats = PartnerUsageStat::firstOrNew([
            'partner_id' => $partner->id,
            'date' => $date,
        ]);

        // Incrementar total de sessões
        $stats->total_sessions += 1;

        // Adicionar duração da sessão
        $stats->total_time_seconds += $this->duration_seconds;

        // Calcular média da sessão
        $stats->avg_session_seconds = $stats->total_sessions > 0
            ? $stats->total_time_seconds / $stats->total_sessions
            : 0;

        // Atualizar distribuição por hora
        $hourDist = $stats->hourly_distribution ?: array_fill(0, 24, 0);
        $hour = Carbon::parse($this->session_start)->hour;
        $hourDist[$hour] += $this->duration_seconds;
        $stats->hourly_distribution = $hourDist;

        // Atualizar distribuição por dia da semana (0 = Domingo, 6 = Sábado)
        $weekdayDist = $stats->weekday_distribution ?: array_fill(0, 7, 0);
        $weekday = Carbon::parse($this->session_start)->dayOfWeek;
        $weekdayDist[$weekday] += $this->duration_seconds;
        $stats->weekday_distribution = $weekdayDist;

        $stats->save();
    }

    /**
     * Registra uma nova ação realizada pelo usuário
     *
     * @param string $action
     * @return void
     */
    public function recordAction($action)
    {
        $actions = $this->actions_performed ?: [];
        $actions[] = [
            'action' => $action,
            'timestamp' => now()->toDateTimeString(),
        ];

        $this->actions_performed = $actions;
        $this->save();
    }

    /**
     * Obtém a duração formatada da sessão
     *
     * @return string
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration_seconds)
        {
            return 'Sessão ativa';
        }

        $hours = floor($this->duration_seconds / 3600);
        $minutes = floor(($this->duration_seconds % 3600) / 60);
        $seconds = $this->duration_seconds % 60;

        if ($hours > 0)
        {
            return sprintf('%dh %02dm %02ds', $hours, $minutes, $seconds);
        }
        else
        {
            return sprintf('%02dm %02ds', $minutes, $seconds);
        }
    }
}