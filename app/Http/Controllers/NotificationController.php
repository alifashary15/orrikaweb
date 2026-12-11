<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $r)
    {
        $notifications = $r->user()->notifications()->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function open(Request $r, string $id)
    {
        $n = $r->user()->notifications()->findOrFail($id);
        $n->markAsRead();

        return redirect($n->data['url'] ?? route('dashboard'));
    }

    public function readAll(Request $r)
    {
        $r->user()->unreadNotifications->markAsRead();

        return back();
    }
}
