@extends('layouts.app')

@section('title', 'Estimer ma course - Taxi DUE')

@section('content')
<!-- Header -->
<header class="header">
    <div class="header__container">
        <div class="header__logo">
            <a href="{{ route('home') }}">
                <span class="header__logo-text">TAXI<span class="header__logo-accent">DUE</span></span>
            </a>
        </div>
        <nav class="header__nav">
            <ul class="header__nav-list">
                <li class="header__nav-item"><a href="{{ route('home') }}#accueil" class="header__nav-link">ACCUEIL</a></li>
                <li class="header__nav-item"><a href="{{ route('home') }}#services" class="header__nav-link">NOS SERVICES</a></li>
                <li class="header__nav-item"><a href="{{ route('home') }}#reservation" class="header__nav-link">RÉSERVER</a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- Estimation Section -->
<section class="estimation">
    <div class="estimation__container">
        <h1 class="estimation__title">Estimer ma course</h1>
        <p class="estimation__subtitle">Remplissez les informations ci-dessous pour obtenir une estimation du prix de votre trajet</p>
        
        <form class="estimation-form" id="estimationForm">
            <div class="estimation-form__group">
                <label for="departure" class="estimation-form__label">Adresse de départ *</label>
                <input type="text" id="departure" name="departure" class="estimation-form__input" required placeholder="Ex: 10 Rue de la Gare, Villerupt">
                <span class="estimation-form__error" id="departureError"></span>
            </div>

            <div class="estimation-form__group">
                <label for="destination" class="estimation-form__label">Adresse de destination *</label>
                <input type="text" id="destination" name="destination" class="estimation-form__input" required placeholder="Ex: Aéroport de Luxembourg">
                <span class="estimation-form__error" id="destinationError"></span>
            </div>

            <div class="estimation-form__actions">
                <button type="submit" class="btn btn--primary btn--large">ESTIMER MA COURSE</button>
            </div>

            <div class="estimation-form__result" id="estimationResult" style="display: none;">
                <div class="estimation-result">
                    <h3 class="estimation-result__title">Estimation de votre course</h3>
                    <p class="estimation-result__text">Pour obtenir une estimation précise, veuillez nous contacter directement au <strong>+33 7 58 04 05 94</strong> ou via WhatsApp.</p>
                    <p class="estimation-result__note">Note: Les tarifs peuvent varier selon la distance, l'heure, et les conditions de circulation.</p>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="footer__container">
        <div class="footer__content">
            <div class="footer__section">
                <h3 class="footer__logo">TAXI <span class="footer__logo-accent">DUE</span></h3>
                <p class="footer__text">Taxi Thionville - Service 24h/24 avec Taxi Due</p>
                <p class="footer__text">Disponible à Thionville, Villerupt, Longwy et environs.</p>
                <div class="footer__contact">
                    <p class="footer__text">Téléphone : +33 7 58 04 05 94</p>
                    <p class="footer__text">Email : contact@taxidue.fr</p>
                </div>
            </div>
            <div class="footer__section">
                <h4 class="footer__subtitle">Taxi Due - Votre confort est notre priorité.</h4>
                <nav class="footer__nav">
                    <a href="{{ route('home') }}#accueil" class="footer__nav-link">Accueil</a>
                    <a href="{{ route('home') }}#services" class="footer__nav-link">Nos Services</a>
                    <a href="{{ route('home') }}#reservation" class="footer__nav-link">Réserver</a>
                </nav>
            </div>
        </div>
        <div class="footer__copyright">
            <p>&copy; 2024 Taxi DUE. Tous droits réservés.</p>
        </div>
    </div>
    <a href="https://wa.me/33758040594" class="whatsapp-float" aria-label="Contactez-nous sur WhatsApp" target="_blank">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-1.012-2.03-1.238-.272-.212-.47-.354-.67.267-.197.621-.767 1.008-1.38 1.21-.576.189-1.096.127-1.51-.064-.31-.146-.53-.34-.735-.586-.412-.448-.99-1.108-1.465-1.78-.48-.68-.85-1.232-1.19-1.935-.26-.68-.174-1.31.09-1.91.212-.48.47-.93.785-1.33.13-.2.26-.4.39-.6.2-.3.12-.54-.09-.84-.21-.3-1.48-1.82-2.03-2.5-.53-.67-1.11-.99-1.51-1.12-.4-.13-.7-.16-1-.05-.3.1-.63.3-.9.6-.27.3-1.05 1.02-1.05 2.49s1.05 2.89 1.2 3.09c.15.2 2.1 3.2 5.09 4.49.71.3 1.27.48 1.7.62.73.23 1.39.2 1.91.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.17-1.43-.08-.13-.27-.21-.57-.35z"/>
        </svg>
    </a>
</footer>

@section('scripts')
<script src="{{ asset('js/estimation.js') }}"></script>
@endsection
@endsection
