import Echo from 'laravel-echo';
window.Pusher = require('pusher-js');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: 'your-pusher-key',
    cluster: 'mt1',
    forceTLS: true
});

window.Echo.channel('admin-notifications')
    .listen('.device.status', (e) => {
        alert(`📢 UID: ${e.data.uid}\nStatus: ${e.data.status}\nExpire At: ${e.data.expireAt}`);
    });