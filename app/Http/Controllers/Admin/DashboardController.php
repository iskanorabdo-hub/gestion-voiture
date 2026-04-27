// app/Http/Controllers/Admin/DashboardController.php
<?php



use App\Models\Car;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques
        $totalCars = Car::count();
        $availableCars = Car::where('is_available', true)->count();
        $totalBookings = Booking::count();
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');
        
        // Réservations du mois
        $monthlyBookings = Booking::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        $monthlyRevenue = Booking::where('status', 'confirmed')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_price');

        // Réservations récentes
        $recentBookings = Booking::with(['user', 'car'])
            ->latest()
            ->take(5)
            ->get();

        // Top 5 des voitures les plus louées
        $topCars = Car::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // Données pour le graphique (12 derniers mois)
        $chartData = $this->getMonthlyRevenue();

        return view('admin.dashboard', compact(
            'totalCars', 'availableCars', 'totalBookings', 'totalRevenue',
            'monthlyBookings', 'monthlyRevenue', 'recentBookings', 'topCars',
            'chartData'
        ));
    }

    private function getMonthlyRevenue()
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenue = Booking::where('status', 'confirmed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_price');
            
            $data['labels'][] = $date->format('M Y');
            $data['revenues'][] = $revenue;
        }
        return $data;
    }
}