<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Akun wisatawan: identitas dan riwayat booking milik sendiri.
     */
    public function index(Request $request): View
    {
        return view('akun', [
            'bookings' => $request->user()->bookings()->withCount('items')->latest()->paginate(10),
        ]);
    }
}
