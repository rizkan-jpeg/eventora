<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists($request->query('status'), Order::STATUSES) ? $request->query('status') : null;
        $event = $request->filled('event') ? Event::where('slug', $request->query('event'))->first() : null;
        $orders = Order::with(['user', 'event'])->withCount('tickets')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($event, fn ($q) => $q->where('event_id', $event->id))
            ->latest()->paginate(15)->withQueryString();
        $events = Event::orderBy('starts_at')->get(['id', 'title', 'slug']);

        return view('admin.orders.index', compact('orders', 'status', 'event', 'events'));
    }
}
