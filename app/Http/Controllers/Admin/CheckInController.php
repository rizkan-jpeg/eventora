<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function index()
    {
        $recent = Ticket::with(['type', 'order.event'])->whereNotNull('checked_in_at')->latest('checked_in_at')->take(8)->get();

        return view('admin.checkin', compact('recent'));
    }

    public function store(Request $request)
    {
        $code = strtoupper(trim((string) $request->validate(['code' => ['required', 'string', 'max:20']])['code']));
        $ticket = Ticket::with(['order.event', 'type'])->where('code', $code)->first();

        $error = match (true) {
            ! $ticket => "Kode $code tidak ditemukan.",
            $ticket->order->status !== 'paid' => "Tiket $code belum lunas.",
            $ticket->checked_in_at !== null => "Tiket $code sudah dipakai masuk pada ".$ticket->checked_in_at->translatedFormat('j M, H.i').'.',
            default => null,
        };
        if ($error) {
            return back()->withInput()->with('error', $error);
        }
        $ticket->update(['checked_in_at' => now()]);

        return back()->with('ok', "Masuk: {$ticket->holder_name} · {$ticket->type->name} · {$ticket->order->event->title}");
    }
}
