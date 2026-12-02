<script>
    document.addEventListener('DOMContentLoaded', function() {
        const monthEl = document.getElementById('hero-date-month');
        const dayEl = document.getElementById('hero-date-day');
        const dayTimeEl = document.getElementById('dashboard-day-time');

        if (monthEl && dayEl && dayTimeEl) {
            const monthFormatter = new Intl.DateTimeFormat('id-ID', { month: 'short' });
            const weekdayFormatter = new Intl.DateTimeFormat('id-ID', { weekday: 'long' });
            const timeFormatter = new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });

            const updateClock = () => {
                const now = new Date();
                monthEl.textContent = monthFormatter.format(now).toUpperCase();
                dayEl.textContent = String(now.getDate()).padStart(2, '0');
                const formattedTime = timeFormatter.format(now).replace(':', '.');
                dayTimeEl.textContent = weekdayFormatter.format(now) + ' \u00B7 ' + formattedTime + ' WIB';
            };

            updateClock();
            setInterval(updateClock, 1000);
        }
    });
</script>
