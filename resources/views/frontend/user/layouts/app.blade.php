<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laravel App</title>
    <!-- Bootstrap CSS (optional, if you're using Bootstrap) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('frontend.user.partials.navbar') <!-- Include your navbar here -->

    <!-- Main Content -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const notifCount = document.getElementById('notif-count');
    const notifList = document.getElementById('notif-list');

    if (!notifCount || !notifList) return; // If navbar not loaded yet

    try {
        const res = await fetch("{{ route('user.notifications.index') }}");
        const notifications = await res.json();

        notifList.innerHTML = '';
        if (notifications.length === 0) {
            notifList.innerHTML = `<p class="text-muted small mb-0">No notifications yet.</p>`;
            notifCount.classList.add('d-none');
        } else {
            notifications.forEach(notif => {
                notifList.innerHTML += `
                    <div class="border-bottom py-1">
                        <strong>${notif.title}</strong>
                        <p class="small mb-1">${notif.message}</p>
                        <small class="text-muted">${new Date(notif.created_at).toLocaleString()}</small>
                    </div>
                `;
            });
            notifCount.textContent = notifications.length;
            notifCount.classList.remove('d-none');
        }
    } catch (err) {
        console.error('Notification load error:', err);
    }
});
</script>

</body>
</html>
