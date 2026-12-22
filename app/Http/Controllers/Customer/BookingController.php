<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Services\CarAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['car.category', 'latestPayment', 'carReturn'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(6);

        $totalBookings = Booking::where(
            'user_id',
            $request->user()->id
        )->count();

        $approvedBookings = Booking::where(
            'user_id',
            $request->user()->id
        )->where('status', 'approved')->count();

        return view('customer.bookings.index', compact(
            'bookings',
            'totalBookings',
            'approvedBookings'
        ));
    }
    public function show(Request $request, Booking $booking)
    {
        abort_unless(
            (int) $booking->user_id ===
            (int) $request->user()->id,
            403,
            'Anda tidak memiliki akses ke pesanan ini.'
        );

       $booking->load([
            'car.category',
            'latestPayment',
            'carReturn',
        ]);

        return view('customer.bookings.show', compact(
            'booking'
        ));
    }
    private function validateSchedule(Request $request): array
    {
        return $request->validate([

            'pickup_location' => [
                'required',
                Rule::in(['Lajur Dago, Bandung']),
            ],

            'start_date' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'after_or_equal:now',
            ],

            'end_date' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'after:start_date',
            ],

        ], [

            'pickup_location.required' =>
                'Lokasi pengambilan wajib dipilih.',

            'pickup_location.in' =>
                'Lokasi pengambilan tidak valid.',

            'start_date.required' =>
                'Tanggal pengambilan wajib diisi.',

            'start_date.after_or_equal' =>
                'Tanggal pengambilan tidak boleh berada di masa lalu.',

            'end_date.required' =>
                'Tanggal pengembalian wajib diisi.',

            'end_date.after' =>
                'Tanggal pengembalian harus setelah pengambilan.',

        ]);
    }

    public function confirm(
        Request $request,
        Car $car,
        CarAvailabilityService $availability
    )
    {
        $validated = $this->validateSchedule($request);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);

        if (!$availability->isAvailable($car, $start, $end)) {

            return redirect()
                ->route('cars.show', $car)
                ->withErrors([
                    'availability' =>
                        'Kendaraan tidak tersedia pada jadwal tersebut.'
                ]);
        }

        $car->load('category');

        $duration = $availability->calculateDuration(
            $start,
            $end
        );

        $totalPrice = $availability->calculateTotal(
            $car,
            $duration
        );

        $pickupLocation = $validated['pickup_location'];

        return view('customer.bookings.confirm', compact(
            'car',
            'start',
            'end',
            'duration',
            'totalPrice',
            'pickupLocation'
        ));
    }

    public function store(
        Request $request,
        Car $car,
        CarAvailabilityService $availability
    )
    {
        $validated = $this->validateSchedule($request);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);

        $booking = DB::transaction(function () use (
            $request,
            $car,
            $availability,
            $validated,
            $start,
            $end
        ) {

            $lockedCar = Car::query()
                ->whereKey($car->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($start->isPast()) {

                throw ValidationException::withMessages([
                    'start_date' =>
                        'Tanggal pengambilan sudah terlewati.'
                ]);
            }

            if (!$availability->isAvailable(
                $lockedCar,
                $start,
                $end
            )) {

                throw ValidationException::withMessages([
                    'availability' =>
                        'Maaf, kendaraan sudah tidak tersedia pada jadwal tersebut.'
                ]);
            }

            $duration = $availability->calculateDuration(
                $start,
                $end
            );

            $totalPrice = $availability->calculateTotal(
                $lockedCar,
                $duration
            );

            do {

                $bookingCode = 'BK-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(8));

            } while (
                Booking::where(
                    'booking_code',
                    $bookingCode
                )->exists()
            );

            $booking = new Booking();

            $booking->user_id = $request->user()->id;
            $booking->car_id = $lockedCar->id;
            $booking->booking_code = $bookingCode;
            $booking->start_date = $start;
            $booking->end_date = $end;

            $booking->pickup_location =
                $validated['pickup_location'];

            $booking->duration = $duration;

            $booking->price_per_day =
                $lockedCar->price_per_day;

            $booking->total_price = $totalPrice;
            $booking->status = 'pending';

            $booking->save();

            return $booking;

        }, 3);

        return redirect()->route(
            'bookings.success',
            $booking
        );
    }

    public function success(Request $request, Booking $booking)
    {
        abort_unless(
            (int) $booking->user_id ===
            (int) $request->user()->id,
            403
        );

        $booking->load('car');

        return view(
            'customer.bookings.success',
            compact('booking')
        );
    }
}
