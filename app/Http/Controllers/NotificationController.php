<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Contracts\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Notification::class);

        $notifications = Notification::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        Notification::query()
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return view('notifications.index', [
            'notifications' => $notifications,
        ]);
    }
}
