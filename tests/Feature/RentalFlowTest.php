<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\DatabaseTestCase;

class RentalFlowTest extends DatabaseTestCase
{
    private User $admin;
    private User $customer;
    private User $other;
    private Car $car;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('payment_proofs');
        Storage::fake('public');
        config(['payment.bank.enabled' => false, 'payment.test_uploads' => true,
            'rental.late_fee_per_hour' => 50000]);

        $this->admin = $this->account('admin');
        $this->customer = $this->account('customer');
        $this->other = $this->account('customer');
        $category = Category::create(['name' => 'MPV']);
        $this->car = Car::create(['category_id' => $category->id, 'name' => 'Mobil Uji',
            'plate_number' => 'TEST 01', 'transmission' => 'automatic', 'seats' => 7,
            'price_per_day' => '450000.00', 'status' => 'available']);
    }

    private function account(string $role): User
    {
        $user = new User();
        $user->forceFill(['name' => 'Akun Uji', 'email' => Str::uuid().'@example.test',
            'phone' => '080000000000', 'password' => Hash::make('Testing-Only-12345'),
            'role' => $role])->save();
        return $user;
    }

    private function booking(array $overrides = []): Booking
    {
        $start = now()->addDay()->startOfMinute();
        return Booking::create(array_merge([
            'user_id' => $this->customer->id, 'car_id' => $this->car->id,
            'booking_code' => 'BK-TEST-'.Str::random(8),
            'start_date' => $start, 'end_date' => $start->copy()->addDay(),
            'pickup_location' => 'Lajur Dago, Bandung', 'duration' => 1,
            'price_per_day' => '450000.00', 'total_price' => '450000.00', 'status' => 'pending',
        ], $overrides));
    }

    private function png(): UploadedFile
    {
        // Gambar sintetis 1x1, tanpa bukti pembayaran sungguhan.
        return UploadedFile::fake()->createWithContent('proof.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jrXcAAAAASUVORK5CYII='));
    }

    private function enableLocalSimulation(): void
    {
        // Hanya setelah database in-memory dan disk fake disiapkan.
        // Jangan mengubah APP_ENV file .env untuk menjalankan tes.
        $this->app->instance('env', 'local');

        // Laravel tidak lagi melewati CSRF otomatis setelah env test menjadi local.
        // Lewati hanya middleware CSRF di instance Feature Test ini agar
        // pengujian logika pembayaran tidak tergantung pada sesi browser.
        // Route, autentikasi, otorisasi, dan validasi file tetap asli.
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_local_upload_without_csrf_token_is_rejected(): void
    {
        // Tes terpisah: aplikasi lokal tetap menolak POST tanpa token.
        // Jangan memanggil enableLocalSimulation() pada tes ini.
        $this->app->instance('env', 'local');
        $booking = $this->booking(['status' => 'approved',
            'approved_at' => now(), 'payment_deadline' => now()->addHours(2)]);

        $this->actingAs($this->customer)
            ->post(route('bookings.payment.store', $booking),
                ['payment_proof' => $this->png()])
            ->assertStatus(419);

        $this->assertDatabaseCount('payments', 0);
        $this->assertSame([], Storage::disk('payment_proofs')->allFiles());
    }

    public function test_admin_pages_are_rendered_and_customer_is_denied(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->actingAs($this->customer);
        foreach (['admin.dashboard','admin.customers.index','admin.reports.index',
            'admin.reports.print','admin.reports.export','admin.handovers.index',
            'admin.returns.index','admin.payments.index'] as $route) {
            $this->get(route($route))->assertForbidden();
        }

        $this->actingAs($this->admin);
        foreach (['admin.dashboard','admin.customers.index','admin.reports.index',
            'admin.handovers.index','admin.returns.index','admin.payments.index',
            'admin.bookings.index','admin.cars.index','admin.categories.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('admin.reports.print'))->assertOk();
    }

    public function test_registration_cannot_escalate_role_and_login_works(): void
    {
        $this->post(route('register.store'), ['name' => 'Pelanggan Baru', 'email' => 'baru@example.test',
            'phone' => '080000000001', 'password' => 'Testing-Only-12345',
            'password_confirmation' => 'Testing-Only-12345', 'role' => 'admin'])
            ->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', ['email' => 'baru@example.test', 'role' => 'customer']);
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->post(route('login.store'), ['email' => $this->admin->email,
            'password' => 'Testing-Only-12345'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_booking_availability_overlap_and_ownership(): void
    {
        $start = now()->addDay()->startOfMinute();
        $fields = ['pickup_location' => 'Lajur Dago, Bandung',
            'start_date' => $start->format('Y-m-d\TH:i'),
            'end_date' => $start->copy()->addDay()->format('Y-m-d\TH:i')];
        $this->actingAs($this->customer);
        $this->postJson(route('cars.availability', $this->car), $fields)
            ->assertOk()->assertJsonPath('available', true);
        $this->get(route('bookings.confirm', [$this->car] + $fields))->assertOk();
        $this->post(route('bookings.store', $this->car), $fields + ['total_price' => 1])
            ->assertRedirect();
        $booking = Booking::firstOrFail();
        $this->assertSame('450000.00', $booking->total_price);
        $this->get(route('bookings.success', $booking))->assertOk();
        $this->get(route('bookings.show', $booking))->assertOk();
        $this->get(route('bookings.index'))->assertOk();

        $this->actingAs($this->other);
        $this->get(route('bookings.show', $booking))->assertForbidden();
        $this->get(route('bookings.success', $booking))->assertForbidden();
        $this->get(route('bookings.payment', $booking))->assertForbidden();
        $this->post(route('bookings.payment.store', $booking), ['payment_proof' => $this->png()])
            ->assertForbidden();
        $this->postJson(route('cars.availability', $this->car), $fields)
            ->assertOk()->assertJsonPath('available', false);
        $this->postJson(route('bookings.store', $this->car), $fields)
            ->assertUnprocessable()->assertJsonValidationErrors('availability');
        $this->assertDatabaseCount('bookings', 1);
        $this->get(route('cars.index', ['search' => 'TidakAdaMobilUji']))->assertOk()
            ->assertViewHas('cars', fn ($cars) => $cars->total() === 0);
    }

    public function test_validated_simulation_lifecycle_late_return_and_fine(): void
    {
        $booking = $this->booking(['start_date' => now()->addHours(2)->startOfMinute(),
            'end_date' => now()->addHours(26)->startOfMinute()]);
        // Guards refuse local-only upload while APP_ENV remains testing.
        $this->actingAs($this->admin)->patch(route('admin.bookings.approve', $booking))
            ->assertRedirect(route('admin.bookings.show', $booking));
        $this->actingAs($this->customer)->post(route('bookings.payment.store', $booking),
            ['payment_proof' => $this->png()])->assertForbidden();

        $this->enableLocalSimulation();
        $this->get(route('bookings.payment', $booking))->assertOk();
        $this->postJson(route('bookings.payment.store', $booking),
            ['payment_proof' => UploadedFile::fake()->create('invalid.pdf', 1, 'application/pdf')])
            ->assertUnprocessable()->assertJsonValidationErrors('payment_proof');
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame([], Storage::disk('payment_proofs')->allFiles());

        $this->post(route('bookings.payment.store', $booking), ['payment_proof' => $this->png()])
            ->assertRedirect(route('bookings.show', $booking));
        $this->assertSame('waiting_payment', $booking->fresh()->status);
        $payment = $booking->payments()->firstOrFail();
        $this->assertTrue($payment->is_simulation);
        Storage::disk('payment_proofs')->assertExists($payment->payment_proof);

        $this->postJson(route('bookings.payment.store', $booking), ['payment_proof' => $this->png()])
            ->assertUnprocessable();
        $this->assertDatabaseCount('payments', 1);
        $this->get(route('admin.payments.proof', $payment))->assertForbidden();
        $this->actingAs($this->admin)->get(route('admin.payments.proof', $payment))->assertOk();
        $this->get(route('admin.payments.show', $payment))->assertOk();
        $this->patch(route('admin.payments.verify', $payment))->assertRedirect();
        $this->assertSame('paid', $booking->fresh()->status);
        $this->assertSame('verified', $payment->fresh()->status);

        $handover = ['handover_notes' => 'Kondisi baik, pemeriksaan selesai.', 'confirm_handover' => '1'];
        $this->patchJson(route('admin.handovers.store', $booking), $handover)->assertUnprocessable();
        $this->travelTo($booking->start_date->copy()->addMinute());
        $this->patch(route('admin.handovers.store', $booking), $handover)->assertRedirect();
        $this->assertSame('ongoing', $booking->fresh()->status);
        $this->assertSame('rented', $this->car->fresh()->status);

        $this->travelTo($booking->end_date->copy()->addMinutes(61));
        $this->get(route('admin.returns.show', $booking))->assertOk();
        $this->patchJson(route('admin.returns.store', $booking),
            ['condition' => 'damaged', 'confirm_return' => '1'])->assertUnprocessable();
        $this->patch(route('admin.returns.store', $booking), ['condition' => 'good',
            'notes' => 'Mobil kembali dalam kondisi baik.', 'confirm_return' => '1', 'late_fee' => 0])
            ->assertRedirect(route('admin.returns.show', $booking));
        $this->assertSame('completed', $booking->fresh()->status);
        $this->assertSame('available', $this->car->fresh()->status);
        $return = $booking->carReturn()->firstOrFail();
        $this->assertSame('100000.00', $return->late_fee);
        $this->assertSame(2, $return->late_hours);
        $this->assertSame('pending', $return->late_fee_status);
        $this->patchJson(route('admin.returns.store', $booking),
            ['condition' => 'good', 'confirm_return' => '1'])->assertUnprocessable();
        $this->assertDatabaseCount('car_returns', 1);

        $this->patch(route('admin.returns.settle', $booking), ['confirm_settlement' => '1'])
            ->assertRedirect();
        $this->assertSame('settled', $return->fresh()->late_fee_status);
        $this->patchJson(route('admin.returns.settle', $booking), ['confirm_settlement' => '1'])
            ->assertUnprocessable();
        $this->actingAs($this->customer)->get(route('bookings.show', $booking))->assertOk();
        $this->travelBack();
    }

    public function test_payment_rejection_and_retry_then_damaged_on_time_return(): void
    {
        $this->enableLocalSimulation();
        $booking = $this->booking(['status' => 'approved', 'approved_at' => now(),
            'payment_deadline' => now()->addHours(3)]);
        $this->actingAs($this->customer)->post(route('bookings.payment.store', $booking),
            ['payment_proof' => $this->png()])->assertRedirect();
        $first = $booking->payments()->firstOrFail();
        $this->actingAs($this->admin)->patch(route('admin.payments.reject', $first),
            ['rejection_reason' => 'Gambar pengujian kurang jelas.'])->assertRedirect();
        $this->assertSame('rejected', $first->fresh()->status);
        $this->assertSame('approved', $booking->fresh()->status);
        $this->actingAs($this->customer)->post(route('bookings.payment.store', $booking),
            ['payment_proof' => $this->png()])->assertRedirect();
        $second = $booking->payments()->latest('id')->firstOrFail();
        $this->actingAs($this->admin)->patch(route('admin.payments.verify', $second))->assertRedirect();
        $this->assertSame('paid', $booking->fresh()->status);
        $this->travelTo($booking->start_date->copy()->addMinute());
        $this->patch(route('admin.handovers.store', $booking),
            ['handover_notes' => 'Kondisi baik sebelumnya.', 'confirm_handover' => '1'])->assertRedirect();
        $this->travelTo($booking->end_date->copy());
        $this->patch(route('admin.returns.store', $booking),
            ['condition' => 'damaged', 'notes' => 'Kerusakan contoh pada bodi.', 'confirm_return' => '1'])->assertRedirect();
        $this->assertSame('maintenance', $this->car->fresh()->status);
        $this->assertSame('completed', $booking->fresh()->status);
        $this->assertSame('0.00', $booking->carReturn()->firstOrFail()->late_fee);
        $this->assertSame('not_required', $booking->carReturn()->firstOrFail()->late_fee_status);
        $this->artisan('rental:audit')->assertExitCode(0);
        $this->travelBack();
    }

    public function test_expiry_dry_run_and_actual_expiry_preserve_paid_orders(): void
    {
        $expired = $this->booking(['start_date' => now()->subHour(), 'end_date' => now()->addHour()]);
        $paid = $this->booking(['status' => 'paid', 'start_date' => now()->subHour(),
            'end_date' => now()->addHour()]);
        $this->artisan('bookings:expire', ['--dry-run' => true])->assertExitCode(0);
        $this->assertSame('pending', $expired->fresh()->status);
        $this->artisan('bookings:expire')->assertExitCode(0);
        $this->assertSame('cancelled', $expired->fresh()->status);
        $this->assertSame('paid', $paid->fresh()->status);
    }

    public function test_reports_filter_and_export_do_not_include_outside_period(): void
    {
        $inside = $this->booking();
        $outside = $this->booking();
        $inside->forceFill(['created_at' => '2026-12-10 23:59:59'])->save();
        $outside->forceFill(['created_at' => '2026-12-11 00:00:00'])->save();
        $filters = ['type' => 'bookings', 'from' => '2026-12-10', 'to' => '2026-12-10'];
        $this->actingAs($this->admin);
        $this->get(route('admin.reports.index', $filters))->assertOk()
            ->assertSee($inside->booking_code)->assertDontSee($outside->booking_code);
        $this->get(route('admin.reports.print', $filters))->assertOk();
        $csv = $this->get(route('admin.reports.export', $filters))->assertOk();
        $content = $csv->streamedContent();
        $this->assertStringContainsString($inside->booking_code, $content);
        $this->assertStringNotContainsString($outside->booking_code, $content);
        $this->assertStringNotContainsString($this->customer->email, $content);
        foreach (['payments','returns','fines'] as $type) {
            $this->get(route('admin.reports.index', array_replace($filters, ['type' => $type])))
                ->assertOk();
        }
        $this->getJson(route('admin.reports.index', ['type'=>'bookings',
            'from'=>'2026-12-11', 'to'=>'2026-12-10']))->assertUnprocessable();
    }

    public function test_category_and_car_crud_preserve_existing_bookings(): void
    {
        $this->actingAs($this->admin);
        $this->post(route('admin.categories.store'), ['name'=>'Kategori Uji'])->assertRedirect();
        $category = Category::where('name','Kategori Uji')->firstOrFail();
        $this->put(route('admin.categories.update', $category), ['name'=>'Kategori Edit'])->assertRedirect();
        $data = ['category_id'=>$category->id,'name'=>'Mobil CRUD','plate_number'=>'TEST 02',
            'transmission'=>'manual','seats'=>4,'price_per_day'=>'300000','status'=>'available'];
        $this->post(route('admin.cars.store'), $data + ['image'=>$this->png()])->assertRedirect();
        $car = Car::where('plate_number','TEST 02')->firstOrFail();
        Storage::disk('public')->assertExists($car->image);
        $this->put(route('admin.cars.update', $car), array_replace($data,['name'=>'Mobil Edit']))
            ->assertRedirect();
        $this->assertSame('Mobil Edit',$car->fresh()->name);
        $this->delete(route('admin.categories.destroy',$category))->assertRedirect();
        $this->assertDatabaseHas('categories',['id'=>$category->id]);
        $this->delete(route('admin.cars.destroy',$car))->assertRedirect();
        $this->assertModelMissing($car);
        $this->delete(route('admin.categories.destroy',$category))->assertRedirect();
        $this->assertModelMissing($category);
        $this->booking();
        $this->delete(route('admin.cars.destroy',$this->car))->assertRedirect();
        $this->assertModelExists($this->car);
    }
}
