<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Exibir todas as notificações
     */
    public function index()
    {
        // Verificar se a tabela existe e criar se necessário
        $this->notificationService->createNotificationsTableIfNotExists();

        // Obter todas as notificações
        $notificacoes = $this->notificationService->getUnreadNotifications();

        return view('notifications.index', compact('notificacoes'));
    }

    /**
     * Obter contagem de notificações não lidas (para AJAX)
     */
    public function unreadCount()
    {
        $count = $this->notificationService->getUnreadNotifications()->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Marcar notificação como lida
     */
    public function markAsRead($id)
    {
        $this->notificationService->markAsRead($id);

        return back()->with('success', 'Notificação marcada como lida');
    }

    /**
     * Marcar todas as notificações como lidas
     */
    public function markAllAsRead()
    {
        $this->notificationService->markAllAsRead();

        return back()->with('success', 'Todas as notificações foram marcadas como lidas');
    }

    /**
     * Verificar licenças e gerar notificações (pode ser chamado por um comando agendado)
     */
    public function checkLicenses()
    {
        // Verificar se a tabela existe e criar se necessário
        $this->notificationService->createNotificationsTableIfNotExists();

        $count = $this->notificationService->checkLicenses();

        Log::info("Verificação de licenças concluída. {$count} notificações geradas.");

        return response()->json([
            'success' => true,
            'message' => "{$count} notificações geradas"
        ]);
    }
}