<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'pickup' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'datetime' => 'required|date',
            'message' => 'nullable|string',
        ]);

        Reservation::create($validated);

        return redirect()->route('home')->with('success', 'Votre réservation a été enregistrée avec succès !');
    }
}
