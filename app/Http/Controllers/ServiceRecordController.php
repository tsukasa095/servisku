<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRecordRequest;
use App\Http\Requests\UpdateServiceRecordRequest;
use App\Models\ServiceRecord;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServiceRecordController extends Controller
{
    /**
     * Menampilkan seluruh riwayat servis milik pengguna.
     */
    public function index(Request $request): View
    {
        $serviceRecords = ServiceRecord::whereHas('vehicle', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->with('vehicle')
            ->latest('service_date')
            ->paginate(10);

        return view('service-records.index', compact('serviceRecords'));
    }

    /**
     * Menampilkan formulir tambah riwayat servis.
     */
    public function create(Request $request): View
    {
        $vehicles = $request->user()
            ->vehicles()
            ->orderBy('name')
            ->get();

        return view('service-records.create', compact('vehicles'));
    }

    /**
     * Menyimpan riwayat servis baru.
     */
    public function store(StoreServiceRecordRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Memastikan kendaraan benar-benar milik pengguna yang login.
        $vehicle = $request->user()
            ->vehicles()
            ->findOrFail($validated['vehicle_id']);

        // Menghapus vehicle_id dari data karena penyimpanan
        // dilakukan melalui relasi kendaraan.
        unset($validated['vehicle_id']);

        $vehicle->serviceRecords()->create($validated);

        return redirect()
            ->route('service-records.index')
            ->with('success', 'Riwayat servis berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail riwayat servis.
     */
    public function show(string $id, Request $request): View
    {
        $serviceRecord = $this->findOwnedServiceRecord($id, $request);

        Gate::authorize('view', $serviceRecord);

        $serviceRecord->load('vehicle');

        return view('service-records.show', compact('serviceRecord'));
    }

    /**
     * Menampilkan formulir edit riwayat servis.
     */
    public function edit(string $id, Request $request): View
    {
        $serviceRecord = $this->findOwnedServiceRecord($id, $request);

        Gate::authorize('update', $serviceRecord);

        $vehicles = $request->user()
            ->vehicles()
            ->orderBy('name')
            ->get();

        return view('service-records.edit', compact(
            'serviceRecord',
            'vehicles'
        ));
    }

    /**
     * Memperbarui riwayat servis.
     */
    public function update(
        UpdateServiceRecordRequest $request,
        string $id
    ): RedirectResponse {
        $serviceRecord = $this->findOwnedServiceRecord($id, $request);

        Gate::authorize('update', $serviceRecord);

        $validated = $request->validated();

        // Memastikan kendaraan tujuan juga milik pengguna.
        $vehicle = $request->user()
            ->vehicles()
            ->findOrFail($validated['vehicle_id']);

        $validated['vehicle_id'] = $vehicle->id;

        $serviceRecord->update($validated);

        return redirect()
            ->route('service-records.index')
            ->with('success', 'Riwayat servis berhasil diperbarui.');
    }

    /**
     * Menghapus riwayat servis.
     */
    public function destroy(Request $request, string $id): RedirectResponse
    {
        $serviceRecord = $this->findOwnedServiceRecord($id, $request);

        Gate::authorize('delete', $serviceRecord);

        $serviceRecord->delete();

        return redirect()
            ->route('service-records.index')
            ->with('success', 'Riwayat servis berhasil dihapus.');
    }
    /**
     * Mengambil riwayat servis yang kendaraannya dimiliki pengguna.
     * Data milik pengguna lain tidak dapat diakses.
     */
    private function findOwnedServiceRecord(
    string $id,
    Request $request
    ): ServiceRecord {
        return ServiceRecord::whereHas('vehicle', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);
    }
}
