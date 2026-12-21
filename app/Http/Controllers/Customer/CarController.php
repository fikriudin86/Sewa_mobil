<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Category;
use App\Services\CarAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;


class CarController extends Controller
{
    public function index(
        Request $request,
        CarAvailabilityService $availability
    )
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
            'transmission' => 'nullable|in:automatic,manual',
            'seats' => 'nullable|integer|min:1|max:255',
            'sort' => 'nullable|in:latest,price_low,price_high,name',

            'pickup_location' => [
                'nullable',
                Rule::in(['Lajur Dago, Bandung']),
            ],

            'start_date' => [
                'nullable',
                'required_with:end_date',
                'date_format:Y-m-d\TH:i',
                'after_or_equal:now',
            ],

            'end_date' => [
                'nullable',
                'required_with:start_date',
                'date_format:Y-m-d\TH:i',
                'after:start_date',
            ],
        ], [
            'start_date.after_or_equal' =>
                'Tanggal pengambilan tidak boleh berada di masa lalu.',

            'end_date.after' =>
                'Tanggal pengembalian harus setelah pengambilan.',
        ]);

        $query = Car::with('category')
            ->where('status', 'available');

        if (!empty($filters['start_date']) &&
            !empty($filters['end_date'])) {

            $start = Carbon::parse(
                $filters['start_date']
            );

            $end = Carbon::parse(
                $filters['end_date']
            );

            $availability->availableCars(
                $query,
                $start,
                $end
            );
        }

        if (!empty($filters['search'])) {

            $query->where(
                'name',
                'like',
                '%' . $filters['search'] . '%'
            );
        }

        if (!empty($filters['category_id'])) {

            $query->where(
                'category_id',
                $filters['category_id']
            );
        }

        if (!empty($filters['transmission'])) {

            $query->where(
                'transmission',
                $filters['transmission']
            );
        }

        if (!empty($filters['seats'])) {

            $query->where(
                'seats',
                '>=',
                $filters['seats']
            );
        }

        switch ($filters['sort'] ?? 'latest') {

            case 'price_low':
                $query->orderBy('price_per_day', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price_per_day', 'desc');
                break;

            case 'name':
                $query->orderBy('name', 'asc');
                break;

            default:
                $query->latest();
                break;
        }

        $cars = $query->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('customer.cars.index', compact(
            'cars',
            'categories'
        ));
    }

    public function show(Car $car)
    {
        $car->load('category');

        return view('customer.cars.show', compact(
            'car'
        ));
    }

    public function checkAvailability(
        Request $request,
        Car $car,
        CarAvailabilityService $availability
    )
    {
        $validated = $request->validate([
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
                'Lokasi pengambilan kendaraan tidak valid.',

            'start_date.required' =>
                'Tanggal pengambilan wajib diisi.',

            'end_date.required' =>
                'Tanggal pengembalian wajib diisi.',

            'start_date.after_or_equal' =>
                'Tanggal pengambilan tidak boleh berada di masa lalu.',

            'end_date.after' =>
                'Tanggal pengembalian harus setelah pengambilan.',
        ]);

        $start = Carbon::parse(
            $validated['start_date']
        );

        $end = Carbon::parse(
            $validated['end_date']
        );

        $isAvailable = $availability->isAvailable(
            $car,
            $start,
            $end
        );

        $duration = $availability->calculateDuration(
            $start,
            $end
        );

        $totalPrice = $availability->calculateTotal(
            $car,
            $duration
        );

        return response()->json([
            'available' => $isAvailable,

            'duration' => $duration,

            'price_per_day' => $car->price_per_day,

            'total_price' => $totalPrice,

            'message' => $isAvailable
                ? 'Kendaraan tersedia pada jadwal yang dipilih.'
                : 'Kendaraan tidak tersedia pada jadwal yang dipilih.',
        ]);
    }
}
