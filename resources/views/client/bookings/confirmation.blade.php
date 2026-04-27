@extends('layouts.app')

@section('title', 'Confirmation de réservation')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-success">
            <div class="card-header bg-success text-white text-center py-4">
                <i class="fas fa-check-circle fa-4x"></i>
                <h2 class="mb-0 mt-2">Réservation confirmée !</h2>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h4>Merci <strong>{{ Auth::user()->name }}</strong> !</h4>
                    <p class="text-muted">Votre réservation a été enregistrée avec succès.</p>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">
                                    <i class="fas fa-car"></i> Informations de la voiture
                                </h5>
                                <hr>
                                <p>
                                    <strong>{{ $booking->car->name }}</strong><br>
                                    {{ $booking->car->brand }} {{ $booking->car->model }}<br>
                                    Année: {{ $booking->car->year }}<br>
                                    Type: 
                                    @if($booking->car->car_type == 'suv') SUV
                                    @elseif($booking->car->car_type == 'berline') Berline
                                    @elseif($booking->car->car_type == 'compact') Compacte
                                    @else Cabriolet
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">
                                    <i class="fas fa-calendar-check"></i> Détails de la réservation
                                </h5>
                                <hr>
                                <p>
                                    <strong>Référence :</strong> #{{ $booking->id }}<br>
                                    <strong>Date de réservation :</strong> {{ $booking->created_at->format('d/m/Y H:i') }}<br>
                                    <strong>Du :</strong> {{ \Carbon\Carbon::parse($booking->start_date)->format('d/m/Y') }}<br>
                                    <strong>Au :</strong> {{ \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') }}<br>
                                    <strong>Durée :</strong> {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) }} jours<br>
                                    <strong class="text-success fs-4">Total : {{ number_format($booking->total_price, 2) }} DH</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="alert alert-info text-center">
                    <i class="fas fa-envelope"></i> 
                    Un email de confirmation a été envoyé à <strong>{{ Auth::user()->email }}</strong>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i>
                    <strong>Informations importantes :</strong>
                    <ul class="mb-0 mt-2">
                        <li>Présentez-vous à l'agence 30 minutes avant l'heure de retrait</li>
                        <li>Munissez-vous de votre permis de conduire et de votre carte d'identité</li>
                        <li>Le véhicule doit être rendu avec le plein de carburant</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Retour à l'accueil
                    </a>
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-calendar-check"></i> Voir mes réservations
                    </a>
                    <button onclick="window.print();" class="btn btn-secondary">
                        <i class="fas fa-print"></i> Imprimer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media print {
        .navbar, footer, .btn, .alert-warning {
            display: none !important;
        }
        .card {
            border: none !important;
        }
    }
</style>
@endpush
@endsection