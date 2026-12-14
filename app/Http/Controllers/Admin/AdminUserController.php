<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount(['tickets', 'orders']);

        if ($request->filled('search')) {
            $keyword = '%' . $request->search . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', $keyword)
                    ->orWhere('email', 'like', $keyword)
                    ->orWhere('nim', 'like', $keyword)
                    ->orWhere('faculty', 'like', $keyword);
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('verified')) {
            $query->where('is_verified', $request->verified === 'yes');
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleVerification(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $user->is_verified = !$user->is_verified;
        $user->save();

        $statusStr = $user->is_verified ? 'diverifikasi' : 'dinonaktifkan verifikasinya';
        ActivityLog::record('user_verification_toggled', "Status verifikasi {$user->name} diubah menjadi {$statusStr}", null, auth()->id());

        return back()->with('success', "Akun mahasiswa {$user->name} berhasil {$statusStr}.");
    }
}
