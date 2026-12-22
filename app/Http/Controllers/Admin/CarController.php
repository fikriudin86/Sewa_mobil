<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CarController extends Controller
{
    // Menampilkan daftar mobil
    public function index(Request $request)
    {
        $query = Car::with('category');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where(
                'category_id',
                $request->category_id
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cars = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.cars.index', compact(
            'cars',
            'categories'
        ));
    }
    
    // Menampilkan formulir tambah mobil
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.cars.create', compact(
            'categories'
        ));
    }

    // Menyimpan mobil baru
    public function store(Request $request)
    {
        $validated = $this->validateCar($request);

        if ($validated['status'] === 'rented') {
            throw ValidationException::withMessages([
                'status' => 'Status disewa hanya diatur melalui serah terima.',
            ]);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('cars', 'public');
        }

        try {
            Car::create($validated);
        } catch (\Throwable $e) {
            if (!empty($validated['image'])) {
                Storage::disk('public')
                    ->delete($validated['image']);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Data mobil berhasil ditambahkan.');
    }

    // Menampilkan formulir edit mobil
    public function edit(Car $car)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.cars.edit', compact(
            'car',
            'categories'
        ));
    }

    // Memperbarui data mobil
    public function update(Request $request, Car $car)
    {
        $validated = $this->validateCar($request, $car);

        $oldImage = $car->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('cars', 'public');

            $validated['image'] = $newImage;
        } else {
            unset($validated['image']);
        }

        try {
            DB::transaction(function () use ($car, $validated, &$oldImage) {
                $locked = Car::query()->whereKey($car->id)
                    ->lockForUpdate()->firstOrFail();

                $ongoing = $locked->bookings()->where('status', 'ongoing')->exists();

                if ($ongoing && $validated['status'] !== 'rented') {
                    throw ValidationException::withMessages([
                        'status' => 'Kendaraan sedang disewa. Gunakan alur pengembalian.',
                    ]);
                }

                if (!$ongoing && $validated['status'] === 'rented'
                    && $locked->status !== 'rented') {
                    throw ValidationException::withMessages([
                        'status' => 'Status disewa hanya diatur melalui serah terima.',
                    ]);
                }

                $oldImage = $locked->image;
                $locked->update($validated);
            }, 3);
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($newImage && $oldImage &&
            str_starts_with($oldImage, 'cars/')) {

            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Data mobil berhasil diperbarui.');
    }

    // Menghapus data mobil
    public function destroy(Car $car)
    {
        if ($car->status === 'rented' ||
            DB::table('bookings')
                ->where('car_id', $car->id)
                ->exists()) {

            return back()->with(
                'error',
                'Mobil yang memiliki riwayat pesanan atau sedang disewa tidak dapat dihapus.'
            );
        }

        $image = $car->image;

        $car->delete();

        if ($image && str_starts_with($image, 'cars/')) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Data mobil berhasil dihapus.');
    }

    // Validasi formulir
    private function validateCar(
        Request $request,
        ?Car $car = null
    ): array
    {
        $request->merge([
            'plate_number' => strtoupper(
                trim((string) $request->plate_number)
            ),
        ]);

        $uniquePlate = Rule::unique(
            'cars',
            'plate_number'
        );

        if ($car) {
            $uniquePlate->ignore($car->id);
        }

        return $request->validate([
            'category_id' => [
                'required',
                'exists:categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'plate_number' => [
                'required',
                'string',
                'max:255',
                $uniquePlate,
            ],
            'transmission' => [
                'required',
                'in:automatic,manual',
            ],
            'seats' => [
                'required',
                'integer',
                'min:1',
                'max:255',
            ],
            'price_per_day' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
                'decimal:0,2',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'status' => [
                'required',
                'in:available,rented,maintenance',
            ],
        ]);
    }
}
