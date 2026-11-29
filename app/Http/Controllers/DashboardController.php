<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use App\Models\ServiceReminder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Total kendaraan milik pengguna
        $totalVehicles = $user->vehicles()->count();

        // Total riwayat servis
        $totalServiceRecords = ServiceRecord::whereHas('vehicle', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        // Total pengingat aktif dan belum selesai
        $activeReminders = ServiceReminder::whereHas('vehicle', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->where('is_active', true)
            ->whereNull('completed_at')
            ->count();

        // Total biaya servis
        $totalServiceCost = ServiceRecord::whereHas('vehicle', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->sum('cost');

        // Riwayat servis terakhir
        $latestService = ServiceRecord::whereHas('vehicle', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with('vehicle')
            ->latest('service_date')
            ->first();

        // Mengambil pengingat aktif milik pengguna
        $reminders = ServiceReminder::whereHas('vehicle', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->where('is_active', true)
            ->whereNull('completed_at')
            ->with('vehicle')
            ->latest()
            ->get();

        $today = now()->startOfDay();

        // Menentukan pengingat yang perlu diperhatikan
        $importantReminders = $reminders->filter(function ($reminder) use ($today) {

            $dateOverdue = in_array($reminder->reminder_type, ['date', 'both'])
                && $reminder->target_date
                && $reminder->target_date->lt($today);

            $kmOverdue = in_array($reminder->reminder_type, ['odometer', 'both'])
                && $reminder->target_odometer !== null
                && $reminder->vehicle->current_odometer >= $reminder->target_odometer;

            $dateUpcoming = in_array($reminder->reminder_type, ['date', 'both'])
                && $reminder->target_date
                && !$dateOverdue
                && $reminder->target_date->lte(
                    $today->copy()->addDays($reminder->threshold_days)
                );

            $kmUpcoming = in_array($reminder->reminder_type, ['odometer', 'both'])
                && $reminder->target_odometer !== null
                && !$kmOverdue
                && ($reminder->target_odometer - $reminder->vehicle->current_odometer)
                    <= $reminder->threshold_km;

            if ($dateOverdue || $kmOverdue) {
                $reminder->dashboard_status = 'Terlambat';
                return true;
            }

            if ($dateUpcoming || $kmUpcoming) {
                $reminder->dashboard_status = 'Segera';
                return true;
            }

            return false;
        });

        // Maksimal lima pengingat
        $importantReminders = $importantReminders
            ->sortBy(function ($reminder) {
                return $reminder->target_date
                    ? $reminder->target_date->timestamp
                    : PHP_INT_MAX;
            })
            ->take(5);

        return view('dashboard', compact(
            'totalVehicles',
            'totalServiceRecords',
            'activeReminders',
            'totalServiceCost',
            'latestService',
            'importantReminders'
        ));
    }
}
