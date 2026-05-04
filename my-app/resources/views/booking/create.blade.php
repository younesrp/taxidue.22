@extends('layouts.app')

@section('title', 'Réserver une Course')

@section('content')
<div style="min-height: 100vh; background: #f8f9fa; padding: 2rem 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
        <h1 style="text-align: center; color: #DC143C; font-size: 2.5rem; margin-bottom: 2rem;">
            Réserver une Course
        </h1>

        <form action="{{ route('booking.store') }}" method="POST" id="booking-form">
            @csrf
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 2rem; margin-bottom: 2rem;">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Nom</label>
                        <input type="text" name="client_name" required 
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px;">
                    </div>
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Email</label>
                        <input type="email" name="client_email" required placeholder="votre@email.com"
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px;">
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Téléphone</label>
                    <input type="tel" name="client_phone" required placeholder="+33612345678"
                           style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px;">
                </div>

                <div id="map" style="height: 400px; border-radius: 8px; margin-bottom: 2rem;"></div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">
                            <i class="fas fa-map-marker-alt" style="color: #28a745;"></i> Départ (auto-détecté)
                        </label>
                        <input type="text" id="pickup-address" name="pickup_address" readonly required
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px; background: #f8f9fa;">
                        <input type="hidden" name="pickup_lat" id="pickup-lat">
                        <input type="hidden" name="pickup_lng" id="pickup-lng">
                    </div>
                    <div style="position: relative;">
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">
                            <i class="fas fa-flag-checkered" style="color: #DC143C;"></i> Destination
                        </label>
                        <input type="text" id="dest-search" placeholder="Rechercher..." required
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px;">
                        <input type="hidden" name="dest_address" id="dest-address">
                        <input type="hidden" name="dest_lat" id="dest-lat">
                        <input type="hidden" name="dest_lng" id="dest-lng">
                        <div id="search-results" style="position: absolute; z-index: 1000; background: white; border: 1px solid #ddd; border-radius: 8px; max-height: 300px; overflow-y: auto; width: 100%; display: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"></div>
                    </div>
                </div>

                <div id="result" style="display: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 12px; text-align: center; margin-bottom: 2rem;">
                    <h3 style="margin: 0 0 1rem 0;">Estimation</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; max-width: 600px; margin: 0 auto;">
                        <div>
                            <div style="font-size: 0.9rem; opacity: 0.9;">Distance</div>
                            <div style="font-size: 2rem; font-weight: bold;"><span id="distance">0</span> km</div>
                        </div>
                        <div>
                            <div style="font-size: 0.9rem; opacity: 0.9;">Prix estimé</div>
                            <div style="font-size: 2rem; font-weight: bold;"><span id="price">0</span> €</div>
                        </div>
                    </div>
                </div>

                <button type="submit" style="width: 100%; background: #DC143C; color: white; border: none; padding: 1rem; border-radius: 8px; font-size: 1.2rem; font-weight: bold; cursor: pointer;">
                    CONFIRMER LA RÉSERVATION
                </button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map, pickupMarker, destMarker, routeLine;
let pickupCoords = null, destCoords = null;
let searchTimeout;

map = L.map('map').setView([49.3586, 6.1686], 12);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

const pickupIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    shadowSize: [41, 41]
});

const destIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    shadowSize: [41, 41]
});

// Auto-detect pickup
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(position) {
        pickupCoords = {lat: position.coords.latitude, lng: position.coords.longitude};
        pickupMarker = L.marker([pickupCoords.lat, pickupCoords.lng], {icon: pickupIcon, draggable: false}).addTo(map).bindPopup('Départ').openPopup();
        map.setView([pickupCoords.lat, pickupCoords.lng], 13);
        
        document.getElementById('pickup-lat').value = pickupCoords.lat;
        document.getElementById('pickup-lng').value = pickupCoords.lng;
        
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pickupCoords.lat}&lon=${pickupCoords.lng}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('pickup-address').value = data.display_name;
            });
    });
}

// Destination search
document.getElementById('dest-search').addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    const query = e.target.value;
    if (query.length < 3) {
        document.getElementById('search-results').style.display = 'none';
        return;
    }
    searchTimeout = setTimeout(() => {
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5`)
            .then(res => res.json())
            .then(data => {
                const resultsDiv = document.getElementById('search-results');
                if (data.length === 0) {
                    resultsDiv.innerHTML = '<div style="padding: 1rem;">Aucun résultat</div>';
                    resultsDiv.style.display = 'block';
                    return;
                }
                resultsDiv.innerHTML = data.map(item => 
                    `<div onclick="selectDestination(${item.lat}, ${item.lon}, '${item.display_name.replace(/'/g, "\\'")}')"
                          style="padding: 0.75rem; cursor: pointer; border-bottom: 1px solid #eee;">
                        ${item.display_name}
                    </div>`
                ).join('');
                resultsDiv.style.display = 'block';
            });
    }, 500);
});

function selectDestination(lat, lon, address) {
    destCoords = {lat: parseFloat(lat), lng: parseFloat(lon)};
    if (destMarker) map.removeLayer(destMarker);
    destMarker = L.marker([lat, lon], {icon: destIcon, draggable: false}).addTo(map).bindPopup('Destination').openPopup();
    
    document.getElementById('dest-search').value = address;
    document.getElementById('dest-address').value = address;
    document.getElementById('dest-lat').value = lat;
    document.getElementById('dest-lng').value = lon;
    document.getElementById('search-results').style.display = 'none';
    
    if (pickupCoords) calculateRoute();
}

function calculateRoute() {
    fetch(`http://router.project-osrm.org/route/v1/driving/${pickupCoords.lng},${pickupCoords.lat};${destCoords.lng},${destCoords.lat}?overview=full&geometries=geojson`)
        .then(res => res.json())
        .then(data => {
            if (data.routes && data.routes[0]) {
                const distanceKm = (data.routes[0].distance / 1000).toFixed(2);
                const price = (distanceKm * 1).toFixed(2);
                
                document.getElementById('distance').textContent = distanceKm;
                document.getElementById('price').textContent = price;
                document.getElementById('result').style.display = 'block';
                
                if (routeLine) map.removeLayer(routeLine);
                const coords = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                routeLine = L.polyline(coords, {color: '#DC143C', weight: 4, opacity: 0.7}).addTo(map);
                map.fitBounds(routeLine.getBounds(), {padding: [50, 50]});
            }
        });
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('#dest-search') && !e.target.closest('#search-results')) {
        document.getElementById('search-results').style.display = 'none';
    }
});
</script>
@endsection
