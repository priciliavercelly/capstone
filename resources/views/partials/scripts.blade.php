<script>
// Global utility functions
function formatRupiah(angka) {
    return 'Rp ' + angka.toLocaleString('id-ID');
}

function formatAngka(angka) {
    return angka.toLocaleString('id-ID');
}

// Chart helper functions
function createEmptyChart(id, type, message) {
    const ctx = document.getElementById(id)?.getContext('2d');
    if (!ctx) return null;
    
    return new Chart(ctx, {
        type: type,
        data: {
            labels: ['Menunggu data...'],
            datasets: [{
                label: message,
                data: [1],
                backgroundColor: ['#e0e0e0'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            }
        }
    });
}

// Event listeners for mobile
document.addEventListener('DOMContentLoaded', function() {
    // Mobile sidebar toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const content = document.querySelector('.content');
    const sidebar = document.getElementById('sidebar');
    
    if (mobileMenuToggle && sidebar) {
        mobileMenuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('active');
            this.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggle = mobileMenuToggle.contains(event.target);
            
            if (window.innerWidth <= 768 && sidebar.classList.contains('active') && 
                !isClickInsideSidebar && !isClickOnToggle) {
                sidebar.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
            }
        });
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && sidebar) {
            sidebar.classList.remove('active');
            if (mobileMenuToggle) mobileMenuToggle.classList.remove('active');
        }
    });
});
</script>