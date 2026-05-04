<?php

namespace App\Http\Controllers;

use App\Models\Reservation;

class AdminController extends Controller
{
    public function index()
    {
        $reservations = Reservation::orderBy('datetime', 'desc')->get();
        return view('admin', compact('reservations'));
    }
}
