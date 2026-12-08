<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $tickets = \App\Models\Ticket::with(['type', 'order.event'])
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', 'paid')->whereHas('event', fn ($q) => $q->where('starts_at', '>', now())))
            ->get()->sortBy(fn ($t) => $t->order->event->starts_at);
        $pending = $user->orders()->with('event')->where('status', 'pending')->latest()->get();
        $spent = $user->orders()->where('status', 'paid')->sum('total');
        $suggested = Event::upcoming()->with('ticketTypes')->orderBy('starts_at')->take(3)->get();

        return view('dashboard.user', compact('tickets', 'pending', 'spent', 'suggested'));
    }

    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with(['event'])->withCount('tickets')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function store(Request $request, Event $event)
    {
        abort_unless($event->isOnSale(), 404);
        $data = $request->validate([
            'qty' => ['required', 'array'],
            'qty.*' => ['integer', 'min:0', 'max:'.Order::MAX_TICKETS],
            'holder_name' => ['required', 'string', 'max:80'],
        ]);
        $qty = array_filter(array_map('intval', $data['qty']));
        if (! $qty) {
            throw ValidationException::withMessages(['qty' => 'Pilih minimal satu tiket.']);
        }
        if (array_sum($qty) > Order::MAX_TICKETS) {
            throw ValidationException::withMessages(['qty' => 'Maksimal '.Order::MAX_TICKETS.' tiket per pesanan.']);
        }

        $order = DB::transaction(function () use ($event, $qty, $data, $request) {
            $types = TicketType::where('event_id', $event->id)->whereIn('id', array_keys($qty))->lockForUpdate()->get()->keyBy('id');
            $total = 0;
            foreach ($qty as $id => $n) {
                $type = $types[$id] ?? throw ValidationException::withMessages(['qty' => 'Jenis tiket tidak valid.']);
                if ($type->remaining() < $n) {
                    throw ValidationException::withMessages(['qty' => "Sisa tiket {$type->name} tinggal {$type->remaining()}."]);
                }
                $total += $type->price * $n;
            }
            $order = $event->orders()->create(['user_id' => $request->user()->id, 'total' => $total]);
            foreach ($qty as $id => $n) {
                $types[$id]->increment('sold', $n);
                for ($i = 0; $i < $n; $i++) {
                    $order->tickets()->create(['ticket_type_id' => $id, 'holder_name' => $data['holder_name'], 'price' => $types[$id]->price]);
                }
            }

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('ok', 'Tiket dipesan. Selesaikan pembayaran dalam 2 jam.');
    }

    public function show(Request $request, Order $order)
    {
        $this->own($request, $order);
        $order->load(['event', 'tickets.type']);

        return view('orders.show', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        $this->own($request, $order);
        $data = $request->validate(['payment_method' => ['required', Rule::in(array_keys(Order::METHODS))]]);
        abort_unless($order->status === 'pending', 422, 'Pesanan ini tidak menunggu pembayaran.');
        if ($order->expiresAt()->isPast()) {
            $order->cancel();

            return back()->with('error', 'Batas waktu pembayaran habis. Pesanan dibatalkan dan kuota dikembalikan.');
        }
        $order->update(['status' => 'paid', 'payment_method' => $data['payment_method'], 'paid_at' => now()]);

        return back()->with('ok', 'Pembayaran (simulasi) berhasil. E-tiket sudah terbit.');
    }

    public function cancel(Request $request, Order $order)
    {
        $this->own($request, $order);
        abort_unless($order->status === 'pending', 422, 'Hanya pesanan yang belum dibayar yang bisa dibatalkan.');
        $order->cancel();

        return redirect()->route('orders.index')->with('ok', 'Pesanan dibatalkan, kuota tiket dikembalikan.');
    }

    private function own(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 404);
    }
}
