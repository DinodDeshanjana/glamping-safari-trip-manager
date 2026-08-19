<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function index(): void
    {
        $this->view('notifications/index', [
            'pageTitle' => 'Notifications',
            'notifications' => NotificationService::allForCurrentUser(),
            'unreadCount' => NotificationService::unreadCountForCurrentUser(),
        ]);
    }

    public function markAsRead(int $id): void
    {
        $this->requireCsrf();
        NotificationService::markAsRead($id);
        $this->back('/notifications');
    }

    public function markAllAsRead(): void
    {
        $this->requireCsrf();
        NotificationService::markAllAsReadForCurrentUser();
        $this->back('/notifications');
    }

    public function unreadCount(): void
    {
        header('Content-Type: application/json');
        echo json_encode(['count' => NotificationService::unreadCountForCurrentUser()]);
    }
}