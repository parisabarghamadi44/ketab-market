<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // نمایش کاربران
    public function index(Request $request)
    {
        $query = User::query();

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // فیلتر نقش
        if ($request->filled('role') &&
            in_array($request->role, ['admin', 'user'])) {

            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    // تغییر نقش کاربر
    public function updateRole(Request $request, User $user)
    {
        // جلوگیری از تغییر نقش خود مدیر
        if ($user->id === Auth::id()) {
            return back()->with('error', 'امکان تغییر نقش حساب خودتان وجود ندارد.');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->role = $validated['role'];
        $user->save();

        return back()->with('success', 'نقش کاربر با موفقیت تغییر کرد.');
    }

    // حذف کاربر
    public function destroy(User $user)
{
    if ($user->id === Auth::id()) {
        return back()->with('error', 'امکان حذف حساب خودتان وجود ندارد.');
    }

    $user->delete();

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'کاربر با موفقیت حذف شد.');
}
}
