{{-- ====== PUSH NOTIFICATION SYSTEM ====== --}}
{{-- Include this in any admin page that needs real-time notifications --}}

{{-- Notification Permission Banner --}}
<div id="notif-permission-banner" class="fixed top-0 left-0 right-0 z-[9999] hidden">
    <div class="mx-auto max-w-lg mt-4 px-4">
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-2xl shadow-2xl p-5 border border-slate-700/50 backdrop-blur-xl">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0 mt-0.5">
                    <div class="h-12 w-12 rounded-xl bg-red-500/20 flex items-center justify-center">
                        <i class="fas fa-bell text-red-400 text-xl animate-bounce"></i>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-base">Activer les notifications</h3>
                    <p class="text-slate-400 text-sm mt-1">Recevez une alerte instantanée à chaque nouvelle réservation, même quand votre téléphone est verrouillé.</p>
                    <div class="flex space-x-3 mt-4">
                        <button onclick="requestNotificationPermission()" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-xl transition-all text-sm shadow-lg shadow-red-600/30">
                            <i class="fas fa-check mr-2"></i>Activer
                        </button>
                        <button onclick="dismissPermissionBanner()" class="px-4 py-2.5 text-slate-400 hover:text-white rounded-xl transition-all text-sm border border-slate-700 hover:border-slate-500">
                            Plus tard
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- In-Page Notification Toast Container --}}
<div id="toast-container" class="fixed top-4 right-4 z-[9998] space-y-3 max-w-sm w-full pointer-events-none"></div>

