import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

const env = import.meta.env;
window.Pusher = Pusher;

export default env.VITE_REVERB_APP_KEY ? new Echo({
    broadcaster: 'reverb',
    key: env.VITE_REVERB_APP_KEY,
    wsHost: env.VITE_REVERB_HOST,
    wsPort: env.VITE_REVERB_PORT ?? 8080,
    forceTLS: env.VITE_REVERB_SCHEME === 'https',
    enabledTransports: ['ws', 'wss'],
}) : null;
