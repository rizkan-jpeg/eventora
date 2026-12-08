<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = ['pending' => 'Menunggu bayar', 'paid' => 'Lunas', 'cancelled' => 'Dibatalkan'];
    public const TONES = ['pending' => 'warn', 'paid' => 'ok', 'cancelled' => 'neutral'];
    public const METHODS = ['va_bca' => 'Virtual Account BCA', 'qris' => 'QRIS', 'ewallet' => 'E-wallet'];
    public const MAX_TICKETS = 5;

    protected $fillable = ['code', 'user_id', 'event_id', 'total', 'status', 'payment_method', 'paid_at', 'created_at'];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $o) {
            do {
                $o->code = 'EVT-'.Str::upper(Str::random(6));
            } while (static::where('code', $o->code)->exists());
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /** Payment window for the simulated checkout. */
    public function expiresAt()
    {
        return $this->created_at->copy()->addHours(2);
    }

    public function cancel(): void
    {
        DB::transaction(function () {
            foreach ($this->tickets->groupBy('ticket_type_id') as $typeId => $tickets) {
                TicketType::whereKey($typeId)->decrement('sold', $tickets->count());
            }
            $this->update(['status' => 'cancelled']);
        });
    }
}
