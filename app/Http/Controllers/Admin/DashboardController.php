<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $paid = Order::where('status', 'paid');
        $stats = [
            'revenue' => (clone $paid)->sum('total'),
            'tickets' => Ticket::whereHas('order', fn ($q) => $q->where('status', 'paid'))->count(),
            'pending' => Order::where('status', 'pending')->count(),
            'checked' => Ticket::whereNotNull('checked_in_at')->count(),
        ];
        // Revenue per day, last 14 days.
        $days = collect(range(13, 0))->map(fn ($d) => today()->subDays($d));
        $byDay = (clone $paid)->where('paid_at', '>=', today()->subDays(13))->get(['paid_at', 'total'])
            ->groupBy(fn ($o) => $o->paid_at->toDateString())->map->sum('total');
        $series = $days->map(fn ($d) => ['date' => $d, 'total' => $byDay[$d->toDateString()] ?? 0]);

        $events = Event::upcoming()->with('ticketTypes')->orderBy('starts_at')->take(5)->get();
        $latest = Order::with(['user', 'event'])->latest()->take(6)->get();

        return view('dashboard.admin', compact('stats', 'series', 'events', 'latest'));
    }
}
