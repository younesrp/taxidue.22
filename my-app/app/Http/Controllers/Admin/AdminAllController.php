<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxiDueReservation;
use App\Models\TaxiUnoReservation;
use Illuminate\Http\Request;

class AdminAllController extends Controller
{
    public function index()
    {
        $sort = request('sort', 'created_desc');
        
        $dueReservations = TaxiDueReservation::where('status', '!=', 'Terminé')->get()->map(function($reservation) {
            $reservation->site = 'Taxi Due';
            $reservation->site_badge = 'red';
            $reservation->site_type = 'due';
            $reservation->driver_id = 2;
            $booking = \App\Models\Booking::where('client_phone', $reservation->phone)
                ->where('driver_id', 2)
                ->latest()
                ->first();
            $reservation->booking_id = $booking ? $booking->id : null;
            return $reservation;
        });

        $unoReservations = TaxiUnoReservation::where('status', '!=', 'Terminé')->get()->map(function($reservation) {
            $reservation->site = 'Taxi Uno';
            $reservation->site_badge = 'blue';
            $reservation->site_type = 'uno';
            $reservation->driver_id = 1;
            $booking = \App\Models\Booking::where('client_phone', $reservation->phone)
                ->where('driver_id', 1)
                ->latest()
                ->first();
            $reservation->booking_id = $booking ? $booking->id : null;
            return $reservation;
        });

        $allReservations = $dueReservations->concat($unoReservations);
        
        switch($sort) {
            case 'created_asc':
                $allReservations = $allReservations->sortBy('created_at');
                break;
            case 'pickup_desc':
                $allReservations = $allReservations->sortByDesc('datetime');
                break;
            case 'pickup_asc':
                $allReservations = $allReservations->sortBy('datetime');
                break;
            default:
                $allReservations = $allReservations->sortByDesc('created_at');
        }

        return view('admin.all', compact('allReservations'));
    }
    
    public function history()
    {
        $dueReservations = TaxiDueReservation::where('status', 'Terminé')->get()->map(function($reservation) {
            $reservation->site = 'Taxi Due';
            $reservation->site_badge = 'red';
            $reservation->site_type = 'due';
            return $reservation;
        });

        $unoReservations = TaxiUnoReservation::where('status', 'Terminé')->get()->map(function($reservation) {
            $reservation->site = 'Taxi Uno';
            $reservation->site_badge = 'blue';
            $reservation->site_type = 'uno';
            return $reservation;
        });

        $allReservations = $dueReservations->concat($unoReservations)->sortByDesc('completed_at');

        return view('admin.all-history', compact('allReservations'));
    }
    
    public function updateStatus(Request $request, $type, $id)
    {
        if ($type === 'due') {
            $reservation = TaxiDueReservation::findOrFail($id);
        } else {
            $reservation = TaxiUnoReservation::findOrFail($id);
        }
        
        $data = ['status' => $request->status];
        
        if ($request->status == 'Démarré' && !$reservation->started_at) {
            $data['started_at'] = now();
        } elseif ($request->status == 'En place' && !$reservation->picked_up_at) {
            $data['picked_up_at'] = now();
        } elseif ($request->status == 'Terminé' && !$reservation->completed_at) {
            $data['completed_at'] = now();
        }
        
        $reservation->update($data);
        return back()->with('success', 'Statut mis à jour');
    }
    
    public function changeSite(Request $request, $type, $id)
    {
        if ($type === 'due') {
            $oldReservation = TaxiDueReservation::findOrFail($id);
            TaxiUnoReservation::create($oldReservation->toArray());
            $oldReservation->delete();
        } else {
            $oldReservation = TaxiUnoReservation::findOrFail($id);
            TaxiDueReservation::create($oldReservation->toArray());
            $oldReservation->delete();
        }
        
        return back()->with('success', 'Site changé avec succès');
    }

    public function destroy($type, $id)
    {
        if ($type === 'due') {
            TaxiDueReservation::findOrFail($id)->delete();
        } else {
            TaxiUnoReservation::findOrFail($id)->delete();
        }
        return back()->with('success', 'Réservation supprimée');
    }

    public function export()
    {
        $dueReservations = TaxiDueReservation::all()->map(function($r) { $r->site = 'Taxi Due'; return $r; });
        $unoReservations = TaxiUnoReservation::all()->map(function($r) { $r->site = 'Taxi Uno'; return $r; });
        $reservations = $dueReservations->concat($unoReservations)->sortByDesc('datetime');

        $filename = "all_reservations_" . date('Y-m-d_H-i-s') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        
        $callback = function() use($reservations) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Site', 'ID', 'Nom', 'Email', 'Telephone', 'Depart', 'Destination', 'Date', 'Statut', 'Message']);
            foreach ($reservations as $res) {
                fputcsv($file, [
                    $res->site, $res->id, $res->name, $res->email, $res->phone, $res->pickup, $res->destination, 
                    $res->datetime, $res->status, $res->message
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
    
    public function checkNewReservations(Request $request)
    {
        $lastCheck = $request->query('last_check');
        if (!$lastCheck) {
            return response()->json(['new_count' => 0, 'timestamp' => now()->toDateTimeString()]);
        }
        
        $dueNew = TaxiDueReservation::where('created_at', '>', $lastCheck)->count();
        $unoNew = TaxiUnoReservation::where('created_at', '>', $lastCheck)->count();
        
        return response()->json([
            'new_count' => $dueNew + $unoNew,
            'timestamp' => now()->toDateTimeString()
        ]);
    }
}