{{-- Notification Sound (generated programmatically) --}}
<script>
// ===== NOTIFICATION SYSTEM =====
(function() {
    'use strict';

    // --- State ---
    let swRegistration = null;
    let lastCheckTime = "{{ now()->toDateTimeString() }}";
    let pollInterval = null;
    const POLL_INTERVAL_MS = 8000; // Check every 8 seconds
    const CHECK_URL = "{{ $notifCheckUrl ?? route('admin.due.checkNewReservations') }}";

    // --- Audio ---
    function playNotificationSound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            
            // Play two ascending tones for attention
            [800, 1000].forEach((freq, i) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.frequency.value = freq;
                osc.type = 'sine';
                const startTime = ctx.currentTime + (i * 0.15);
                gain.gain.setValueAtTime(0.25, startTime);
                gain.gain.exponentialRampToValueAtTime(0.01, startTime + 0.3);
                osc.start(startTime);
                osc.stop(startTime + 0.3);
            });
        } catch (e) {
            console.warn('Audio not available:', e);
        }
    }

    // --- Toast Notifications (in-page) ---
    window.showToast = function(message, type = 'info', duration = 6000) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const colors = {
            success: 'from-emerald-600 to-emerald-700 shadow-emerald-600/30',
            error: 'from-red-600 to-red-700 shadow-red-600/30',
            warning: 'from-amber-500 to-amber-600 shadow-amber-500/30',
            info: 'from-blue-600 to-blue-700 shadow-blue-600/30'
        };
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        const toast = document.createElement('div');
        toast.className = `pointer-events-auto bg-gradient-to-r ${colors[type] || colors.info} text-white rounded-xl shadow-xl p-4 transform transition-all duration-300 translate-x-full opacity-0`;
        toast.innerHTML = `
            <div class="flex items-start space-x-3">
                <i class="fas ${icons[type] || icons.info} text-lg mt-0.5 opacity-90"></i>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold leading-snug">${message}</p>
                    <p class="text-xs opacity-70 mt-1">${new Date().toLocaleTimeString('fr-FR')}</p>
                </div>
                <button onclick="this.closest('.pointer-events-auto').remove()" class="text-white/60 hover:text-white transition-colors">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        `;

        container.appendChild(toast);
        
        // Animate in
        requestAnimationFrame(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
            toast.classList.add('translate-x-0', 'opacity-100');
        });

        // Auto remove
        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, duration);
    };

    // --- Service Worker Registration ---
    async function initServiceWorker() {
        if (!('serviceWorker' in navigator)) {
            console.warn('[Notif] Service Worker not supported');
            return false;
        }

        try {
            // Force update the service worker
            swRegistration = await navigator.serviceWorker.register('/sw.js', { updateViaCache: 'none' });
            console.log('[Notif] Service Worker registered:', swRegistration.scope);

            // Wait for the SW to be ready
            await navigator.serviceWorker.ready;
            console.log('[Notif] Service Worker ready');

            // Listen for messages from SW
            navigator.serviceWorker.addEventListener('message', event => {
                if (event.data?.type === 'RELOAD_DATA') {
                    console.log('[Notif] SW says reload data');
                    window.location.reload();
                }
            });

            // Tell the SW to start background polling
            if (navigator.serviceWorker.controller) {
                navigator.serviceWorker.controller.postMessage({
                    type: 'START_POLLING',
                    url: CHECK_URL,
                    interval: POLL_INTERVAL_MS,
                    lastCheck: lastCheckTime
                });
            }

            return true;
        } catch (error) {
            console.error('[Notif] SW registration failed:', error);
            return false;
        }
    }

    // --- Permission Handling ---
    window.requestNotificationPermission = async function() {
        try {
            const permission = await Notification.requestPermission();
            console.log('[Notif] Permission result:', permission);
            
            const banner = document.getElementById('notif-permission-banner');
            if (banner) banner.classList.add('hidden');

            if (permission === 'granted') {
                showToast('✅ Notifications activées! Vous recevrez une alerte pour chaque nouvelle réservation.', 'success', 5000);
                
                // Send a test notification to confirm it works
                setTimeout(() => {
                    sendPushNotification(
                        '✅ Notifications Activées',
                        'Vous recevrez désormais les alertes de nouvelles réservations.',
                        '/admin/due'
                    );
                }, 1500);
            } else {
                showToast('⚠️ Notifications refusées. Vous pouvez les activer dans les paramètres du navigateur.', 'warning', 8000);
            }
        } catch (e) {
            console.error('[Notif] Permission error:', e);
        }
    };

    window.dismissPermissionBanner = function() {
        const banner = document.getElementById('notif-permission-banner');
        if (banner) banner.classList.add('hidden');
        localStorage.setItem('notif_banner_dismissed', Date.now().toString());
    };

    function showPermissionBannerIfNeeded() {
        if (!('Notification' in window)) return;
        if (Notification.permission !== 'default') return;

        // Don't show if dismissed recently (within 24h)
        const dismissed = localStorage.getItem('notif_banner_dismissed');
        if (dismissed && Date.now() - parseInt(dismissed) < 86400000) return;

        const banner = document.getElementById('notif-permission-banner');
        if (banner) {
            setTimeout(() => banner.classList.remove('hidden'), 2000);
        }
    }

    // --- Send Push Notification via Service Worker ---
    async function sendPushNotification(title, body, url) {
        // Method 1: Via Service Worker (works in background on Android!)
        if (swRegistration && Notification.permission === 'granted') {
            try {
                // First try via SW message
                if (navigator.serviceWorker.controller) {
                    navigator.serviceWorker.controller.postMessage({
                        type: 'SHOW_NOTIFICATION',
                        title: title,
                        body: body,
                        url: url || '/admin/due'
                    });
                    return true;
                }
                
                // Fallback: direct showNotification
                await swRegistration.showNotification(title, {
                    body: body,
                    icon: '/image/image2.png',
                    badge: '/image/image2.png',
                    vibrate: [300, 100, 300, 100, 300],
                    tag: 'taxi-res-' + Date.now(),
                    renotify: true,
                    requireInteraction: true,
                    silent: false,
                    data: { url: url || '/admin/due' }
                });
                return true;
            } catch (e) {
                console.warn('[Notif] SW notification failed:', e);
            }
        }

        // Method 2: Fallback browser Notification API
        if ('Notification' in window && Notification.permission === 'granted') {
            try {
                const notif = new Notification(title, {
                    body: body,
                    icon: '/image/image2.png',
                    tag: 'taxi-res-' + Date.now(),
                    renotify: true,
                    requireInteraction: true
                });
                notif.onclick = () => {
                    window.focus();
                    notif.close();
                };
                return true;
            } catch (e) {
                console.warn('[Notif] Browser notification failed:', e);
            }
        }

        return false;
    }

    // --- Polling for New Reservations ---
    async function pollForNewReservations() {
        try {
            const url = `${CHECK_URL}?last_check=${encodeURIComponent(lastCheckTime)}`;
            const response = await fetch(url, {
                headers: { 
                    'Accept': 'application/json',
                    'Cache-Control': 'no-cache'
                },
                cache: 'no-store'
            });

            if (!response.ok) return;

            const data = await response.json();

            if (data.new_count > 0) {
                console.log(`[Notif] 🔔 ${data.new_count} new reservation(s) detected!`);

                // Play sound
                playNotificationSound();

                // Vibrate
                if ('vibrate' in navigator) {
                    navigator.vibrate([300, 100, 300, 100, 300]);
                }

                // Send push notification (works even when screen off on Android)
                const notifSent = await sendPushNotification(
                    '🚕 Taxi DUE - Nouvelle Réservation',
                    `${data.new_count} nouvelle(s) réservation(s) reçue(s)!`,
                    '/admin/due'
                );

                // Show in-page toast as well
                showToast(
                    `🚕 ${data.new_count} nouvelle(s) réservation(s) reçue(s)!`,
                    'success',
                    8000
                );

                // TTS announcement
                if ('speechSynthesis' in window) {
                    const msg = new SpeechSynthesisUtterance(
                        data.new_count === 1 
                            ? 'Nouvelle réservation reçue' 
                            : `${data.new_count} nouvelles réservations reçues`
                    );
                    msg.lang = 'fr-FR';
                    msg.rate = 1.1;
                    window.speechSynthesis.speak(msg);
                }

                // Reload the page to show new data
                setTimeout(() => window.location.reload(), 3000);
            }

            // Update timestamp
            if (data.timestamp) {
                lastCheckTime = data.timestamp;

                // Keep SW in sync
                if (navigator.serviceWorker?.controller) {
                    navigator.serviceWorker.controller.postMessage({
                        type: 'UPDATE_LAST_CHECK',
                        lastCheck: lastCheckTime
                    });
                }
            }
        } catch (error) {
            console.warn('[Notif] Polling error:', error);
        }
    }

    // --- Start/Stop Polling ---
    function startPolling() {
        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(pollForNewReservations, POLL_INTERVAL_MS);
        console.log(`[Notif] Polling started (every ${POLL_INTERVAL_MS / 1000}s)`);
    }

    function stopPolling() {
        if (pollInterval) {
            clearInterval(pollInterval);
            pollInterval = null;
            console.log('[Notif] Polling stopped');
        }
    }

    // --- Visibility Handling ---
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            // Page is hidden - SW handles background notifications
            stopPolling();
        } else {
            // Page is visible again - restart polling and check immediately
            startPolling();
            pollForNewReservations();
        }
    });

    window.addEventListener('focus', () => {
        pollForNewReservations();
    });

    // --- Initialize ---
    document.addEventListener('DOMContentLoaded', async () => {
        console.log('[Notif] Initializing notification system...');

        // 1. Register Service Worker
        await initServiceWorker();

        // 2. Show permission banner if needed
        showPermissionBannerIfNeeded();

        // 3. Start polling
        startPolling();

        // 4. First check after 2 seconds
        setTimeout(pollForNewReservations, 2000);

        console.log('[Notif] ✅ Notification system ready');
    });

    // Expose for debugging
    window.__notifDebug = {
        sendTestNotification: () => sendPushNotification('🧪 Test', 'Ceci est un test de notification', '/admin/due'),
        checkNow: pollForNewReservations,
        getState: () => ({ 
            swRegistration: !!swRegistration, 
            permission: Notification.permission, 
            lastCheck: lastCheckTime,
            polling: !!pollInterval
        })
    };
})();
</script>
