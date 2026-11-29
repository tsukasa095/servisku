<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VehicleController extends Controller
{
    /**
     * Menampilkan daftar kendaraan milik pengguna.
     */
    public function index(Request $request): View
    {
        $vehicles = $request->user()
            ->vehicles()
            ->latest()
            ->paginate(10);

        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Menampilkan formulir tambah kendaraan.
     */
    public function create(): View
    {
        Gate::authorize('create', Vehicle::class);

        return view('vehicles.create');
    }

    /**
     * Menyimpan kendaraan baru.
     */
    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        Gate::authorize('create', Vehicle::class);

        // Kendaraan otomatis menjadi milik pengguna yang sedang login.
        $request->user()->vehicles()->create($request->validated());

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kendaraan.
     */
    public function show(Vehicle $vehicle): View
    {
        Gate::authorize('view', $vehicle);

        $vehicle->load([
            'serviceRecords' => fn ($query) => $query
                ->latest('service_date'),
            'serviceReminders',
        ]);

        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Menampilkan formulir edit kendaraan.
     */
    public function edit(Vehicle $vehicle): View
    {
        Gate::authorize('update', $vehicle);

        return view('vehicles.edit', compact('vehicle'));
    }

    /**
     * Memperbarui data kendaraan.
     */
    public function update(
        UpdateVehicleRequest $request,
        Vehicle $vehicle
    ): RedirectResponse {
        Gate::authorize('update', $vehicle);

        $vehicle->update($request->validated());

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    /**
     * Menghapus kendaraan.
     */
    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        Gate::authorize('delete', $vehicle);

        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Kendaraan berhasil dihapus.');
    }
}
