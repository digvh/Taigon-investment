<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('role') && $request->role != 'all') {
            $query->where('role', $request->role);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // 🔧 Debug: Log the request to see what's happening
        Log::info('User update attempt', [
            'user_id' => $user->id,
            'username' => $request->username,
            'request_method' => $request->method(),
        ]);

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'role' => 'required|in:customer,courier,admin',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        try {
            $user->username = $request->username;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->role = $request->role;

            // Handle status (if present in the form)
            if ($request->has('status')) {
                $user->is_active = $request->status === 'active';
            }

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            Cache::forget('user_' . $user->id);
            Cache::forget('admin_dashboard_stats');

            Log::info('User updated successfully', ['user_id' => $user->id, 'admin_id' => Auth::id()]);

            return redirect()->route('admin.users.index')
                ->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            Log::error('User update failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to update user.')->withInput();
        }
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        try {
            $user->delete();
            Log::info('User deleted by admin', ['user_id' => $user->id, 'admin_id' => Auth::id()]);
            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            Log::error('User deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete user.');
        }
    }

    public function activate(User $user)
    {
        $user->is_active = true;
        $user->save();
        Log::info('User activated', ['user_id' => $user->id, 'admin_id' => Auth::id()]);
        return back()->with('success', 'User activated successfully.');
    }

    public function deactivate(User $user)
    {
        $user->is_active = false;
        $user->save();
        Log::info('User deactivated', ['user_id' => $user->id, 'admin_id' => Auth::id()]);
        return back()->with('success', 'User deactivated successfully.');
    }
}
