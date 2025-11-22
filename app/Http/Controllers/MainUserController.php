<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainUserController extends Controller
{
	public function show(): View
	{
		return view('Main-User', [
			'user' => auth()->user(),
		]);
	}
}
