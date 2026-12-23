import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

const broadcaster = import.meta.env.VITE_BROADCASTER || 'reverb';

const config = {
    broadcaster: broadcaster,
};

if (broadcaster === 'reverb') {
    config.key = import.meta.env.VITE_REVERB_APP_KEY;
    config.wsHost = import.meta.env.VITE_REVERB_HOST;
    config.wsPort = import.meta.env.VITE_REVERB_PORT ?? 80;
    config.wssPort = import.meta.env.VITE_REVERB_PORT ?? 443;
    config.forceTLS = (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https';
    config.enabledTransports = ['ws', 'wss'];
} else {
    config.key = import.meta.env.VITE_PUSHER_APP_KEY;
    config.cluster = import.meta.env.VITE_PUSHER_APP_CLUSTER;
    config.forceTLS = true;
}

if (config.key) {
    window.Echo = new Echo(config);
}
