@extends('layouts.admin')

@section('title', 'Modifier - ' . $car->name)

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h4 class="mb-0"><i class="fas fa-edit"></i> Modifier la voiture</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nom de la voiture <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $car->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="brand" class="form-label">Marque <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('brand') is-invalid @enderror" 
                           id="brand" name="brand" value="{{ old('brand', $car->brand) }}" required>
                    @error('brand')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="model" class="form-label">Modèle <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('model') is-invalid @enderror" 
                           id="model" name="model" value="{{ old('model', $car->model) }}" required>
                    @error('model')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="year" class="form-label">Année <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('year') is-invalid @enderror" 
                           id="year" name="year" value="{{ old('year', $car->year) }}" min="2000" max="{{ date('Y')+1 }}" required>
                    @error('year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="car_type" class="form-label">Type de voiture <span class="text-danger">*</span></label>
                    <select class="form-select @error('car_type') is-invalid @enderror" 
                            id="car_type" name="car_type" required>
                        <option value="">Sélectionner un type</option>
                        <option value="suv" {{ old('car_type', $car->car_type) == 'suv' ? 'selected' : '' }}>🚙 SUV</option>
                        <option value="berline" {{ old('car_type', $car->car_type) == 'berline' ? 'selected' : '' }}>🚗 Berline</option>
                        <option value="compact" {{ old('car_type', $car->car_type) == 'compact' ? 'selected' : '' }}>🚘 Compacte</option>
                        <option value="cabriolet" {{ old('car_type', $car->car_type) == 'cabriolet' ? 'selected' : '' }}>🛺 Cabriolet</option>
                    </select>
                    @error('car_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="daily_rent_price" class="form-label">Prix par jour (DH) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control @error('daily_rent_price') is-invalid @enderror" 
                           id="daily_rent_price" name="daily_rent_price" value="{{ old('daily_rent_price', $car->daily_rent_price) }}" required>
                    @error('daily_rent_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="4">{{ old('description', $car->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-12 mb-3">
                    @if($car->image)
                        <div class="mb-3">
                            <label class="form-label">Image actuelle :</label><br>
                            <img src="{{ $car->image_url }}" width="150" height="100" style="object-fit: cover; border-radius: 8px;">
                        </div>
                    @endif
                    <label for="image" class="form-label">Nouvelle image (optionnel)</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                           id="image" name="image" accept="image/jpeg,image/png,image/jpg">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Laissez vide pour garder l'image actuelle.</small>
                </div>
                
                <div class="col-md-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="is_available" 
                               name="is_available" value="1" {{ old('is_available', $car->is_available) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_available">
                            <i class="fas fa-check-circle text-success"></i> Disponible
                        </label>
                    </div>
                </div>
            </div>
            
            <hr>
            
            <div class="text-end">
                <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection