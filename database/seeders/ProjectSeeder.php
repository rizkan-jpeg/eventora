<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Fictional events, buyers and simulated orders for the portfolio demo. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(20);

        $events = [
            // title, category, venue, city, days from now, hour, cover, status, tiers [name, price, quota]
            ['Senja Akustik: Live di Taman', 'Musik', 'Taman Literasi Martha Tiahahu', 'Jakarta', 12, 18, '1459749411175-04bf5292ceea', 'published', [['Reguler', 150000, 120], ['VIP dekat panggung', 350000, 30]]],
            ['Laravel & Kopi Meetup #14', 'Konferensi', 'Coworking Dipatiukur', 'Bandung', 6, 13, '1540575467063-178a50c2df87', 'published', [['Peserta', 0, 80]]],
            ['Gelora Indie Night', 'Musik', 'Lapangan Kampus Merah Putih', 'Yogyakarta', 19, 19, '1514525253161-7a46d19cd819', 'published', [['Presale', 120000, 100], ['Reguler', 175000, 150]]],
            ['Product Summit Nusantara', 'Konferensi', 'Balai Kartini', 'Jakarta', 27, 9, '1558008258-3256797b43f3', 'published', [['Early bird', 450000, 60], ['Reguler', 650000, 120], ['Workshop pass', 950000, 30]]],
            ['Workshop Fotografi Ponsel', 'Workshop', 'Ruang Kreatif Tunjungan', 'Surabaya', 9, 10, '1655337690778-694dda7f4454', 'published', [['Peserta', 175000, 25]]],
            ['Festival Pantai Bunyi', 'Festival', 'Pantai Mertasari', 'Denpasar', 41, 16, '1470229722913-7c0e2dbbafd3', 'published', [['1 hari', 275000, 200], ['2 hari', 480000, 120]]],
            ['Band Kampus: Final Showcase', 'Musik', 'Gedung Serbaguna', 'Malang', -6, 19, '1524368535928-5b5e00ddc76b', 'published', [['Reguler', 50000, 90]]],
            ['Workshop Copywriting untuk UMKM', 'Workshop', 'Perpustakaan Kota', 'Semarang', 33, 9, '1501386761578-eac5c94b800a', 'draft', [['Peserta', 125000, 40]]],
        ];
        $desc = "Acara fiktif untuk demo Eventora. Datang 30 menit sebelum mulai dan siapkan kode tiket di ponsel.\n\nTiket tidak bisa dipindahtangankan setelah check-in. Penyelenggara dapat mengubah susunan acara tanpa pemberitahuan.";

        $models = collect($events)->map(function ($e, $i) use ($desc) {
            $event = Event::create([
                'title' => $e[0], 'category' => $e[1], 'venue' => $e[2], 'city' => $e[3],
                'starts_at' => today()->addDays($e[4])->setTime($e[5], 0), 'ends_at' => today()->addDays($e[4])->setTime(min(23, $e[5] + 4), 0),
                'cover' => $e[6], 'status' => $e[7], 'description' => $desc, 'created_at' => now()->subDays(40),
            ]);
            foreach ($e[8] as [$n, $p, $q]) {
                $event->ticketTypes()->create(['name' => $n, 'price' => $p, 'quota' => $q]);
            }

            return $event->load('ticketTypes');
        });

        $names = ['Raka Mahendra', 'Salsabila Nur', 'Teguh Prasetyo', 'Wulan Sari', 'Yusuf Hidayat', 'Zahra Amalia', 'Andi Firmansyah', 'Bunga Lestari',
            'Cahya Ramadhan', 'Dewi Kartika', 'Erlangga Putra', 'Farah Nabila', 'Galih Saputra', 'Hana Pertiwi', 'Irfan Maulana', 'Jihan Aulia'];
        $buyers = collect($names)->map(fn ($n) => User::create(['name' => $n, 'email' => strtolower(str_replace(' ', '.', $n)).'@contoh.test', 'password' => 'password', 'role' => 'user']));

        // Fill each published event to a different level.
        $fill = [0 => .62, 1 => .8, 2 => .45, 3 => .35, 4 => .9, 5 => .2, 6 => .85];
        foreach ($fill as $i => $ratio) {
            $event = $models[$i];
            foreach ($event->ticketTypes as $type) {
                $target = (int) floor($type->quota * $ratio);
                while ($type->sold < $target) {
                    $n = min(mt_rand(1, 4), $target - $type->sold);
                    $this->order($event, $buyers->random(), [$type->id => $n], 'paid', $i === 6 ? now()->subDays(mt_rand(8, 20)) : now()->subDays(mt_rand(0, 13))->subMinutes(mt_rand(0, 900)));
                    $type->refresh();
                }
            }
        }
        // Past event: most tickets were scanned at the gate.
        foreach ($models[6]->orders()->with('tickets')->get() as $o) {
            foreach ($o->tickets as $t) {
                if (mt_rand(1, 10) <= 8) {
                    $t->update(['checked_in_at' => $models[6]->starts_at->copy()->addMinutes(mt_rand(-40, 60))]);
                }
            }
        }
        // A few pending and cancelled orders.
        foreach ([0, 2, 3] as $i) {
            $this->order($models[$i], $buyers->random(), [$models[$i]->ticketTypes->first()->id => 2], 'pending', now()->subMinutes(mt_rand(10, 80)));
        }
        foreach ([2, 5] as $i) {
            $this->order($models[$i], $buyers->random(), [$models[$i]->ticketTypes->first()->id => 1], 'cancelled', now()->subDays(3));
        }

        // Demo buyer.
        $demo = User::firstWhere('email', 'user@demo.test');
        $this->order($models[0], $demo, [$models[0]->ticketTypes[1]->id => 2], 'paid', now()->subDays(2), 'User Demo');
        $this->order($models[1], $demo, [$models[1]->ticketTypes[0]->id => 1], 'paid', now()->subDays(1), 'User Demo');
        $this->order($models[3], $demo, [$models[3]->ticketTypes[0]->id => 1], 'pending', now()->subMinutes(25), 'User Demo');
    }

    private function order(Event $event, User $user, array $qty, string $status, $at, ?string $holder = null): void
    {
        $types = $event->ticketTypes->keyBy('id');
        $total = 0;
        foreach ($qty as $id => $n) {
            $total += $types[$id]->price * $n;
        }
        $order = $event->orders()->create([
            'user_id' => $user->id, 'total' => $total, 'status' => $status, 'created_at' => $at,
            'payment_method' => $status === 'paid' ? array_rand(Order::METHODS) : null,
            'paid_at' => $status === 'paid' ? $at->copy()->addMinutes(mt_rand(2, 40)) : null,
        ]);
        foreach ($qty as $id => $n) {
            if ($status !== 'cancelled') {
                $types[$id]->increment('sold', $n);
            }
            for ($k = 0; $k < $n; $k++) {
                $order->tickets()->create(['ticket_type_id' => $id, 'holder_name' => $holder ?? $user->name, 'price' => $types[$id]->price, 'created_at' => $at]);
            }
        }
    }
}
