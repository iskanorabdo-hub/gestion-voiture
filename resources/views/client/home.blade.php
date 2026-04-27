@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<!-- Hero Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="bg-primary text-white rounded-4 p-5 text-center">
            <h1 class="display-4">Bienvenue chez LocationVoitures</h1>
            <p class="lead">Trouvez la voiture parfaite pour votre voyage au Maroc</p>
            <a class="btn btn-light btn-lg mt-3" href="{{ route('cars.index') }}">
                <i class="fas fa-search"></i> Voir nos offres
            </a>
        </div>
    </div>
</div>

<!-- Dernières voitures -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="text-center mb-4">Nos Dernières Voitures</h2>
    </div>
    
    @forelse($latestCars ?? [] as $car)
        <div class="col-md-4 mb-4">
            <div class="card car-card h-100 shadow">
                <img src="{{ $car->image_url }}" class="card-img-top car-img" alt="{{ $car->name }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $car->name }}</h5>
                    <p class="card-text">
                        <strong>{{ $car->brand }} {{ $car->model }}</strong><br>
                        <i class="fas fa-calendar"></i> {{ $car->year }}<br>
                        <i class="fas fa-tag"></i> {{ ucfirst($car->car_type) }}<br>
                        <span class="text-primary fw-bold fs-4">
                            {{ number_format($car->daily_rent_price, 2) }} DH/jour
                        </span>
                    </p>
                    <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-eye"></i> Voir détails
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">Aucune voiture disponible pour le moment.</div>
        </div>
    @endforelse
</div>

<!-- Pourquoi nous choisir -->
<div class="row bg-light py-5 rounded-4">
    <div class="col-12">
        <h2 class="text-center mb-4">Pourquoi nous choisir ?</h2>
    </div>
    <div class="col-md-4 text-center">
        <i class="fas fa-car-side fa-3x text-primary mb-3"></i>
        <h5>Large choix</h5>
        <p>Plus de 50 véhicules disponibles</p>
    </div>
    <div class="col-md-4 text-center">
        <i class="fas fa-tags fa-3x text-primary mb-3"></i>
        <h5>Meilleurs prix</h5>
        <p>Tarifs compétitifs garantis</p>
    </div>
    <div class="col-md-4 text-center">
        <i class="fas fa-headset fa-3x text-primary mb-3"></i>
        <h5>Support 24/7</h5>
        <p>Assistance à tout moment</p>
    </div>
</div>
@endsection