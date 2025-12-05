<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Page1Controller extends Controller
{
    public function page1(Request $request) {
        if (!$request->session()->has('username')) {
            return view('page1-guest');
        }

        return view('page1', [
            'username' => $request->session()->get('username')
        ]);
    }
}
