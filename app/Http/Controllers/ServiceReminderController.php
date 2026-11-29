<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceReminderRequest;
use App\Http\Requests\UpdateServiceReminderRequest;
use App\Models\ServiceReminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServiceReminderController extends Controller
{
    /**
     * Menampilkan seluruh pengingat milik pengguna yang login.
     */
    public function index(Request $request): View
    {
        $reminders = ServiceReminder::whereHas('vehicle', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->with('vehicle')
            ->latest()
            ->paginate(10);

        $today = now()->startOfDay();

        return view('service-reminders.index', compact(
            'reminders',
            'today'
        ));
    }

    /**
     * Menampilkan formulir tambah pengingat.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', ServiceReminder::class);

        $vehicles = $request->user()
            ->vehicles()
            ->orderBy('name')
            ->get();

        return view('service-reminders.create', compact('vehicles'));
    }

    /**
     * Menyimpan pengingat baru.
     */
    public function store(StoreServiceReminderRequest $request): RedirectResponse
    {
        Gate::authorize('create', ServiceReminder::class);

        $validated = $request->validated();

        $vehicle = $request->user()
            ->vehicles()
            ->findOrFail($validated['vehicle_id']);

        unset($validated['vehicle_id']);

        $vehicle->serviceReminders()->create($validated);

        return redirect()
            ->route('service-reminders.index')
            ->with('success', 'Pengingat servis berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pengingat.
     */
    public function show(string $id, Request $request): View
    {
        $reminder = $this->findOwnedServiceReminder($id, $request);

        Gate::authorize('view', $reminder);

        $reminder->load('vehicle');

        return view('service-reminders.show', compact('reminder'));
    }

    /**
     * Menampilkan formulir edit pengingat.
     */
    public function edit(string $id, Request $request): View|RedirectResponse
    {
        $reminder = $this->findOwnedServiceReminder($id, $request);

        Gate::authorize('update', $reminder);

        // Pengingat yang sudah selesai tidak dapat diedit kembali.
        if ($reminder->isCompleted()) {
            return redirect()
                ->route('service-reminders.index')
                ->withErrors([
                    'reminder' => 'Pengingat yang sudah selesai tidak dapat diubah kembali.',
                ]);
        }

        $vehicles = $request->user()
            ->vehicles()
            ->orderBy('name')
            ->get();

        return view('service-reminders.edit', compact(
            'reminder',
            'vehicles'
        ));
    }

    /**
     * Memperbarui pengingat.
     */
    public function update(
        UpdateServiceReminderRequest $request,
        string $id
    ): RedirectResponse {
        $reminder = $this->findOwnedServiceReminder($id, $request);

        Gate::authorize('update', $reminder);

        // Mencegah pengubahan pengingat yang sudah selesai.
        if ($reminder->isCompleted()) {
            return redirect()
                ->route('service-reminders.index')
                ->withErrors([
                    'reminder' => 'Pengingat yang sudah selesai tidak dapat diubah kembali.',
                ]);
        }

        $validated = $request->validated();

        $vehicle = $request->user()
            ->vehicles()
            ->findOrFail($validated['vehicle_id']);

        $validated['vehicle_id'] = $vehicle->id;

        // Memeriksa perubahan informasi pengingat.
        $reminder->fill($validated);

        $notificationFields = [
            'vehicle_id',
            'reminder_type',
            'target_date',
            'target_odometer',
            'threshold_days',
            'threshold_km',
            'is_active',
        ];

            // Mengizinkan pengiriman notifikasi kembali jika informasinya berubah.
            if ($reminder->isDirty($notificationFields)) {
                $reminder->last_notified_at = null;

                $reminder->date_notified_7_days_at = null;
                $reminder->date_notified_3_days_at = null;
                $reminder->date_notified_due_at = null;

                $reminder->odometer_notified_500_km_at = null;
                $reminder->odometer_notified_200_km_at = null;
                $reminder->odometer_notified_due_at = null;
            }

        $reminder->save();

        return redirect()
            ->route('service-reminders.index')
            ->with('success', 'Pengingat servis berhasil diperbarui.');
    }

    /**
     * Menghapus pengingat.
     */
    public function destroy(Request $request, string $id): RedirectResponse
    {
        $reminder = $this->findOwnedServiceReminder($id, $request);

        Gate::authorize('delete', $reminder);

        $reminder->delete();

        return redirect()
            ->route('service-reminders.index')
            ->with('success', 'Pengingat servis berhasil dihapus.');
    }

    /**
     * Menandai pengingat sebagai selesai.
     */
    public function complete(Request $request, string $id): RedirectResponse
    {
        $reminder = $this->findOwnedServiceReminder($id, $request);

        Gate::authorize('update', $reminder);

        if (! $reminder->isCompleted()) {
            // Mengubah status secara langsung tanpa mass assignment.
            $reminder->completed_at = now();
            $reminder->is_active = false;
            $reminder->save();
        }

        return redirect()
            ->route('service-reminders.index')
            ->with('success', 'Pengingat servis berhasil diselesaikan.');
    }

    /**
     * Mencari pengingat berdasarkan kepemilikan kendaraan.
     */
    private function findOwnedServiceReminder(
        string $id,
        Request $request
    ): ServiceReminder {
        return ServiceReminder::whereHas('vehicle', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);
    }
}
