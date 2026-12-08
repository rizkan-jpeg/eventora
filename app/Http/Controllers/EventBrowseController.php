<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventBrowseController extends Controller
{
    public function home()
    {
        $events = Event::upcoming()->with('ticketTypes')->orderBy('starts_at')->get();

        return view('welcome', ['featured' => $events->first(), 'events' => $events->skip(1)->take(6)]);
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'in:'.implode(',', Event::CATEGORIES)],
            'city' => ['nullable', 'string', 'max:40'],
        ]);
        $events = Event::upcoming()->with('ticketTypes')
            ->when($filters['q'] ?? null, fn ($q, $s) => $q->where(fn ($q) => $q->where('title', 'like', "%$s%")->orWhere('venue', 'like', "%$s%")))
            ->when($filters['category'] ?? null, fn ($q, $c) => $q->where('category', $c))
            ->when($filters['city'] ?? null, fn ($q, $c) => $q->where('city', $c))
            ->orderBy('starts_at')->get();
        $cities = Event::upcoming()->distinct()->orderBy('city')->pluck('city');

        return view('events.index', compact('events', 'filters', 'cities'));
    }

    public function show(Event $event)
    {
        abort_if($event->status === 'draft', 404);
        $event->load('ticketTypes');

        return view('events.show', compact('event'));
    }
}
