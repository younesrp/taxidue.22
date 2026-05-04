<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Réservations Taxi UNO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <script>
        function updateTime() {
            const now = new Date();
            const day = String(now.getDate()).padStart(2, '0');
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const year = now.getFullYear();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
            document.getElementById('time-display').textContent = timeString;
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>
    <div class="min-h-screen">
        <header class="bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white flex items-center">
                            <i class="fas fa-taxi mr-3"></i>
                            Taxi UNO - Administration
                        </h1>
                        <p class="text-blue-100 mt-1">Gestion des réservations</p>
                    </div>
                    <div class="text-white text-sm" id="current-time">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span id="time-display">{{ now()->format('d/m/Y H:i:s') }}</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase">Total</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $reservations->count() }}</p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-4">
                            <i class="fas fa-list text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase">Aujourd'hui</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $reservations->where('datetime', '>=', now()->startOfDay())->where('datetime', '<=', now()->endOfDay())->count() }}</p>
                        </div>
                        <div class="bg-green-100 rounded-full p-4">
                            <i class="fas fa-calendar-day text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase">Cette semaine</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $reservations->where('datetime', '>=', now()->startOfWeek())->count() }}</p>
                        </div>
                        <div class="bg-yellow-100 rounded-full p-4">
                            <i class="fas fa-calendar-week text-yellow-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase">Ce mois</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $reservations->where('datetime', '>=', now()->startOfMonth())->count() }}</p>
                        </div>
                        <div class="bg-purple-100 rounded-full p-4">
                            <i class="fas fa-calendar-alt text-purple-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-5 border-b bg-gradient-to-r from-gray-50 to-white">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-table mr-3 text-blue-600"></i>
                            Liste des Réservations
                        </h2>
                        <div class="flex items-center space-x-4">
                            <select onchange="window.location.href='?sort='+this.value" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="created_desc" {{ request('sort') == 'created_desc' || !request('sort') ? 'selected' : '' }}>Date de réservation (récent)</option>
                                <option value="created_asc" {{ request('sort') == 'created_asc' ? 'selected' : '' }}>Date de réservation (ancien)</option>
                                <option value="pickup_desc" {{ request('sort') == 'pickup_desc' ? 'selected' : '' }}>Date de saisie (récent)</option>
                                <option value="pickup_asc" {{ request('sort') == 'pickup_asc' ? 'selected' : '' }}>Date de saisie (ancien)</option>
                            </select>
                            <span class="text-sm text-gray-600">
                                <i class="fas fa-database mr-2"></i>
                                {{ $reservations->count() }} réservation(s)
                            </span>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-hashtag mr-2"></i>ID</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-user mr-2"></i>Client</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-phone mr-2"></i>Téléphone</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-route mr-2"></i>Trajet</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-clock mr-2"></i>Date & Heure</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-comment mr-2"></i>Message</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-info-circle mr-2"></i>Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-stopwatch mr-2"></i>Suivi</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase"><i class="fas fa-calendar-plus mr-2"></i>Créée le</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reservations as $reservation)
                            <tr class="hover:bg-blue-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        #{{ $reservation->id }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-md">
                                            <span class="text-white font-bold text-lg">{{ strtoupper(substr($reservation->name, 0, 1)) }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-gray-900">{{ $reservation->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center text-sm text-gray-900">
                                        <i class="fas fa-phone-alt text-green-500 mr-2"></i>
                                        <a href="tel:{{ $reservation->phone }}" class="hover:text-blue-600 font-medium">{{ $reservation->phone }}</a>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <div class="flex items-start mb-2">
                                            <i class="fas fa-map-marker-alt text-green-500 mr-2 mt-1"></i>
                                            <div>
                                                <span class="font-semibold text-gray-700">Départ:</span>
                                                <p class="text-gray-900">{{ $reservation->pickup }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-start">
                                            <i class="fas fa-flag-checkered text-blue-500 mr-2 mt-1"></i>
                                            <div>
                                                <span class="font-semibold text-gray-700">Arrivée:</span>
                                                <p class="text-gray-900">{{ $reservation->destination }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">
                                        <div class="flex items-center text-gray-900 font-semibold mb-1">
                                            <i class="fas fa-calendar text-blue-500 mr-2"></i>
                                            {{ $reservation->datetime->format('d/m/Y') }}
                                        </div>
                                        <div class="flex items-center text-gray-700">
                                            <i class="fas fa-clock text-orange-500 mr-2"></i>
                                            {{ $reservation->datetime->format('H:i') }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($reservation->message)
                                    <div class="text-sm text-gray-700 max-w-xs">
                                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                                            <i class="fas fa-comment-dots text-blue-500 mr-2"></i>
                                            {{ Str::limit($reservation->message, 100) }}
                                        </div>
                                    </div>
                                    @else
                                    <span class="text-gray-400 italic text-sm">Aucun message</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('admin.uno.status', $reservation->id) }}" method="POST">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                                            <option value="En attente" {{ $reservation->status == 'En attente' ? 'selected' : '' }}>En attente</option>
                                            <option value="Démarré" {{ $reservation->status == 'Démarré' ? 'selected' : '' }}>Démarré</option>
                                            <option value="En place" {{ $reservation->status == 'En place' ? 'selected' : '' }}>En place</option>
                                            <option value="Terminé" {{ $reservation->status == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                                            <option value="Annulé" {{ $reservation->status == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs text-gray-600 space-y-1">
                                        @if($reservation->started_at)
                                        <div><i class="fas fa-play text-blue-500 mr-1"></i> Démarré: {{ $reservation->started_at->format('d/m/Y H:i') }}</div>
                                        @endif
                                        @if($reservation->picked_up_at)
                                        <div><i class="fas fa-user-check text-green-500 mr-1"></i> Pris en charge: {{ $reservation->picked_up_at->format('d/m/Y H:i') }}</div>
                                        @endif
                                        @if($reservation->completed_at)
                                        <div><i class="fas fa-flag-checkered text-red-500 mr-1"></i> Terminé: {{ $reservation->completed_at->format('d/m/Y H:i') }}</div>
                                        @if($reservation->started_at)
                                        <div class="font-semibold text-purple-600"><i class="fas fa-clock mr-1"></i> Durée: {{ $reservation->started_at->diffForHumans($reservation->completed_at, true) }}</div>
                                        @endif
                                        @endif
                                        @if(!$reservation->started_at && !$reservation->picked_up_at && !$reservation->completed_at)
                                        <span class="text-gray-400 italic">Aucun suivi</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <i class="fas fa-plus-circle text-gray-400 mr-2"></i>
                                        {{ $reservation->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fas fa-inbox text-8xl mb-6 text-gray-300"></i>
                                        <p class="text-xl font-semibold text-gray-500">Aucune réservation trouvée</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reservations->count() > 0)
                <div class="px-6 py-4 bg-gray-50 border-t">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-info-circle mr-2"></i>
                            Affichage de <span class="font-semibold">{{ $reservations->count() }}</span> réservation(s)
                        </div>
                        <a href="{{ route('taxiuno.home') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-home mr-2"></i>
                            Retour à l'accueil
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
