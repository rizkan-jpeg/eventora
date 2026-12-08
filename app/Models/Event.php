<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    public const CATEGORIES = ['Musik', 'Konferensi', 'Workshop', 'Festival'];
    public const STATUSES = ['draft' => 'Draf', 'published' => 'Tayang', 'cancelled' => 'Dibatalkan'];

    protected $fillable = ['title', 'category', 'venue', 'city', 'starts_at', 'ends_at', 'cover', 'description', 'status', 'created_at'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (Event $e) {
            if (! $e->slug || $e->isDirty('title')) {
                $base = Str::slug($e->title);
                $slug = $base;
                for ($i = 2; static::where('slug', $slug)->where('id', '!=', $e->id ?? 0)->exists(); $i++) {
                    $slug = "$base-$i";
                }
                $e->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(TicketType::class)->orderBy('price');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeUpcoming($q)
    {
        return $q->where('status', 'published')->where('starts_at', '>', now());
    }

    public function isOnSale(): bool
    {
        return $this->status === 'published' && $this->starts_at->isFuture();
    }

    public function coverUrl(int $w = 900, int $h = 600): string
    {
        $id = $this->cover ?: '1540039155733-5bb30b53aa14';

        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&h={$h}&q=75";
    }

    public function fromPrice(): ?int
    {
        return $this->ticketTypes->min('price');
    }

    public function remaining(): int
    {
        return $this->ticketTypes->sum(fn ($t) => $t->remaining());
    }
}
