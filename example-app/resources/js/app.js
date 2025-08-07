import './bootstrap';

// resources/js/app.js
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true
});

Echo.channel(`payment.{{ $payment->application_id }}`)
    .listen('PaymentStatusUpdated', (e) => {
        alert(`Payment status updated: ${e.payment.status}`);
    });