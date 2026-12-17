<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\PsUnit;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class StikInE2ETest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private PsUnit $unit;

    private PsUnit $inactiveUnit;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake();
        config([
            'services.fonnte.token' => 'test-token',
            'services.fonnte.admin_phone' => '081234567890',
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Admin StikIn',
            'email' => 'admin@stikin.com',
            'password' => bcrypt('password'),
        ]);

        $this->unit = PsUnit::create([
            'name' => 'PS5 - Unit 1',
            'type' => 'PS5',
            'price_per_hour' => 25000,
            'is_active' => true,
        ]);

        $this->inactiveUnit = PsUnit::create([
            'name' => 'PS4 Rusak',
            'type' => 'PS4',
            'price_per_hour' => 10000,
            'is_active' => false,
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'ps_unit_id' => $this->unit->id,
            'customer_name' => 'Budi Test',
            'customer_whatsapp' => '081234567890',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '13:00',
            'duration_hours' => 2,
        ], $overrides);
    }

    private function makeBooking(array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'ps_unit_id' => $this->unit->id,
            'customer_name' => 'Existing',
            'customer_whatsapp' => '081111111111',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '15:00',
            'duration_hours' => 1,
            'total_price' => 25000,
            'status' => BookingStatus::PENDING_PAYMENT,
        ], $overrides));
    }

    // ---------- Public pages ----------

    public function test_public_units_page_lists_only_active_units(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('PS5 - Unit 1')
            ->assertDontSee('PS4 Rusak');
    }

    public function test_public_schedule_form_and_summary_pages_render(): void
    {
        $booking = $this->makeBooking();

        $this->get(route('booking.schedule', $this->unit))->assertOk()->assertSee('PS5 - Unit 1');
        $this->get(route('booking.form', $this->unit).'?date='.now()->addDay()->format('Y-m-d').'&time=13:00')
            ->assertOk()->assertSee('Lengkapi Data');
        $this->get(route('booking.summary', $booking))->assertForbidden();
        $this->get(URL::signedRoute('booking.summary', ['booking' => $booking]))
            ->assertOk()
            ->assertSee('Booking Berhasil')
            ->assertSee('Existing')
            ->assertSee('Rp25.000')
            ->assertDontSee('081111111111');
    }

    public function test_availability_api_returns_booked_hours_without_customer_data(): void
    {
        $date = now()->addDay()->format('Y-m-d');
        $this->makeBooking(['date' => $date, 'start_time' => '13:00', 'duration_hours' => 2]);

        $res = $this->getJson(route('api.availability', $this->unit).'?date='.$date);

        $res->assertOk()
            ->assertJson(['booked_hours' => ['13:00', '14:00']])
            ->assertJsonMissing(['customer_name' => 'Existing'])
            ->assertDontSee('081111111111');
    }

    public function test_availability_api_requires_date(): void
    {
        $this->getJson(route('api.availability', $this->unit))->assertStatus(400);
    }

    public function test_availability_api_always_returns_list_for_overlapping_rows(): void
    {
        $date = now()->addDay()->format('Y-m-d');
        $this->makeBooking(['date' => $date, 'start_time' => '12:00', 'duration_hours' => 3]);
        $this->makeBooking(['date' => $date, 'start_time' => '14:00', 'duration_hours' => 2]);

        $res = $this->getJson(route('api.availability', $this->unit).'?date='.$date);

        $res->assertOk();
        $this->assertSame(['12:00', '13:00', '14:00', '15:00'], $res->json('booked_hours'));
    }

    // ---------- Public booking flow ----------

    public function test_booking_is_created_with_server_computed_price_and_pending_status(): void
    {
        $res = $this->post(route('booking.store', $this->unit), $this->payload([
            'total_price' => 1, // tampered: must be ignored
        ]));

        $res->assertRedirect();
        $booking = Booking::firstOrFail();

        $this->assertSame(50000, $booking->total_price); // 2 * 25000, ignoring client value
        $this->assertSame(BookingStatus::PENDING_PAYMENT, $booking->status);
        $this->assertSame($this->unit->id, $booking->ps_unit_id);
        $res->assertRedirect(URL::signedRoute('booking.summary', ['booking' => $booking]));
    }

    public function test_booking_sends_whatsapp_to_customer_and_admin(): void
    {
        $this->post(route('booking.store', $this->unit), $this->payload())->assertRedirect();

        Http::assertSentCount(2);
        Http::assertSent(fn ($request) => $request['target'] === '081234567890');
        Http::assertSent(fn ($request) => $request['target'] === '081234567890' && str_contains($request['message'], 'BOOKING BARU'));
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'test-token'));
        Http::assertSent(fn ($request) => str_contains($request['message'], '/summary/') && str_contains($request['message'], 'signature='));
    }

    public function test_whatsapp_failure_does_not_cancel_booking(): void
    {
        Http::fake(['*' => Http::response('down', 500)]);

        $this->post(route('booking.store', $this->unit), $this->payload())->assertRedirect();

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_booking_validation_rejects_invalid_inputs(): void
    {
        $cases = [
            'invalid wa short' => ['customer_whatsapp' => '0812'],
            'invalid wa intl' => ['customer_whatsapp' => '+6281234567890'],
            'past date' => ['date' => now()->subDay()->format('Y-m-d')],
            'duration zero' => ['duration_hours' => 0],
            'duration 13' => ['duration_hours' => 13],
            'missing name' => ['customer_name' => ''],
            'bad time' => ['start_time' => '25:99'],
        ];

        foreach ($cases as $label => $override) {
            $res = $this->post(route('booking.store', $this->unit), $this->payload($override));
            $res->assertSessionHasErrors(null, $label);
        }

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_duplicate_exact_slot_is_rejected_gracefully(): void
    {
        $this->post(route('booking.store', $this->unit), $this->payload())->assertRedirect();

        $res = $this->post(route('booking.store', $this->unit), $this->payload(['customer_name' => 'Second']));

        // Should be a redirect back with friendly conflict error, not a 500.
        $res->assertRedirect();
        $res->assertSessionHasErrors('conflict');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_overlapping_slot_is_rejected(): void
    {
        // First booking 15:00 for 2 hours => occupies 15:00 and 16:00.
        $this->post(route('booking.store', $this->unit), $this->payload([
            'start_time' => '15:00',
            'duration_hours' => 2,
            'customer_name' => 'First',
        ]))->assertRedirect();

        // Second booking at 16:00 for 1 hour overlaps 16:00-17:00.
        $res = $this->post(route('booking.store', $this->unit), $this->payload([
            'start_time' => '16:00',
            'duration_hours' => 1,
            'customer_name' => 'Second',
        ]));

        $res->assertRedirect();
        $res->assertSessionHasErrors('conflict');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_inactive_unit_is_not_bookable_publicly(): void
    {
        $this->get(route('booking.schedule', $this->inactiveUnit))->assertNotFound();
        $this->get(route('booking.form', $this->inactiveUnit).'?date='.now()->addDay()->format('Y-m-d').'&time=13:00')
            ->assertNotFound();

        $this->post(route('booking.store', $this->inactiveUnit), $this->payload(['ps_unit_id' => $this->inactiveUnit->id]))
            ->assertStatus(404);
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_outside_operating_hours_is_rejected(): void
    {
        // Operating hours 10:00-22:00; 22:00 + 2h runs past closing.
        $this->post(route('booking.store', $this->unit), $this->payload([
            'start_time' => '22:00',
            'duration_hours' => 2,
        ]))->assertSessionHasErrors();

        // Start before opening.
        $this->post(route('booking.store', $this->unit), $this->payload([
            'start_time' => '09:00',
            'duration_hours' => 1,
        ]))->assertSessionHasErrors();

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_cancelled_slot_can_be_rebooked(): void
    {
        $first = $this->makeBooking(['date' => now()->addDay()->format('Y-m-d'), 'start_time' => '13:00', 'duration_hours' => 2]);
        $first->update(['status' => BookingStatus::CANCELLED]);

        $this->post(route('booking.store', $this->unit), $this->payload())->assertRedirect();
        $this->assertDatabaseCount('bookings', 2);
    }

    // ---------- Admin auth ----------

    public function test_admin_routes_require_authentication(): void
    {
        $booking = $this->makeBooking();

        $this->get(route('admin.dashboard'))->assertRedirect('/login');
        $this->get(route('admin.bookings.index'))->assertRedirect('/login');
        $this->get(route('admin.units.index'))->assertRedirect('/login');
        $this->post(route('admin.bookings.confirm', $booking))->assertRedirect('/login');
        $this->post(route('admin.units.store'), [])->assertRedirect('/login');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->get(route('login'))->assertOk();

        $this->post(route('login.post'), ['email' => 'admin@stikin.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->post(route('login.post'), ['email' => 'admin@stikin.com', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    // ---------- Admin dashboard & bookings ----------

    public function test_admin_dashboard_and_bookings_index_render(): void
    {
        $this->makeBooking(['customer_name' => 'Pending Guy']);
        $this->makeBooking([
            'customer_name' => 'Confirmed Guy',
            'start_time' => '18:00',
            'status' => BookingStatus::CONFIRMED,
        ]);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()->assertSee('Summary');

        $this->actingAs($this->admin)->get(route('admin.bookings.index'))
            ->assertOk()->assertSee('Pending Guy')->assertSee('Confirmed Guy');

        $this->actingAs($this->admin)->get(route('admin.bookings.index', ['status' => 'PENDING_PAYMENT']))
            ->assertOk()->assertSee('Pending Guy')->assertDontSee('Confirmed Guy');
    }

    public function test_admin_confirm_booking_flow(): void
    {
        $booking = $this->makeBooking();

        $this->actingAs($this->admin)->post(route('admin.bookings.confirm', $booking))
            ->assertSessionHas('success');
        $this->assertSame(BookingStatus::CONFIRMED, $booking->fresh()->status);

        // Cannot confirm again.
        $this->actingAs($this->admin)->post(route('admin.bookings.confirm', $booking))
            ->assertSessionHas('error');
        $this->assertSame(BookingStatus::CONFIRMED, $booking->fresh()->status);
    }

    public function test_admin_complete_booking_flow(): void
    {
        $pending = $this->makeBooking();
        $this->actingAs($this->admin)->post(route('admin.bookings.complete', $pending))
            ->assertSessionHas('error');
        $this->assertSame(BookingStatus::PENDING_PAYMENT, $pending->fresh()->status);

        $confirmed = $this->makeBooking(['start_time' => '18:00', 'status' => BookingStatus::CONFIRMED]);
        $this->actingAs($this->admin)->post(route('admin.bookings.complete', $confirmed))
            ->assertSessionHas('success');
        $this->assertSame(BookingStatus::COMPLETED, $confirmed->fresh()->status);

        // Completed cannot be cancelled.
        $this->actingAs($this->admin)->post(route('admin.bookings.cancel', $confirmed))
            ->assertSessionHas('error');
        $this->assertSame(BookingStatus::COMPLETED, $confirmed->fresh()->status);
    }

    public function test_admin_cancel_booking_flow(): void
    {
        $pending = $this->makeBooking();
        $this->actingAs($this->admin)->post(route('admin.bookings.cancel', $pending))
            ->assertSessionHas('success');
        $this->assertSame(BookingStatus::CANCELLED, $pending->fresh()->status);

        $confirmed = $this->makeBooking(['start_time' => '18:00', 'status' => BookingStatus::CONFIRMED]);
        $this->actingAs($this->admin)->post(route('admin.bookings.cancel', $confirmed))
            ->assertSessionHas('success');
        $this->assertSame(BookingStatus::CANCELLED, $confirmed->fresh()->status);

        // Cancelled cannot be cancelled again.
        $this->actingAs($this->admin)->post(route('admin.bookings.cancel', $confirmed))
            ->assertSessionHas('error');
    }

    // ---------- Admin units ----------

    public function test_admin_can_create_and_update_unit(): void
    {
        $this->actingAs($this->admin)->get(route('admin.units.index'))
            ->assertOk()->assertSee('PS5 - Unit 1')->assertSee('PS4 Rusak');

        $this->actingAs($this->admin)->post(route('admin.units.store'), [
            'name' => 'PS3 Baru',
            'type' => 'PS3',
            'price_per_hour' => 8000,
            'is_active' => '1',
        ])->assertRedirect(route('admin.units.index'));

        $new = PsUnit::where('name', 'PS3 Baru')->firstOrFail();
        $this->assertTrue($new->is_active);

        // price 0 rejected
        $this->actingAs($this->admin)->post(route('admin.units.store'), [
            'name' => 'Invalid',
            'type' => 'PS4',
            'price_per_hour' => 0,
        ])->assertSessionHasErrors('price_per_hour');

        // update: deactivate
        $this->actingAs($this->admin)->get(route('admin.units.edit', $new))->assertOk();
        $this->actingAs($this->admin)->put(route('admin.units.update', $new), [
            'name' => 'PS3 Baru Updated',
            'type' => 'PS3',
            'price_per_hour' => 9000,
        ])->assertRedirect(route('admin.units.index'));

        $new->refresh();
        $this->assertSame('PS3 Baru Updated', $new->name);
        $this->assertSame(9000, $new->price_per_hour);
        $this->assertFalse($new->is_active);
    }

    // ---------- DB constraint ----------

    public function test_database_unique_constraint_blocks_duplicate_active_slot(): void
    {
        $this->expectException(UniqueConstraintViolationException::class);

        $this->makeBooking(['date' => now()->addDays(2)->format('Y-m-d'), 'start_time' => '10:00']);
        $this->makeBooking(['date' => now()->addDays(2)->format('Y-m-d'), 'start_time' => '10:00', 'customer_name' => 'Dup']);
    }
}
