@extends('layouts.app')

@section('title', $car->name)

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow">
            <img src="{{ $car->image_url }}" class="card-img-top" alt="{{ $car->name }}" style="max-height: 400px; object-fit: cover;">
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h2>{{ $car->name }}</h2>
                <p class="text-muted">{{ $car->brand }} {{ $car->model }} ({{ $car->year }})</p>
                
                <hr>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <strong><i class="fas fa-tag"></i> Type :</strong>
                        <p>{{ ucfirst($car->car_type) }}</p>
                    </div>
                    <div class="col-6">
                        <strong><i class="fas fa-money-bill"></i> Prix :</strong>
                        <p class="text-primary fw-bold fs-3">{{ number_format($car->daily_rent_price, 2) }} DH/jour</p>
                    </div>
                </div>
                
                @if($car->description)
                    <div class="mb-3">
                        <strong><i class="fas fa-info-circle"></i> Description :</strong>
                        <p>{{ $car->description }}</p>
                    </div>
                @endif
                
                <hr>
                
                @auth
                    @if($car->is_available)
                        <a href="{{ route('bookings.create', $car) }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-calendar-check"></i> Réserver maintenant
                        </a>
                    @else
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            <i class="fas fa-times-circle"></i> Indisponible
                        </button>
                    @endif
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Connectez-vous pour réserver cette voiture.
                        <a href="{{ route('login') }}" class="alert-link">Se connecter</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Voitures similaires -->
@if(isset($relatedCars) && $relatedCars->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Voitures similaires</h3>
        </div>
        @foreach($relatedCars as $related)
            <div class="col-md-4 mb-4">
                <div class="card car-card h-100 shadow">
                    <img src="{{ $related->image_url }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                    <div class="card-body">
                        <h5>{{ $related->name }}</h5>
                        <p>{{ number_format($related->daily_rent_price, 2) }} DH/jour</p>
                        <a href="{{ route('cars.show', $related) }}" class="btn btn-sm btn-outline-primary">
                            Voir
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection