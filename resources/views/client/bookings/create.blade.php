@extends('layouts.app')

@section('title', 'Réserver - ' . $car->name)

@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card shadow">
            <img src="{{ $car->image_url }}" class="card-img-top" alt="{{ $car->name }}">
            <div class="card-body">
                <h3>{{ $car->name }}</h3>
                <p class="text-muted">{{ $car->brand }} {{ $car->model }} ({{ $car->year }})</p>
                <hr>
                <h4 class="text-primary">{{ number_format($car->daily_rent_price, 2) }} DH <small>/jour</small></h4>
            </div>
       