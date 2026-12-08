<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('ticketTypes')
            ->withSum(['orders as revenue' => fn ($q) => $q->where('status', 'paid')], 'total')
            ->orderByRaw("case when status = 'published' and starts_at > ? then 0 when status = 'draft' then 1 else 2 end", [now()])
            ->orderBy('starts_at')->get();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $event = new Event(['status' => 'draft', 'category' => 'Musik', 'starts_at' => now()->addMonth()->setTime(19, 0)]);
        $event->setRelation('ticketTypes', collect());

        return view('admin.events.form', compact('event'));
    }

    public function store(Request $request)
    {
        [$data, $types] = $this->validated($request);
        DB::transaction(function () use ($data, $types) {
            $event = Event::create($data);
            foreach ($types as $t) {
                $event->ticketTypes()->create($t);
            }
        });

        return redirect()->route('admin.events.index')->with('ok', 'Acara dibuat.');
    }

    public function edit(Event $event)
    {
        $event->load('ticketTypes');

        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        [$data, $types] = $this->validated($request, $event);
        DB::transaction(function () use ($event, $data, $types) {
            $event->update($data);
            $keep = [];
            foreach ($types as $t) {
                $row = isset($t['id']) ? $event->ticketTypes()->find($t['id']) : null;
                $row ? $row->update($t) : $row = $event->ticketTypes()->create($t);
                $keep[] = $row->id;
            }
            // Tiers that already sold tickets are never removed.
            $event->ticketTypes()->whereNotIn('id', $keep)->where('sold', 0)->delete();
        });

        return redirect()->route('admin.events.index')->with('ok', 'Acara diperbarui.');
    }

    public function destroy(Event $event)
    {
        if ($event->orders()->where('status', 'paid')->exists()) {
            return back()->with('error', 'Acara yang sudah punya penjualan lunas tidak bisa dihapus. Ubah statusnya ke Dibatalkan.');
        }
        $event->delete();

        return redirect()->route('admin.events.index')->with('ok', 'Acara dihapus.');
    }

    private function validated(Request $request, ?Event $event = null): array
    {
        $request->merge(['types' => array_values(array_filter($request->input('types', []), fn ($t) => filled($t['name'] ?? null)))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(Event::CATEGORIES)],
            'venue' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:40'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'cover' => ['nullable', 'string', 'regex:/^[0-9]{10,13}-[0-9a-f]{12}$/'],
            'description' => ['required', 'string', 'max:3000'],
            'status' => ['required', Rule::in(array_keys(Event::STATUSES))],
            'types' => ['required', 'array', 'min:1', 'max:4'],
            'types.*.id' => ['nullable', 'integer'],
            'types.*.name' => ['required', 'string', 'max:40'],
            'types.*.price' => ['required', 'integer', 'min:0', 'max:50000000'],
            'types.*.quota' => ['required', 'integer', 'min:1', 'max:100000'],
        ], [
            'types.required' => 'Isi minimal satu jenis tiket.',
            'cover.regex' => 'Gunakan ID foto Unsplash, mis. 1540039155733-5bb30b53aa14.',
            'ends_at.after' => 'Waktu selesai harus setelah waktu mulai.',
        ]);
        $types = $data['types'];
        unset($data['types']);

        if ($event) {
            $sold = $event->ticketTypes()->pluck('sold', 'id');
            foreach ($types as $i => $t) {
                if (isset($t['id']) && $t['quota'] < ($sold[$t['id']] ?? 0)) {
                    throw ValidationException::withMessages(["types.$i.quota" => 'Kuota tidak boleh di bawah tiket terjual ('.$sold[$t['id']].').']);
                }
            }
        }

        return [$data, $types];
    }
}
