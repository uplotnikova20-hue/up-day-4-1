<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function ShowRegister()
    {
        return view('auth.register');
    }

    public function register(RgisterRequest $request){
        User::create([
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'fio' => $request->fio,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        return redirect()->route('login')->with('success', 'Успешная регистрация');
    }


    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(AuthRequest $request)
    {
        $user = User::where('login', $request->login)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Неверный логин или пароль'])->withInput();
        }

        session([
            'user_id' => $user->id,
            'user_role' => $user->role,
            'user_name' => $user->name,
        ]);

        return $user->role === 'admin'
            ? redirect()->route('admin.index')
            : redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }

}
