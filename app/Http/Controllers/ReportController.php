<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Mengambil seluruh riwayat servis milik pengguna
        $serviceRecords = ServiceRecord::whereHas('vehicle', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with('vehicle')
            ->latest('service_date')
            ->paginate(10);

        // Menghitung jumlah riwayat servis
        $totalRecords = ServiceRecord::whereHas('vehicle', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        // Menghitung total biaya servis
        $totalCost = ServiceRecord::whereHas('vehicle', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->sum('cost');

        return view('reports.index', compact(
            'serviceRecords',
            'totalRecords',
            'totalCost'
        ));
    }
}