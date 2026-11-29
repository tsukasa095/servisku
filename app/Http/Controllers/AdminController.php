<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengguna ServisKu.
     */
    public function index(): View
    {
        $users = User::query()
            ->withCount('vehicles')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan detail pengguna.
     */
    public function show(User $user): View
    {
        $user->loadCount('vehicles');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Mengubah role pengguna.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ], [
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role pengguna tidak valid.',
        ]);

        $actorId = $request->user()->id;

        // Admin tidak boleh menurunkan role akunnya sendiri.
        if ($actorId === $user->id && $validated['role'] === 'user') {
            return back()->withErrors([
                'role' => 'Anda tidak dapat mengubah role akun sendiri menjadi pengguna biasa.',
            ]);
        }

        $result = DB::transaction(function () use ($user, $validated, $actorId) {
            // Kunci seluruh akun Admin agar perubahan berjalan bergantian.
            $admins = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            // Periksa kembali hak akses admin yang melakukan tindakan.
            $actor = User::lockForUpdate()->findOrFail($actorId);

            if (!$actor->isAdmin()) {
                return 'forbidden';
            }

            // Ambil ulang pengguna yang menjadi target.
            $targetUser = User::lockForUpdate()->findOrFail($user->id);

            // Pastikan selalu tersedia minimal satu Admin.
            if (
                $targetUser->role === 'admin' &&
                $validated['role'] === 'user' &&
                $admins->count() <= 1
            ) {
                return 'last_admin';
            }

            $targetUser->role = $validated['role'];
            $targetUser->save();

            return 'updated';
        });

        if ($result === 'forbidden') {
            abort(403, 'Anda tidak memiliki hak akses Admin.');
        }

        if ($result === 'last_admin') {
            return back()->withErrors([
                'role' => 'Role Admin terakhir tidak dapat diubah.',
            ]);
        }

        return redirect()
            ->route('admin.users.show', $user->id)
            ->with('success', 'Role pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $actorId = $request->user()->id;

        // Admin tidak boleh menghapus akun sendiri.
        if ($actorId === $user->id) {
            return back()->withErrors([
                'delete' => 'Anda tidak dapat menghapus akun sendiri.',
            ]);
        }

        $result = DB::transaction(function () use ($user, $actorId) {
            // Kunci seluruh akun Admin sebelum memeriksa jumlahnya.
            $admins = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            // Periksa kembali hak akses admin yang melakukan tindakan.
            $actor = User::lockForUpdate()->findOrFail($actorId);

            if (!$actor->isAdmin()) {
                return 'forbidden';
            }

            // Ambil ulang pengguna yang akan dihapus.
            $targetUser = User::lockForUpdate()->findOrFail($user->id);

            // Pastikan selalu tersedia minimal satu Admin.
            if (
                $targetUser->role === 'admin' &&
                $admins->count() <= 1
            ) {
                return 'last_admin';
            }

            // Hapus seluruh notifikasi milik pengguna.
            $targetUser->notifications()->delete();

            // Hapus akun beserta data turunannya.
            $targetUser->delete();

            return 'deleted';
        });

        if ($result === 'forbidden') {
            abort(403, 'Anda tidak memiliki hak akses Admin.');
        }

        if ($result === 'last_admin') {
            return back()->withErrors([
                'delete' => 'Admin terakhir tidak dapat dihapus.',
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
