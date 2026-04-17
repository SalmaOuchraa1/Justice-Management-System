<?php

namespace App\Http\Controllers;
use App\Models\User;

class UserController extends Controller
{

    public function index() {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'تم تحديث حالة الحساب بنجاح');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الشخصي!');
        }
        $user->delete();
        return back()->with('success', 'تم حذف الموظف بنجاح');
    }
}
