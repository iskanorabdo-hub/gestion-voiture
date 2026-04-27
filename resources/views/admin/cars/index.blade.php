@extends('layouts.admin')

@section('title', 'Gestion des Voitures')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-car"></i> Gestion des voitures</h2>
    <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter une voiture
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow">
    <div class="card-header bg-white">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">Liste des voitures</h5>
            </div>
            <div class="col-md-6">
                <form method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" 
                           placeholder="Rechercher..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Marque/Modèle</th>
                        <th>Année</th>
                        <th>Type</th>
                        <th>Prix/jour</th>
                        <th>Disponible</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cars as $car)
                    <tr>
                        <td>{{ $car->id }}</td>
                        <td>
                            <img src="{{ $car->image_url }}" width="50" height="50" style="object-fit: cover; border-radius: 8px;">
                        </td>
                        <td>
                            <strong>{{ $car->name }}</strong>
                        </td>
                        <td>
                            {{ $car->brand }}<br>
                            <small class="text-muted">{{ $car->model }}</small>
                        </td>
                        <td>{{ $car->year }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                @if($car->car_type == 'suv') SUV
                                @elseif($car->car_type == 'berline') Berline
                                @elseif($car->car_type == 'compact') Compacte
                                @else Cabriolet
                                @endif
                            </span>
                        </td>
                        <td class="fw-bold text-primary">{{ number_format($car->daily_rent_price, 2) }} DH</td>
                        <td>
                            @if($car->is_available)
                                <span class="badge bg-success"><i class="fas fa-check"></i> Disponible</span>
                            @else
                                <span class="badge bg-danger"><i class="fas fa-times"></i> Indisponible</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.cars.show', $car) }}" class="btn btn-sm btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" title="Supprimer"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal{{ $car->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>

                            <!-- Modal Suppression -->
                            <div class="modal fade" id="deleteModal{{ $car->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Confirmer la suppression</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Êtes-vous sûr de vouloir supprimer la voiture <strong>{{ $car->name }}</strong> ?
                                            <br>
                                            <span class="text-danger">Cette action est irréversible !</span>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-car fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted">Aucune voiture trouvée.</p>
                            <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Ajouter une voiture
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $cars->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection