<footer class="bg-dark text-white mt-5 py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><i class="fas fa-car"></i> LocationVoitures</h5>
                <p>Votre partenaire de confiance pour la location de véhicules au Maroc.</p>
            </div>
            <div class="col-md-4">
                <h5>Liens utiles</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('cars.index') }}" class="text-white-50 text-decoration-none">Nos voitures</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Conditions générales</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Contact</h5>
                <p><i class="fas fa-phone"></i> +212 5XX XXX XXX</p>
                <p><i class="fas fa-envelope"></i> contact@locationvoitures.ma</p>
            </div>
        </div>
        <hr class="bg-light">
        <div class="text-center">
            <small>&copy; {{ date('Y') }} LocationVoitures - Tous droits réservés</small>
        </div>
    </div>
</footer>