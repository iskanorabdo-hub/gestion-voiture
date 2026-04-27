// app/Http/Controllers/Client/BookingController.php
<?php


use App\Models\Car;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function create(Car $car)
    {
        return view('client.bookings.create', compact('car'));
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date'
        ]);

        $car = Car::findOrFail($request->car_id);
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $days = $startDate->diffInDays($endDate);
        $totalPrice = $days * $car->daily_rent_price;

        // Vérifier la disponibilité
        if (!$car->checkAvailability($startDate, $endDate)) {
            return back()->with('error', 'Cette voiture n\'est pas disponible pour les dates sélectionnées.');
        }

        // Créer la réservation
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'car_id' => $car->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_price' => $totalPrice,
            'status' => 'confirmed'
        ]);

        return redirect()->route('bookings.confirmation', $booking)
            ->with('success', 'Réservation confirmée avec succès!');
    }

    public function confirmation(Booking $booking)
    {
        // Vérifier que la réservation appartient à l'utilisateur
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        return view('client.bookings.confirmation', compact('booking'));
    }

    public function myBookings()
    {
        $bookings = Auth::user()->bookings()->with('car')->latest()->get();
        return view('client.bookings.index', compact('bookings'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status === 'confirmed') {
            $booking->update(['status' => 'cancelled']);
            return back()->with('success', 'Réservation annulée avec succès.');
        }

        return back()->with('error', 'Cette réservation ne peut pas être annulée.');
    }
}