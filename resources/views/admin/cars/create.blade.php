@extends('layouts.admin')

@section('title', 'Ajouter une voiture')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Ajouter une nouvelle voiture</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nom de la voiture <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name') }}" placeholder="Ex: SUV Familial" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="brand" class="form-label">Marque <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('brand') is-invalid @enderror" 
                           id="brand" name="brand" value="{{ old('brand') }}" placeholder="Ex: Renault, BMW, Dacia" required>
                    @error('brand')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="model" class="form-label">Modèle <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('model') is-invalid @enderror" 
                           id="model" name="model" value="{{ old('model') }}" placeholder="Ex: Duster, Megane, X5" required>
                    @error('model')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="year" class="form-label">Année <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('year') is-invalid @enderror" 
                           id="year" name="year" value="{{ old('year', date('Y')) }}" min="2000" max="{{ date('Y')+1 }}" required>
                    @error('year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="car_type" class="form-label">Type de voiture <span class="text-danger">*</span></label>
                    <select class="form-select @error('car_type') is-invalid @enderror" 
                            id="car_type" name="car_type" required>
                        <option value="">Sélectionner un type</option>
                        <option value="suv" {{ old('car_type') == 'suv' ? 'selected' : '' }}>🚙 SUV</option>
                        <option value="berline" {{ old('car_type') == 'berline' ? 'selected' : '' }}>🚗 Berline</option>
                        <option value="compact" {{ old('car_type') == 'compact' ? 'selected' : '' }}>🚘 Compacte</option>
                        <option value="cabriolet" {{ old('car_type') == 'cabriolet' ? 'selected' : '' }}>🛺 Cabriolet</option>
                    </select>
                    @error('car_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="daily_rent_price" class="form-label">Prix par jour (DH) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control @error('daily_rent_price') is-invalid @enderror" 
                           id="daily_rent_price" name="daily_rent_price" value="{{ old('daily_rent_price') }}" 
                           placeholder="Ex: 450" min="0" required>
                    @error('daily_rent_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="4" 
                              placeholder="Décrivez la voiture (équipements, options, etc.)">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="image" class="form-label">Image de la voiture</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                           id="image" name="image" accept="image/jpeg,image/png,image/jpg">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Formats acceptés: JPG, PNG (max 2MB). 
                        Laissez vide pour utiliser l'image par défaut.
                    </small>
                </div>
                
                <div class="col-md-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="is_available" 
                               name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_available">
                            <i class="fas fa-check-circle text-success"></i> Disponible immédiatement
                        </label>
                    </div>
                </div>
            </div>
            
            <hr>
            
            <div class="text-end">
                <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer la voiture
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Aperçu de l'image avant upload
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                // Vous pouvez ajouter un aperçu ici si vous voulez
                console.log('Image sélectionnée:', file.name);
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
@endsection