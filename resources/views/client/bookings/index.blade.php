@extends('layouts.app')

@section('title', 'Mes Réservations')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-calendar-check"></i> Mes réservations</h4>
            </div>
            <div class="card-body">
                @php
                    $bookings = Auth::user()->bookings()->with('car')->latest()->get();
                @endphp
                
                @if($bookings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Voiture</th>
                                    <th>Date de début</th>
                                    <th>Date de fin</th>
                                    <th>Nombre de jours</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookings as $booking)
                                    <tr>
                                        <td>{{ $booking->id }}</td>
                                        <td>
                                            <strong>{{ $booking->car->name }}</strong><br>
                                            <small>{{ $booking->car->brand }} {{ $booking->car->model }}</small>
                                        </td>
                                        <td>{{ $booking->start_date->format('d/m/Y') }}</td>
                                        <td>{{ $booking->end_date->format('d/m/Y') }}</td>
                                        <td>{{ $booking->days_count }} jours</td>
                                        <td class="fw-bold">{{ number_format($booking->total_price, 2) }} DH</td>
                                        <td>
                                            @if($booking->status == 'confirmed')
                                                <span class="badge bg-success">Confirmée</span>
                                            @elseif($booking->status == 'cancelled')
                                                <span class="badge bg-danger">Annulée</span>
                                            @elseif($booking->status == 'completed')
                                                <span class="badge bg-info">Terminée</span>
                                            @else
                                                <span class="badge bg-warning">En attente</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('bookings.confirmation', $booking) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            @if($booking->status == 'confirmed')
                                                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Annuler cette réservation ?')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Vous n'avez pas encore de réservations.
                        <br>
                        <a href="{{ route('cars.index') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-search"></i> Réserver une voiture
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection