<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    public function create() {
        return view('auth.register');
    }

    public function store(Request $request) {
        /*Validation*/
        $request->validate([
            'name' => 'required',
            'email'=> 'required|email|unique:users',
            'role' => 'required',
            'password'=>'required|confirmed|min:10',
        ]);
        /*Database Insert*/
        $user = User::create([
            'name' =>$request->name,
            'email' =>$request->email,
            'role' =>$request->role,
            'password' =>Hash::make($request->password),
            'is_active' => true,
        ]);
        Session::flash(' تم تسجيل المستخدم ','success');
        return redirect()->route('users.index');
    }
}
