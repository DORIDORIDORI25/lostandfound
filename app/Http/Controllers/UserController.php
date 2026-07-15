<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15);
        return view('superadmin.users.index', compact('users'));
    }

    public function suspend(User $user)
    {
        $user->update(['is_suspended' => !$user->is_suspended]);
        $action = $user->is_suspended ? 'Suspend' : 'Unsuspend';
        ActivityLog::log('suspend', $action . ' user: ' . $user->email);
        return redirect()->back()->with('success', "User {$action} berhasil.");
    }

    public function destroy(User $user)
    {
        $email = $user->email;
        $user->delete();
        ActivityLog::log('delete', 'Hapus user: ' . $email);
        return redirect()->back()->with('success', 'User dihapus.');
    }

    public function profile()
    {
        return view('user.profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $data = ['name' => $request->name];
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        auth()->user()->update($data);
        return redirect()->back()->with('success', 'Profil diperbarui.');
    }
}
