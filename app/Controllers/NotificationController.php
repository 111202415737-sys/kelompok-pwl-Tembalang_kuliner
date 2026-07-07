<?php

namespace App\Controllers;

use App\Models\NotificationModel;

class NotificationController extends BaseController
{
    protected NotificationModel $notificationModel;

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
    }

    /**
     * Full notification history. Viewing this page marks everything as
     * read - the bell dropdown (rendered in every layout) only shows a
     * preview + unread count.
     */
    public function index()
    {
        $userId = (int) session()->get('user_id');

        $notifications = $this->notificationModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->paginate(20);

        $this->notificationModel->markAsRead($userId);

        return view('notifications/index', [
            'title'         => 'Notifikasi',
            'notifications' => $notifications,
            'pager'         => $this->notificationModel->pager,
        ]);
    }

    public function markRead()
    {
        $this->notificationModel->markAsRead((int) session()->get('user_id'));

        return redirect()->back();
    }
}
