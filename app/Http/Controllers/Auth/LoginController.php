<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {

    public function create() {
        return view('auth.login');
    }

    public function store(Request $request) {
        $credentials =['email'=>$request->email,'password'=>$request->password,'is_active'=>1];
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if($user->role === 'admin') {
                return redirect()->intended(route('dashboard'));
            }else{
                return redirect()->intended(route('detenus.index'));
            }
        }
        return back()->withErrors([
            'email' => 'البيانات المقدمة غير صحيحة أو الحساب معطل',
        ]);
    }
}
