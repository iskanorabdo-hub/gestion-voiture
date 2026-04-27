// app/Models/Car.php
<?php


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'brand', 'model', 'year', 'car_type',
        'daily_rent_price', 'is_available', 'image', 'description'
    ];

    protected $casts = [
        'daily_rent_price' => 'decimal:2',
        'is_available' => 'boolean'
    ];

    // Relation avec les réservations
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Vérifier si la voiture est disponible pour des dates spécifiques
    public function checkAvailability($startDate, $endDate)
    {
        return !$this->bookings()
            ->where('status', 'confirmed')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })->exists();
    }

    // Accesseur pour l'image
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/default-car.jpg');
    }
}