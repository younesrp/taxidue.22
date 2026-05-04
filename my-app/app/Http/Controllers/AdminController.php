<?php

namespace App\Http\Controllers;

use App\Models\TaxiDueReservation;

class AdminController extends Controller
{
    public function index()
    {
        $reservations = TaxiDueReservation::orderBy('datetime', 'desc')->get();
        return view('admin', compact('reservations'));
    }
}
