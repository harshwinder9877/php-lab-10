<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function home() {
        return view('home');
    }

    public function login(Request $request) {
        $user = User::where('name', $request->name)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $request->session()->put('username', $user->name);
            return redirect('/page1');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function registerPage() {
        return view('register');
    }

    public function register(Request $request) {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('success', 'Account created! Please login.');
    }

    public function logout(Request $request) {
        $request->session()->flush();
        return redirect('/');
    }
}
