// resources/js/bootstrap.js

import _ from 'lodash';
window._ = _;

import 'bootstrap';
import axios from 'axios';
window.axios = axios;

// Automatically send the CSRF token with all requests
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// --------------------------------------------------------
// Laravel Echo + Pusher (or Soketi) for Real-Time Features
// --------------------------------------------------------
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1', // optional
    wsHost: window.location.hostname,
    wsPort: 6001,              // default for Soketi
    forceTLS: false,           // only true if you’re using HTTPS
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
});

// Debug: log connection status
window.Echo.connector.pusher.connection.bind('connected', () => {
    console.log('✅ Connected to real-time server');
});
window.Echo.connector.pusher.connection.bind('error', (err) => {
    console.error('❌ Connection error:', err);
});
// resources/js/bootstrap.js

import _ from 'lodash';
window._ = _;

import 'bootstrap';
import axios from 'axios';
window.axios = axios;

// Automatically send the CSRF token with all requests
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// --------------------------------------------------------
// Laravel Echo + Pusher for Real-Time Features
// --------------------------------------------------------
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Initialize Echo
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
    wsHost: window.location.hostname,
    wsPort: 6001,           // only used for local WebSocket server
    forceTLS: import.meta.env.APP_ENV === 'production', // true in production HTTPS
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
});

// Optional: Debugging
if (window.Echo && window.Echo.connector && window.Echo.connector.pusher) {
    const pusherConn = window.Echo.connector.pusher.connection;

    pusherConn.bind('connected', () => {
        console.log('✅ Connected to real-time server');
    });

    pusherConn.bind('error', (err) => {
        console.error('❌ Real-time connection error:', err);
    });
}
