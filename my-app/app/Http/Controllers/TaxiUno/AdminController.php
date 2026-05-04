<?php

namespace App\Http\Controllers\TaxiUno;

use App\Http\Controllers\Controller;
use App\Models\TaxiUnoReservation;

class AdminController extends Controller
{
    public function index()
    {
        $reservations = TaxiUnoReservation::orderBy('datetime', 'desc')->get();
        return view('taxiuno.admin', compact('reservations'));
    }
}
