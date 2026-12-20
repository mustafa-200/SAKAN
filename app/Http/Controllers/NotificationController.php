<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->siteNotifications()->paginate(20);

        return view('theme.notifications', compact('notifications'));
    }

    public function markRead(Request $request, $id)
    {
        // إشعار حد تاني بيطلع 404، مش بيتمسح ولا بيتقري
        $notification = $request->user()->siteNotifications()->findOrFail($id);
        $notification->update(['read_at' => $notification->read_at ?? now()]);

        return $notification->url && $request->boolean('go')
            ? redirect($notification->url)
            : back();
    }

    public function markAllRead(Request $request)
    {
        $request->user()->siteNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'اتعلّمت كل الإشعارات كمقروءة.');
    }
}
