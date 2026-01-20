<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MainUserController extends Controller
{
    public function show(): View
    {
        $user = Auth::user();

        return view('Main-User', [
            'user' => $user,
        ]);
    }
}
