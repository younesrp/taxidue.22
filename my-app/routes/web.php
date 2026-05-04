<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EstimationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TaxiUno\HomeController as TaxiUnoHomeController;
use App\Http\Controllers\TaxiUno\ReservationController as TaxiUnoReservationController;
use App\Http\Controllers\TaxiUno\AdminController as TaxiUnoAdminController;
use App\Http\Controllers\Admin\AdminDueController;
use App\Http\Controllers\Admin\AdminUnoController;
use App\Http\Controllers\Admin\AdminAllController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\DriverBookingController;
use App\Http\Controllers\NewsController;
use App\Services\SmsService;

// Taxi Due Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/news/{id}', [HomeController::class, 'showNews'])->name('news.show');
Route::get('/estimation', [EstimationController::class, 'index'])->name('estimation');
Route::post('/estimation/calculate', [EstimationController::class, 'calculate'])->name('estimation.calculate');
Route::get('/mentions-legales', function() { return view('mentions-legales'); })->name('mentions-legales');
Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');

// Booking Routes
Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/{id}/success', [BookingController::class, 'success'])->name('booking.success');
Route::get('/booking/{id}/track', [BookingController::class, 'track'])->name('booking.track');
Route::get('/booking/{id}/driver-location', [BookingController::class, 'getDriverLocation']);

// Public Tracking Routes (no auth required)
Route::get('/tracking/{token}', [TrackingController::class, 'show'])->name('tracking.show');
Route::get('/tracking/{token}/location', [TrackingController::class, 'getLocation']);

// Driver Routes
Route::get('/driver/tracker', function() { return view('driver.tracker'); })->name('driver.tracker');
Route::get('/driver/tracker/{driverId}/{bookingId}', function($driverId, $bookingId) {
    return view('driver.tracker-auto', compact('driverId', 'bookingId'));
})->name('driver.tracker.auto');
Route::get('/driver/{id}/bookings', function($id) {
    $driver = App\Models\Driver::findOrFail($id);
    $bookings = App\Models\Booking::where(function($query) use ($id) {
        $query->where('driver_id', $id)->orWhere('status', 'pending');
    })->whereIn('status', ['pending', 'accepted', 'started'])->orderBy('created_at', 'desc')->get();
    return response()->json(['bookings' => $bookings]);
});
Route::post('/driver/location', [DriverController::class, 'updateLocation'])->name('driver.location');
Route::post('/driver/ride/{id}/start', [DriverController::class, 'startRide'])->name('driver.ride.start');
Route::post('/driver/ride/{id}/arrived', [DriverController::class, 'driverArrived'])->name('driver.ride.arrived');
Route::post('/driver/ride/{id}/complete', [DriverController::class, 'completeRide'])->name('driver.ride.complete');

// Taxi Uno Routes
Route::get('/uno', [TaxiUnoHomeController::class, 'index'])->name('taxiuno.home');
Route::post('/uno/reservations', [TaxiUnoReservationController::class, 'store'])->name('taxiuno.reservations.store');

// Admin Auth Routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Routes (Protected - Taxi Due)
Route::middleware(['admin.auth:due'])->group(function () {
    Route::get('/admin/due', [AdminDueController::class, 'index'])->name('admin.due');
    Route::get('/admin/due/history', [AdminDueController::class, 'history'])->name('admin.due.history');
    Route::post('/admin/due/status/{id}', [AdminDueController::class, 'updateStatus'])->name('admin.due.status');
    Route::delete('/admin/due/{id}', [AdminDueController::class, 'destroy'])->name('admin.due.destroy');
    Route::get('/admin/due/export/csv', [AdminDueController::class, 'export'])->name('admin.due.export');
});

// Admin Routes (Protected - Taxi Uno)
Route::middleware(['admin.auth:uno'])->group(function () {
    Route::get('/admin/uno', [AdminUnoController::class, 'index'])->name('admin.uno');
    Route::get('/admin/uno/history', [AdminUnoController::class, 'history'])->name('admin.uno.history');
    Route::post('/admin/uno/status/{id}', [AdminUnoController::class, 'updateStatus'])->name('admin.uno.status');
    Route::delete('/admin/uno/{id}', [AdminUnoController::class, 'destroy'])->name('admin.uno.destroy');
    Route::get('/admin/uno/export/csv', [AdminUnoController::class, 'export'])->name('admin.uno.export');
});

// Admin Routes (Protected - Super Admin Only)
Route::middleware(['admin.auth:super'])->group(function () {
    Route::get('/admin/all', [AdminAllController::class, 'index'])->name('admin.all');
    Route::get('/admin/all/history', [AdminAllController::class, 'history'])->name('admin.all.history');
    Route::get('/admin/check-new-reservations', [AdminAllController::class, 'checkNewReservations'])->name('admin.checkNewReservations');
    Route::post('/admin/all/status/{type}/{id}', [AdminAllController::class, 'updateStatus'])->name('admin.all.status');
    Route::post('/admin/all/change-site/{type}/{id}', [AdminAllController::class, 'changeSite'])->name('admin.all.changeSite');
    Route::delete('/admin/all/{type}/{id}', [AdminAllController::class, 'destroy'])->name('admin.all.destroy');
    Route::get('/admin/all/export/csv', [AdminAllController::class, 'export'])->name('admin.all.export');
    
    Route::get('/admin/news', [NewsController::class, 'index'])->name('news.index');
    Route::post('/admin/news', [NewsController::class, 'store'])->name('news.store');
    Route::put('/admin/news/{id}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/admin/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');
});

// Test SMS Route
Route::get('/test-sms/{phone?}', function ($phone = '212758040594') {
    $smsService = new SmsService();
    $result = $smsService->send($phone, 'Test SMS depuis TaxiUno avec Vonage!');
    return response()->json([
        'success' => $result,
        'phone' => $phone,
        'message' => $result ? 'SMS envoyé avec succès' : 'Erreur lors de l\'envoi du SMS',
        'check_logs' => 'Voir storage/logs/laravel.log pour plus de détails'
    ]);
});
