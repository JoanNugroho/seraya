<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $onlyUnread = $request->boolean('unread');
        $query = $onlyUnread ? $user->unreadNotifications() : $user->notifications();
        $notifications = $query->orderByDesc('id')->paginate(20)->appends($request->only('unread'));

        return view('notifications.index', [
            'notifications' => $notifications,
            'onlyUnread' => $onlyUnread,
            'unread' => $onlyUnread ? $notifications->total() : $user->unreadNotifications()->count(),
            'total' => $onlyUnread ? $user->notifications()->count() : $notifications->total(),
        ]);
    }

    public function show(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->whereKey($id)->firstOrFail();
        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;
        $host = is_string($url) ? parse_url($url, PHP_URL_HOST) : null;
        $relatif = is_string($url) && str_starts_with($url, '/') && ! str_starts_with($url, '//');

        // Hanya ikuti URL milik aplikasi sendiri (cegah open redirect).
        if (is_string($url) && ! preg_match('/[\x00-\x20\x7F\\\\]/', $url) && ($relatif || ($host !== null && $host === $request->getHost()))) {
            return redirect($url);
        }

        return redirect()->route('notifications.index');
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return redirect()->route('notifications.index')->with('status', 'Semua notifikasi sudah ditandai dibaca.');
    }
}
