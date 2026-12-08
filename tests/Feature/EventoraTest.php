<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventoraTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User { return User::firstWhere('email', 'admin@demo.test'); }
    private function buyer(): User { return User::firstWhere('email', 'user@demo.test'); }
    private function event(string $slug): Event { return Event::with('ticketTypes')->firstWhere('slug', $slug); }

    public function test_public_pages_and_draft_visibility(): void
    {
        $this->get('/')->assertOk()->assertSee('Segera hadir');
        $this->get('/acara')->assertOk()->assertSee('Gelora Indie Night')->assertDontSee('Workshop Copywriting')->assertDontSee('Final Showcase');
        $this->get('/acara?category=Workshop')->assertOk()->assertSee('Fotografi Ponsel')->assertDontSee('Gelora Indie');
        $this->get('/acara/workshop-copywriting-untuk-umkm')->assertNotFound();
    }

    public function test_roles_are_enforced(): void
    {
        $this->post('/acara/gelora-indie-night/pesan')->assertRedirect('/login');
        $this->actingAs($this->buyer())->get('/admin/check-in')->assertForbidden();
        $this->actingAs($this->admin())->post('/acara/gelora-indie-night/pesan', [])->assertForbidden();
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Pendapatan lunas');
    }

    public function test_order_reserves_quota_and_payment_issues_tickets(): void
    {
        $event = $this->event('gelora-indie-night');
        $type = $event->ticketTypes->first();
        $before = $type->sold;

        $this->actingAs($this->buyer())->post("/acara/{$event->slug}/pesan", ['qty' => [$type->id => 2], 'holder_name' => 'Demo'])->assertRedirect();
        $order = Order::latest('id')->first();
        $this->assertSame('pending', $order->status);
        $this->assertSame($type->price * 2, $order->total);
        $this->assertSame($before + 2, $type->fresh()->sold);

        $this->post("/pesanan/{$order->code}/bayar", ['payment_method' => 'qris'])->assertRedirect();
        $this->assertSame('paid', $order->fresh()->status);
        $this->get("/pesanan/{$order->code}")->assertSee($order->tickets->first()->code);
    }

    public function test_order_validation_limits(): void
    {
        $event = $this->event('workshop-fotografi-ponsel');
        $type = $event->ticketTypes->first();
        $this->actingAs($this->buyer());

        $this->post("/acara/{$event->slug}/pesan", ['qty' => [$type->id => 0], 'holder_name' => 'A'])->assertSessionHasErrors('qty');
        $this->post("/acara/{$event->slug}/pesan", ['qty' => [$type->id => 6], 'holder_name' => 'A'])->assertSessionHasErrors('qty.'.$type->id);
        // Only 3 seats left (25 quota, 90% sold = 22).
        $this->post("/acara/{$event->slug}/pesan", ['qty' => [$type->id => 4], 'holder_name' => 'A'])->assertSessionHasErrors('qty');
        // Ticket type from another event is rejected.
        $other = $this->event('gelora-indie-night')->ticketTypes->first();
        $this->post("/acara/{$event->slug}/pesan", ['qty' => [$other->id => 1], 'holder_name' => 'A'])->assertSessionHasErrors('qty');
        // Past events are not on sale.
        $past = $this->event('band-kampus-final-showcase');
        $this->post("/acara/{$past->slug}/pesan", ['qty' => [$past->ticketTypes->first()->id => 1], 'holder_name' => 'A'])->assertNotFound();
    }

    public function test_cancel_and_expiry_release_quota(): void
    {
        $order = $this->buyer()->orders()->where('status', 'pending')->first();
        $type = $order->tickets->first()->type;
        $sold = $type->sold;

        $this->actingAs($this->buyer())->post("/pesanan/{$order->code}/batal")->assertRedirect('/pesanan');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($sold - 1, $type->fresh()->sold);

        $event = $this->event('gelora-indie-night');
        $this->post("/acara/{$event->slug}/pesan", ['qty' => [$event->ticketTypes->first()->id => 1], 'holder_name' => 'A']);
        $late = Order::latest('id')->first();
        $late->forceFill(['created_at' => now()->subHours(3)])->save();
        $this->post("/pesanan/{$late->code}/bayar", ['payment_method' => 'qris'])->assertSessionHas('error');
        $this->assertSame('cancelled', $late->fresh()->status);
    }

    public function test_buyer_cannot_see_other_orders(): void
    {
        $other = Order::where('user_id', '!=', $this->buyer()->id)->first();
        $this->actingAs($this->buyer())->get("/pesanan/{$other->code}")->assertNotFound();
        $this->post("/pesanan/{$other->code}/bayar", ['payment_method' => 'qris'])->assertNotFound();
    }

    public function test_check_in_accepts_once_and_rejects_unpaid(): void
    {
        $paid = Ticket::whereNull('checked_in_at')->whereHas('order', fn ($q) => $q->where('status', 'paid'))->first();
        $unpaid = Ticket::whereHas('order', fn ($q) => $q->where('status', 'pending'))->first();
        $this->actingAs($this->admin());

        $this->post('/admin/check-in', ['code' => strtolower($paid->code)])->assertSessionHas('ok');
        $this->assertNotNull($paid->fresh()->checked_in_at);
        $this->post('/admin/check-in', ['code' => $paid->code])->assertSessionHas('error');
        $this->post('/admin/check-in', ['code' => $unpaid->code])->assertSessionHas('error');
        $this->post('/admin/check-in', ['code' => 'TK-NOPE'])->assertSessionHas('error');
    }

    public function test_admin_event_crud_with_ticket_types(): void
    {
        $this->actingAs($this->admin());
        $data = ['title' => 'Malam Jazz', 'category' => 'Musik', 'venue' => 'Gedung A', 'city' => 'Bogor', 'starts_at' => now()->addDays(20)->format('Y-m-d H:i'),
            'description' => 'Konser jazz.', 'status' => 'published', 'types' => [['name' => 'Reguler', 'price' => 100000, 'quota' => 50], ['name' => '', 'price' => '', 'quota' => '']]];

        $this->post('/admin/events', ['types' => []] + $data)->assertSessionHasErrors('types');
        $this->post('/admin/events', $data)->assertRedirect('/admin/events');
        $event = $this->event('malam-jazz');
        $this->assertCount(1, $event->ticketTypes);
        $this->get('/acara/malam-jazz')->assertOk()->assertSee('Reguler');

        // Quota cannot drop below what is already sold.
        $sold = $this->event('gelora-indie-night');
        $t = $sold->ticketTypes->first();
        $this->put("/admin/events/{$sold->slug}", ['title' => $sold->title, 'types' => [['id' => $t->id, 'name' => $t->name, 'price' => $t->price, 'quota' => 1]]] + $data)
            ->assertSessionHasErrors('types.0.quota');

        // Events with paid orders cannot be deleted.
        $this->delete("/admin/events/{$sold->slug}")->assertSessionHas('error');
        $this->delete('/admin/events/malam-jazz')->assertRedirect();
        $this->assertModelMissing($event);
    }
}
