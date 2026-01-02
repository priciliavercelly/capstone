<div class="dashboard-header">
    <h1 class="page-title">
        <i class="fas @yield('header-icon', 'fa-chart-line')"></i> @yield('page-title', 'Dashboard')
    </h1>
    <div class="real-time-clock" id="realtimeClock">Loading...</div>
</div>

<style>
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.2);
    }

    .page-title {
        color: white;
        font-size: 36px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .real-time-clock {
        color: white;
        font-size: 20px;
        font-weight: 600;
        background: rgba(0, 0, 0, 0.1);
        padding: 10px 20px;
        border-radius: 10px;
        backdrop-filter: blur(5px);
    }

    @media (max-width: 992px) {
        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .real-time-clock {
            align-self: stretch;
            text-align: left;
        }
    }

    @media (max-width: 768px) {
        .real-time-clock {
            font-size: 16px;
            padding: 8px 15px;
        }
        
        .page-title {
            font-size: 24px;
        }
    }
</style>

<script>
// Realtime Clock Function
function updateClock() {
    const now = new Date();
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    const day = days[now.getDay()];
    const date = now.getDate();
    const month = months[now.getMonth()];
    const year = now.getFullYear();
    
    const hours = now.getHours().toString().padStart(2, '0');
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const seconds = now.getSeconds().toString().padStart(2, '0');
    
    const formattedTime = `${day}, ${date} ${month} ${year} | ${hours}:${minutes}:${seconds}`;
    
    const clockElement = document.getElementById('realtimeClock');
    if (clockElement) {
        clockElement.textContent = formattedTime;
    }
}

// Initialize clock
setInterval(updateClock, 1000);
updateClock();
</script>