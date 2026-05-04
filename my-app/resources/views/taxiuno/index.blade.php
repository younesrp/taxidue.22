@extends('layouts.app')

@section('title', 'Taxi UNO - Votre taxi à Villerupt et Thionville')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/uno.css') }}">
<style>
    .hero { padding-top: 1rem; }
    
    /* Logo Taxi Uno: TAXI en noir, UNO en bleu */
    .header__logo-text { color: #000; }
    .header__logo-accent { color: #0066CC; }
    .footer__logo { color: #000; }
    .footer__logo-accent { color: #0066CC; }
    
    /* Dark mode pour le logo: TAXI en blanc */
    [data-theme="dark"] .header__logo-text,
    [data-theme="dark"] .footer__logo {
        color: #ffffff !important;
    }
    
    /* Icônes highlights en bleu */
    .hero__highlight-icon { color: #0066CC; }
    
    @media (max-width: 768px) {
        .hero__content .hero__image-wrapper { display: block !important; }
        .hero__illustration .hero__image-wrapper { display: none !important; }
    }
    @media (min-width: 769px) {
        .hero__content .hero__image-wrapper { display: none !important; }
        .hero__illustration .hero__image-wrapper { display: block !important; }
    }
</style>
@endsection

@section('content')
<header class="header">
    <div class="header__container">
        <div class="header__logo">
            <span class="header__logo-text">TAXI<span class="header__logo-accent">UNO</span></span>
        </div>
        <nav class="header__nav">
            <ul class="header__nav-list">
                <li class="header__nav-item"><a href="#accueil" class="header__nav-link">ACCUEIL</a></li>
                <li class="header__nav-item"><a href="#services" class="header__nav-link">NOS SERVICES</a></li>
                <li class="header__nav-item"><a href="#faq" class="header__nav-link">FAQ</a></li>
                <li class="header__nav-item"><a href="#contact" class="header__nav-link">CONTACT</a></li>
            </ul>
        </nav>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <button id="themeToggle" class="theme-toggle" aria-label="Changer le thème" title="Mode Sombre">
                <i class="fas fa-moon"></i>
            </button>
            <button class="header__cta btn btn--header" onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})">RÉSERVER</button>
        </div>
    </div>
</header>

<section id="accueil" class="hero">
    <div class="hero__container">
        <div class="hero__content">
            <div class="hero__image-wrapper" style="margin-bottom: 2rem; display: block;">
                <img src="{{ asset('image/image8.png') }}" alt="Taxi UNO" class="hero__image" style="display: block;">
            </div>
            
            <div class="hero__buttons">
                <button onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})" class="btn btn--hero btn--hero-primary">
                    <i class="fas fa-calendar-check" style="margin-right: 8px;"></i> RÉSERVER MAINTENANT
                </button>
                <a href="{{ route('estimation') }}" class="btn btn--hero btn--hero-secondary">
                    <i class="fas fa-calculator" style="margin-right: 8px;"></i> ESTIMER LE PRIX
                </a>
            </div>
            
            <div class="hero__highlights">
                <div class="hero__highlight">
                    <svg class="hero__highlight-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" fill="currentColor"/>
                    </svg>
                    <span class="hero__highlight-text">Plus de 100 clients satisfaits</span>
                </div>
                <div class="hero__highlight">
                    <svg class="hero__highlight-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/>
                    </svg>
                    <span class="hero__highlight-text">Noté 5 étoiles sur Google</span>
                </div>
                <div class="hero__highlight">
                    <svg class="hero__highlight-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z" fill="currentColor"/>
                    </svg>
                    <span class="hero__highlight-text">Chauffeur local, ponctuel & professionnel</span>
                </div>
            </div>
        </div>
        <div class="hero__illustration">
            <div class="hero__image-wrapper" style="display: none;">
                <img src="{{ asset('image/image8.png') }}" alt="Taxi UNO" class="hero__image" style="display: block;">
            </div>
        </div>
    </div>
</section>

<section class="intro">
    <div class="intro__container">
        <h2 class="intro__title">taxi à Villerupt ou Thionville</h2>
        <p class="intro__text">Un service professionnel, rapide et économique pour vos déplacements quotidiens ou vos trajets longue distance. Découvrez la différence avec Taxi UNO.</p>
        <h3 class="intro__subtitle">Un service local au cœur de la Moselle</h3>
        <p class="intro__description">Nous desservons Thionville, Villerupt et les communes environnantes, ainsi que les trajets intercommunaux, notamment vers le Luxembourg. Notre expertise locale garantit un service adapté à vos besoins spécifiques.</p>
    </div>
</section>

<section id="services" class="services">
    <div class="services__container">
        <h2 class="services__title">Nos services de taxi à Villerupt ou Thionville</h2>
        <div class="services__grid">
            <div class="service-card">
                <div class="service-card__icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/>
                    </svg>
                </div>
                <h3 class="service-card__title">Taxi Thionville gare SNCF</h3>
                <p class="service-card__description">Transport vers et depuis la gare SNCF de Thionville ou la gare du Luxembourg. Service ponctuel et fiable pour vos déplacements ferroviaires, avec prise en charge à l'heure.</p>
            </div>

            <div class="service-card">
                <div class="service-card__icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                        <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z" fill="currentColor"/>
                    </svg>
                </div>
                <h3 class="service-card__title">Taxi pas cher à Villerupt</h3>
                <p class="service-card__description">Tarifs transparents sans frais cachés pour vos trajets locaux ou longue distance. Service économique et de qualité, adapté à tous les budgets.</p>
            </div>

            <div class="service-card">
                <div class="service-card__icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                        <path d="M19.5 3.5L18 2l-1.5 1.5L15 2l-1.5 1.5L12 2l-1.5 1.5L9 2 7.5 3.5 6 2v14H3v3c0 1.66 1.34 3 3 3h12c1.66 0 3-1.34 3-3V2l-1.5 1.5zM19 19c0 .55-.45 1-1 1s-1-.45-1-1v-3H8V5h11v14z" fill="currentColor"/>
                    </svg>
                </div>
                <h3 class="service-card__title">Transport médical conventionné</h3>
                <p class="service-card__description">Transport pour vos rendez-vous médicaux, hôpitaux et cliniques. Prise en charge par la CPAM. Véhicules adaptés et chauffeurs formés aux besoins médicaux.</p>
            </div>

            <div class="service-card">
                <div class="service-card__icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                        <path d="M20.57 14.86L22 13.43 20.57 12 17 15.57 8.43 7 12 3.43 10.57 2 9.14 3.43 7.71 2 5.57 4.14 4.14 2.71 2.71 4.14l1.43 1.43L2 7.71l1.43 1.43L2 10.57 3.43 12 7 8.43 15.57 17 12 20.57 13.43 22l1.43-1.43L16.29 22l2.14-2.14 1.43 1.43 1.43-1.43-1.43-1.43L22 16.29l-1.43-1.43z" fill="currentColor"/>
                    </svg>
                </div>
                <h3 class="service-card__title">Transport longue distance</h3>
                <p class="service-card__description">Accompagnement pour vos trajets longue distance vers d'autres régions ou pays voisins. Idéal pour vos déplacements professionnels ou personnels, avec confort garanti.</p>
            </div>
        </div>
    </div>
</section>

<section class="mission">
    <div class="mission__container">
        <div class="mission__visual">
            <div class="mission__image">
                <img src="{{ asset('image/image3.png') }}" alt="Taxi Thionville" style="width:100%;max-width:400px;display:block;margin:auto;border-radius:12px;">
            </div>
            <div class="mission__text">TAXI UNO</div>
            <div class="mission__tagline">Votre trajet, notre mission.</div>
        </div>
        <div class="mission__content">
            <h2 class="mission__title">Taxi Thionville : Votre trajet, notre mission.</h2>
            <p class="mission__text-content">Disponible 24h/24 et 7j/7, notre service de taxi à Thionville, Villerupt, Longwy et Luxembourg vous garantit un transport ponctuel, confortable et sécurisé.</p>
            <p class="mission__text-content">Nous mettons un point d'honneur à respecter vos horaires et à vous offrir une expérience de transport agréable. Votre satisfaction est notre priorité.</p>
        </div>
    </div>
</section>

@include('components.news-carouseluno')

<section id="reservation" class="booking">
    <div class="booking__container">
        <div class="booking__contact">
            <h2 class="booking__title">Réserver ou poser une question</h2>
            <p class="booking__intro">Vous avez un besoin spécifique ou urgent ? Contactez-nous :</p>
            <div class="booking__contact-info">
                <div class="booking__contact-item">
                    <svg class="booking__contact-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" fill="currentColor"/>
                    </svg>
                    <span class="booking__contact-text">Téléphone : +33 7 58 04 05 94</span>
                </div>
                <div class="booking__contact-item">
                    <svg class="booking__contact-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" fill="currentColor"/>
                    </svg>
                    <span class="booking__contact-text">Email : contact@taxiuno.fr</span>
                </div>
            </div>
        </div>
        <div class="booking__form-wrapper">
            <h2 class="booking__form-title">Réserver un taxi en ligne</h2>
            
            @if(session('success'))
            <div class="booking-form__success" style="display: block;">
                <p>{{ session('success') }}</p>
            </div>
            @endif

            <form class="booking-form" action="{{ route('taxiuno.reservations.store') }}" method="POST">
                @csrf
                <div class="booking-form__row">
                    <div class="booking-form__group">
                        <label for="name" class="booking-form__label">Nom et prénom *</label>
                        <input type="text" id="name" name="name" class="booking-form__input @error('name') booking-form__input--error @enderror" value="{{ old('name') }}" required placeholder="Votre nom complet">
                        @error('name')
                        <span class="booking-form__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="booking-form__group">
                        <label for="phone" class="booking-form__label">Téléphone *</label>
                        <input type="tel" id="phone" name="phone" class="booking-form__input @error('phone') booking-form__input--error @enderror" value="{{ old('phone') }}" required placeholder="+33 7 58 04 05 94">
                        @error('phone')
                        <span class="booking-form__error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="booking-form__row">
                    <div class="booking-form__group">
                        <label for="pickup" class="booking-form__label">Adresse de départ *</label>
                        <input type="text" id="pickup" name="pickup" class="booking-form__input @error('pickup') booking-form__input--error @enderror" value="{{ old('pickup') }}" required placeholder="Adresse de prise en charge">
                        @error('pickup')
                        <span class="booking-form__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="booking-form__group">
                        <label for="destination" class="booking-form__label">Adresse de destination *</label>
                        <input type="text" id="destination" name="destination" class="booking-form__input @error('destination') booking-form__input--error @enderror" value="{{ old('destination') }}" required placeholder="Adresse de destination">
                        @error('destination')
                        <span class="booking-form__error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="booking-form__row">
                    <div class="booking-form__group">
                        <label for="datetime" class="booking-form__label">Date et heure de prise en charge *</label>
                        <input type="datetime-local" id="datetime" name="datetime" class="booking-form__input @error('datetime') booking-form__input--error @enderror" value="{{ old('datetime') }}" required>
                        @error('datetime')
                        <span class="booking-form__error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="booking-form__row">
                    <div class="booking-form__group booking-form__group--full">
                        <label for="message" class="booking-form__label">Message (optionnel)</label>
                        <textarea id="message" name="message" class="booking-form__input booking-form__input--textarea" rows="4" placeholder="Informations complémentaires (bagages, besoins médicaux, etc.)">{{ old('message') }}</textarea>
                    </div>
                </div>

                <div class="booking-form__actions">
                    <button type="submit" class="btn btn--primary btn--large">ENVOYER MA DEMANDE</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section id="faq" class="faq">
    <div class="faq__container">
        <h2 class="faq__title anim-fade-up">Questions fréquentes (FAQ)</h2>
        <div class="faq__grid">
            <div class="faq__item anim-pop-in" style="animation-delay: 0.1s;">
                <div class="faq__image-container">
                    <img src="{{ asset('image/image3.png') }}" alt="Taxi Thionville" class="faq__img">
                </div>
                <h3 class="faq__question">Proposez-vous des trajets vers l'aéroport de Luxembourg ?</h3>
                <p class="faq__answer">Oui, nous proposons des trajets vers l'aéroport de Luxembourg 24h/24 et 7j/7. Nous desservons également d'autres aéroports comme Metz-Nancy, Paris CDG, Paris Orly, et Brussels South Charleroi.</p>
            </div>

            <div class="faq__item anim-pop-in" style="animation-delay: 0.2s;">
                <div class="faq__image-container">
                    <img src="{{ asset('image/image4.png') }}" alt="VSL" class="faq__img">
                </div>
                <h3 class="faq__question">Vous cherchez un VSL à Thionville ou dans la région ?</h3>
                <p class="faq__answer">Oui, nous proposons des services de VSL (Véhicule Sanitaire Léger) à Thionville et dans toute la région. Nos véhicules sont adaptés pour le transport médical et conventionnés avec la CPAM.</p>
            </div>

            <div class="faq__item anim-pop-in" style="animation-delay: 0.3s;">
                <div class="faq__image-container">
                    <img src="{{ asset('image/image5.png') }}" alt="Réservation" class="faq__img">
                </div>
                <h3 class="faq__question">Peut-on réserver un taxi à l'avance ?</h3>
                <p class="faq__answer">Absolument ! Nous recommandons même de réserver à l'avance, surtout pour les trajets vers les aéroports, gares ou rendez-vous importants.</p>
            </div>

            <div class="faq__item anim-pop-in" style="animation-delay: 0.4s;">
                <div class="faq__image-container">
                    <img src="{{ asset('image/image7.png') }}" alt="Horaires" class="faq__img">
                </div>
                <h3 class="faq__question">Quels sont vos horaires de service ?</h3>
                <p class="faq__answer">Nous sommes disponibles 24h/24 et 7j/7, y compris les jours fériés. Notre service est toujours opérationnel pour répondre à vos besoins de transport.</p>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer__container">
        <div class="footer__content">
            <div class="footer__section">
                <h3 class="footer__logo">TAXI <span class="footer__logo-accent">UNO</span></h3>
                <p class="footer__text">Taxi Thionville - Service 24h/24 avec Taxi Uno</p>
                <p class="footer__text">Disponible à Thionville, Villerupt, Longwy et environs.</p>
                <div class="footer__contact">
                    <p class="footer__text">Téléphone : +33 7 58 04 05 94</p>
                    <p class="footer__text">Email : contact@taxiuno.fr</p>
                </div>
                <!-- Social Icons -->
                <div class="footer__social" style="margin-top: 1.5rem; display: flex; gap: 1rem; align-items: center;">
                    <a href="https://www.facebook.com/taxithionville" target="_blank" aria-label="Facebook" style="color: white; font-size: 1.5rem; transition: color 0.3s;" onmouseover="this.style.color='#3182ce'" onmouseout="this.style.color='white'"><i class="fab fa-facebook"></i></a>
                    <a href="https://www.instagram.com/taxithionville/" target="_blank" aria-label="Instagram" style="color: white; font-size: 1.5rem; transition: color 0.3s;" onmouseover="this.style.color='#3182ce'" onmouseout="this.style.color='white'"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.snapchat.com/add/taxi.uno?share_id=xrcJqnV1nJI&locale=fr-FR" target="_blank" aria-label="Snapchat" style="color: white; font-size: 1.5rem; transition: color 0.3s;" onmouseover="this.style.color='#3182ce'" onmouseout="this.style.color='white'"><i class="fab fa-snapchat-ghost"></i></a>
                    <a href="https://tiktok.com/@taxithionville" target="_blank" aria-label="TikTok" style="color: white; font-size: 1.5rem; transition: color 0.3s;" onmouseover="this.style.color='#3182ce'" onmouseout="this.style.color='white'"><i class="fab fa-tiktok"></i></a>
                    <a href="https://www.youtube.com/@taxithionville/featured" target="_blank" aria-label="YouTube" style="color: white; font-size: 1.5rem; transition: color 0.3s;" onmouseover="this.style.color='#3182ce'" onmouseout="this.style.color='white'"><i class="fab fa-youtube"></i></a>
                    <a href="https://wa.me/33758040594" target="_blank" aria-label="WhatsApp" style="color: white; font-size: 1.5rem; transition: color 0.3s;" onmouseover="this.style.color='#3182ce'" onmouseout="this.style.color='white'"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer__section">
                <h4 class="footer__subtitle">Taxi Uno - Votre confort est notre priorité.</h4>
                <nav class="footer__nav">
                    <a href="#accueil" class="footer__nav-link">Accueil</a>
                    <a href="#services" class="footer__nav-link">Nos Services</a>
                    <a href="#reservation" class="footer__nav-link">Réserver</a>
                    <a href="{{ route('estimation') }}" class="footer__nav-link">Estimation</a>
                    <a href="{{ route('mentions-legales') }}" class="footer__nav-link">Mentions Légales</a>
                </nav>
            </div>
        </div>
        <div class="footer__copyright">
            <p>&copy; 2024 Taxi UNO. Tous droits réservés.</p>
        </div>
    </div>
    <a href="https://wa.me/33758040594" class="whatsapp-float" aria-label="Contactez-nous sur WhatsApp" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
  <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
</svg>
    </a>
</footer>
<!-- Bottom Mobile Action Bar -->
<div class="mobile-action-bar">
    <a href="https://wa.me/33758040594" class="mobile-action-btn mobile-action-btn--whatsapp" target="_blank">
        <i class="fab fa-whatsapp"></i><br>
        <span>WhatsApp</span>
    </a>
    <a href="tel:+33758040594" class="mobile-action-btn mobile-action-btn--call">
        <i class="fas fa-phone-alt"></i><br>
        <span>Appeler</span>
    </a>
    <button onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})" class="mobile-action-btn mobile-action-btn--book">
        <i class="fas fa-taxi"></i><br>
        <span>Réserver</span>
    </button>
</div>
@endsection
