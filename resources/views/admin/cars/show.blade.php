@extends('layouts.admin')

@section('title', $car->name)

@section('content')
<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0"><i class="fas fa-car"></i> Détails de la voiture</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-5">
                <div class="text-center">
                    <img src="{{ $car->image_url }}" class="img-fluid rounded shadow" alt="{{ $car->name }}" style="max-height: 300px; width: 100%; object-fit: cover;">
                </div>
            </div>
            <div class="col-md-7">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 35%; background-color: #f8f9fa;">ID</th>
                            <td><strong>#{{ $car->id }}</strong></td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Nom</th>
                            <td><span class="fs-5">{{ $car->name }}</span></td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Marque</th>
                            <td>{{ $car->brand }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Modèle</th>
                            <td>{{ $car->model }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Année</th>
                            <td>{{ $car->year }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Type</th>
                            <td>
                                <span class="badge bg-secondary">
                                    @if($car->car_type == 'suv') 🚙 SUV
                                    @elseif($car->car_type == 'berline') 🚗 Berline
                                    @elseif($car->car_type == 'compact') 🚘 Compacte
                                    @else 🛺 Cabriolet
                                    @endif
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Prix par jour</th>
                            <td class="fw-bold text-primary fs-4">{{ number_format($car->daily_rent_price, 2) }} DH</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Statut</th>
                            <td>
                                @if($car->is_available)
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Disponible</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> Indisponible</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Description</th>
                            <td>{{ $car->description ?? 'Aucune description disponible' }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Date d'ajout</th>
                            <td>{{ $car->created_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Dernière modification</th>
                            <td>{{ $car->updated_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                    </table>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer la voiture <strong>{{ $car->name }}</strong> ?
                <br>
                <span class="text-danger">
                    <i class="fas fa-exclamation-triangle"></i> Cette action est irréversible !
                </span>
                <br><br>
                <small>Toutes les réservations associées seront également supprimées.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form action="{{ route('admin.cars.destroy', $car) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Supprimer définitivement
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table th {
        background-color: #f8f9fa;
    }
</style>
@endpush
@endsection