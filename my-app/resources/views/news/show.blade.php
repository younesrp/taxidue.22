@extends('layouts.app')

@section('title', $newsItem->title . ' - Taxi DUE')

@section('styles')
<style>
    .news-detail-header {
        position: relative;
        padding-top: 120px;
        padding-bottom: 60px;
        background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
        color: white;
        text-align: center;
    }
    .news-detail-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 50px;
        background: linear-gradient(to bottom right, transparent 49%, #f8fafc 50%);
    }
    .news-detail-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 1rem;
        line-height: 1.2;
    }
    .news-detail-meta {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        color: #cbd5e0;
        font-size: 1.1rem;
    }
    .news-detail-meta svg {
        margin-right: 5px;
        vertical-align: middle;
    }
    .news-detail-content {
        max-width: 800px;
        margin: 0 auto;
        padding: 4rem 2rem;
        background: #f8fafc;
    }
    .news-detail-image {
        width: 100%;
        height: auto;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        margin-top: -80px;
        position: relative;
        z-index: 10;
        margin-bottom: 3rem;
        object-fit: cover;
        max-height: 500px;
    }
    .news-body {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #4a5568;
    }
    .news-body p {
        margin-bottom: 1.5rem;
    }
    .back-link {
        display: inline-flex;
        align-items: center;
        margin-top: 3rem;
        color: #DC143C;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .back-link svg {
        margin-right: 8px;
        transition: transform 0.3s ease;
    }
    .back-link:hover {
        color: #b01030;
    }
    .back-link:hover svg {
        transform: translateX(-5px);
    }
</style>
@endsection

@section('content')
<header class="header" style="background: rgba(26, 32, 44, 0.95); backdrop-filter: blur(10px);">
    <div class="header__container">
        <div class="header__logo">
            <a href="{{ url('/') }}" style="text-decoration:none;">
                <span class="header__logo-text">TAXI<span class="header__logo-accent">DUE</span></span>
            </a>
        </div>
        <nav class="header__nav">
            <ul class="header__nav-list">
                <li class="header__nav-item"><a href="{{ url('/') }}" class="header__nav-link">ACCUEIL</a></li>
                <li class="header__nav-item"><a href="{{ url('/#services') }}" class="header__nav-link">NOS SERVICES</a></li>
                <li class="header__nav-item"><a href="{{ url('/#contact') }}" class="header__nav-link">CONTACT</a></li>
            </ul>
        </nav>
        <button class="header__cta btn btn--header" onclick="window.location.href='{{ url('/#reservation') }}'">RÉSERVER</button>
    </div>
</header>

<div class="news-detail-header">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="news-detail-title">{{ $newsItem->title }}</h1>
        <div class="news-detail-meta">
            <span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                Publié le {{ $newsItem->created_at->format('d/m/Y') }}
            </span>
        </div>
    </div>
</div>

<main class="news-detail-content">
    @if($newsItem->image)
        <img src="{{ asset('storage/' . $newsItem->image) }}" alt="{{ $newsItem->title }}" class="news-detail-image">
    @endif
    
    <div class="news-body">
        {!! nl2br(e($newsItem->content)) !!}
    </div>
    
    <a href="{{ url('/') }}" class="back-link">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Retour à l'accueil
    </a>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer__container">
        <div class="footer__content">
            <div class="footer__section">
                <h3 class="footer__logo">TAXI <span class="footer__logo-accent">DUE</span></h3>
                <p class="footer__text">Taxi Thionville - Service 24h/24 avec Taxi Due</p>
                <div class="footer__contact">
                    <p class="footer__text">Téléphone : +33 7 58 04 05 94</p>
                    <p class="footer__text">Email : contact@taxidue.fr</p>
                </div>
            </div>
        </div>
        <div class="footer__copyright">
            <p>&copy; 2024 Taxi DUE. Tous droits réservés.</p>
        </div>
    </div>
</footer>
@endsection
