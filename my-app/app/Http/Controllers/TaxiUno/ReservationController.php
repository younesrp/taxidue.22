<?php

namespace App\Http\Controllers\TaxiUno;

use App\Http\Controllers\Controller;
use App\Models\TaxiUnoReservation;
use App\Services\SmsService;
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

        TaxiUnoReservation::create($validated);

        // Assigner automatiquement au driver_id 1 (TaxiUno)
        \App\Models\Booking::create([
            'client_name' => $validated['name'],
            'client_email' => 'taxiuno@example.com',
            'client_phone' => $validated['phone'],
            'pickup_lat' => 0,
            'pickup_lng' => 0,
            'pickup_address' => $validated['pickup'],
            'dest_lat' => 0,
            'dest_lng' => 0,
            'dest_address' => $validated['destination'],
            'distance_km' => 0,
            'price' => 0,
            'status' => 'pending',
            'driver_id' => 1
        ]);

        // Send SMS confirmation
        $smsService = new SmsService();
        $smsService->send(
            $validated['phone'],
            "Merci pour votre réservation. Nous vous contacterons dans les plus brefs délais. TaxiUno"
        );

        return redirect()->route('taxiuno.home')->with('success', 'Votre réservation a été enregistrée avec succès !');
    }
}
