@extends('layouts.app')

@section('title', 'Nos Voitures')

@section('content')
<div class="row">
    <!-- Sidebar filtres -->
    <div class="col-md-3">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-filter"></i> Filtres</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('cars.index') }}">
                    <!-- Recherche -->
                    <div class="mb-3">
                        <label class="form-label">Recherche</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Nom, marque..." value="{{ request('search') }}">
                    </div>
                    
                    <!-- Type -->
                    <div class="mb-3">
                        <label class="form-label">Type de voiture</label>
                        <select name="car_type" class="form-select">
                            <option value="">Tous</option>
                            @foreach($carTypes ?? [] as $type)
                                <option value="{{ $type }}" {{ request('car_type') == $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Prix min -->
                    <div class="mb-3">
                        <label class="form-label">Prix minimum (DH)</label>
                        <input type="number" name="min_price" class="form-control" 
                               value="{{ request('min_price') }}" min="0">
                    </div>
                    
                    <!-- Prix max -->
                    <div class="mb-3">
                        <label class="form-label">Prix maximum (DH)</label>
                        <input type="number" name="max_price" class="form-control" 
                               value="{{ request('max_price') }}" min="0">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-search"></i> Appliquer
                    </button>
                    <a href="{{ route('cars.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-undo"></i> Réinitialiser
                    </a>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Liste des voitures -->
    <div class="col-md-9">
        <div class="row">
            @forelse($cars as $car)
                <div class="col-md-4 mb-4">
                    <div class="card car-card h-100 shadow">
                        <img src="{{ $car->image_url }}" class="card-img-top car-img" alt="{{ $car->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $car->name }}</h5>
                            <p class="card-text">
                                <i class="fas fa-car"></i> {{ $car->brand }} {{ $car->model }}<br>
                                <i class="fas fa-calendar"></i> {{ $car->year }}<br>
                                <i class="fas fa-tag"></i> {{ ucfirst($car->car_type) }}
                            </p>
                            <div class="text-center">
                                <span class="text-primary fw-bold fs-4">
                                    {{ number_format($car->daily_rent_price, 2) }} DH
                                </span>
                                <small>/jour</small>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-eye"></i> Voir détails
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Aucune voiture trouvée.
                    </div>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="mt-4">
            {{ $cars->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection