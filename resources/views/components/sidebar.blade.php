<!-- resources/views/components/sidebar.blade.php -->
<div class="sidebar" id="sidebar">
    <!-- Profil Section Sederhana -->
    <div class="profile-section">
        <div class="profile-image">
            <img src="https://img.icons8.com/fluency/96/shop.png" alt="Foto Warung">
        </div>
        <div class="profile-info">
            <h2 class="warung-name">Warkop Putra Baraya</h2>
            <p class="warung-id">
                <span class="id-label">ID Warung:</span>
                <span class="id-value">1234567</span>
            </p>
            <p class="warung-address">
                <span class="address-icon">📍</span>
                <span>Sukabirus, Citeureup</span>
            </p>
        </div>
    </div>

    <!-- Menu Navigation -->
    <div class="menu-container">
        <div class="menu">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <div class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                </div>
                <span class="menu-text">Dashboard</span>
            </a>

            <!-- Grafik Pemasukan -->
            <a href="{{ route('grafik.pembayaran') }}" class="menu-item {{ request()->routeIs('grafik.pembayaran') ? 'active' : '' }}">
                <div class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                </div>
                <span class="menu-text">Grafik Pemasukan</span>
            </a>

            <!-- STATISTIK DROPDOWN -->
            <div class="statistik-section">
                <button class="menu-item statistik-toggle {{ request()->is('statistik*') ? 'active' : '' }}" id="statistikBtn">
                    <div class="menu-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                            <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                        </svg>
                    </div>
                    <span class="menu-text">Statistik</span>
                    <span class="menu-arrow">›</span>
                </button>

                <div class="submenu" id="submenuStatistik">
                    <a href="{{ route('statistik.layanan.pembayaran') }}" 
                       class="submenu-item {{ request()->routeIs('statistik.layanan.pembayaran') ? 'active' : '' }}">
                        <div class="submenu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                        </div>
                        <span class="submenu-text">Layanan Pembayaran</span>
                    </a>

                    <a href="{{ route('statistik.produk.terpopuler') }}" 
                       class="submenu-item {{ request()->routeIs('statistik.produk.terpopuler') ? 'active' : '' }}">
                        <div class="submenu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                            </svg>
                        </div>
                        <span class="submenu-text">Produk Terlaris</span>
                    </a>

                    <a href="{{ route('statistik.delivery.terpopuler') }}" 
                       class="submenu-item {{ request()->routeIs('statistik.delivery.terpopuler') ? 'active' : '' }}">
                        <div class="submenu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="7" cy="7" r="2"></circle>
                                <circle cx="17" cy="17" r="2"></circle>
                                <path d="M5 7v12h2M19 17v-2h2"></path>
                                <path d="M9 17l6-6M9 11l6 6"></path>
                            </svg>
                        </div>
                        <span class="submenu-text">Delivery</span>
                    </a>
                </div>
            </div>

            <!-- Pengaturan -->
            <a href="{{ route('pengaturan') }}" class="menu-item {{ request()->routeIs('pengaturan') ? 'active' : '' }}">
                <div class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                </div>
                <span class="menu-text">Pengaturan</span>
            </a>

            <!-- Logout -->
            <a href="{{ route('logout') }}" class="menu-item logout-item {{ request()->routeIs('logout') ? 'active' : '' }}">
                <div class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </div>
                <span class="menu-text">Keluar</span>
            </a>
        </div>
    </div>
</div>

<!-- Mobile Menu Toggle -->
<button class="mobile-menu-toggle" id="mobileMenuToggle">
    <span class="toggle-icon">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </span>
</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle sidebar submenu
    const statistikBtn = document.getElementById('statistikBtn');
    if (statistikBtn) {
        const currentPath = window.location.pathname;
        const submenu = document.getElementById('submenuStatistik');
        const arrow = statistikBtn.querySelector('.menu-arrow');
        
        // Set default terbuka jika dalam halaman statistik
        if (currentPath.includes('statistik')) {
            if (submenu && arrow) {
                submenu.style.display = 'block';
                arrow.classList.add('rotated');
                statistikBtn.classList.add('open');
            }
        }
        
        statistikBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (submenu.style.display === 'block') {
                submenu.style.display = 'none';
                arrow.classList.remove('rotated');
                this.classList.remove('open');
            } else {
                submenu.style.display = 'block';
                arrow.classList.add('rotated');
                this.classList.add('open');
            }
        });
    }
    
    // Mobile menu toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (mobileMenuToggle && sidebar) {
        mobileMenuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('active');
            this.classList.toggle('active');
            
            // Tambah animasi hamburger
            const bars = this.querySelectorAll('.bar');
            bars.forEach(bar => bar.classList.toggle('active'));
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggle = mobileMenuToggle.contains(event.target);
            
            if (window.innerWidth <= 768 && sidebar.classList.contains('active') && 
                !isClickInsideSidebar && !isClickOnToggle) {
                sidebar.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
                mobileMenuToggle.querySelectorAll('.bar').forEach(bar => bar.classList.remove('active'));
            }
        });
        
        // Handle window resize
        function handleResize() {
            if (window.innerWidth <= 768) {
                mobileMenuToggle.style.display = 'flex';
                if (!sidebar.classList.contains('mobile-ready')) {
                    sidebar.classList.add('mobile-ready');
                }
            } else {
                mobileMenuToggle.style.display = 'none';
                sidebar.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
                mobileMenuToggle.querySelectorAll('.bar').forEach(bar => bar.classList.remove('active'));
            }
        }
        
        window.addEventListener('resize', handleResize);
        handleResize();
    }
    
    // Add active state to current page
    const currentUrl = window.location.pathname;
    const menuLinks = document.querySelectorAll('.menu-item:not(.statistik-toggle), .submenu-item');
    menuLinks.forEach(link => {
        if (link.getAttribute('href') && currentUrl.includes(link.getAttribute('href').replace(/\//g, ''))) {
            link.classList.add('active');
        }
    });
});
</script>

<style>
/* Base Styles */
:root {
    --primary: #3b82f6;
    --primary-dark: #2563eb;
    --primary-light: #60a5fa;
    --secondary: #8b5cf6;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --dark: #0f172a;
    --dark-light: #1e293b;
    --gray: #64748b;
    --gray-light: #e2e8f0;
}

/* Sidebar Styles */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    width: 250px;
    background: linear-gradient(180deg, var(--dark) 0%, #111827 100%);
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
}

/* Profile Section */
.profile-section {
    padding: 25px 15px;
    text-align: center;
    background: rgba(255, 255, 255, 0.05);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.profile-image {
    width: 80px;
    height: 80px;
    margin: 0 auto 15px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid rgba(59, 130, 246, 0.5);
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-image img {
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.profile-info {
    margin-top: 10px;
}

.warung-name {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0 0 10px;
    color: white;
    letter-spacing: 0.5px;
}

.warung-id {
    font-size: 0.85rem;
    color: #cbd5e1;
    margin: 0 0 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.id-label {
    opacity: 0.8;
}

.id-value {
    font-family: monospace;
    font-weight: 600;
    color: #60a5fa;
    background: rgba(96, 165, 250, 0.1);
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.9rem;
}

.warung-address {
    font-size: 0.85rem;
    color: #94a3b8;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    line-height: 1.4;
}

.address-icon {
    font-size: 0.8rem;
}

/* Menu Container */
.menu-container {
    flex: 1;
    padding: 20px 0;
    overflow-y: auto;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 0 15px;
}

/* Menu Items */
.menu-item {
    display: flex;
    align-items: center;
    padding: 14px 16px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 12px;
    transition: all 0.3s ease;
    position: relative;
    border: none;
    background: none;
    cursor: pointer;
    width: 100%;
    text-align: left;
}

.menu-item:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

.menu-item.active {
    background: rgba(59, 130, 246, 0.15);
    color: white;
    border-left: 4px solid var(--primary);
}

.menu-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    transition: all 0.3s ease;
}

.menu-item:hover .menu-icon,
.menu-item.active .menu-icon {
    background: rgba(59, 130, 246, 0.2);
}

.menu-icon svg {
    color: #cbd5e1;
    transition: all 0.3s ease;
}

.menu-item:hover .menu-icon svg,
.menu-item.active .menu-icon svg {
    color: white;
}

.menu-text {
    flex: 1;
    font-weight: 500;
    font-size: 0.95rem;
}

.menu-arrow {
    font-size: 1.2rem;
    margin-left: 8px;
    transition: transform 0.3s ease;
}

.menu-item:hover .menu-arrow {
    transform: translateX(3px);
}

.menu-arrow.rotated {
    transform: rotate(90deg);
}

/* Submenu */
.submenu {
    display: none;
    margin-left: 36px;
    margin-top: 2px;
    padding-left: 8px;
    border-left: 2px solid rgba(255, 255, 255, 0.1);
    animation: slideDown 0.3s ease;
}

.submenu-item {
    display: flex;
    align-items: center;
    padding: 10px 16px;
    color: #94a3b8;
    text-decoration: none;
    border-radius: 10px;
    margin-bottom: 2px;
    transition: all 0.3s ease;
    position: relative;
}

.submenu-item:hover {
    background: rgba(255, 255, 255, 0.05);
    color: white;
}

.submenu-item.active {
    background: rgba(59, 130, 246, 0.1);
    color: var(--primary-light);
}

.submenu-item.active::before {
    content: '';
    position: absolute;
    left: 4px;
    top: 50%;
    transform: translateY(-50%);
    width: 6px;
    height: 6px;
    background: var(--primary);
    border-radius: 50%;
}

.submenu-icon {
    margin-right: 12px;
    width: 24px;
    height: 24px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
}

.submenu-icon svg {
    color: #94a3b8;
}

.submenu-item:hover .submenu-icon svg,
.submenu-item.active .submenu-icon svg {
    color: white;
}

.submenu-text {
    flex: 1;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Logout Item */
.logout-item {
    margin-top: 10px;
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.logout-item:hover {
    background: rgba(239, 68, 68, 0.2);
}

.logout-item .menu-icon {
    background: rgba(239, 68, 68, 0.2);
}

/* Mobile Menu Toggle */
.mobile-menu-toggle {
    display: none;
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 1001;
    background: var(--dark);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 12px;
    border-radius: 12px;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease;
    align-items: center;
    justify-content: center;
}

.mobile-menu-toggle:hover {
    background: var(--dark-light);
}

.toggle-icon {
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 20px;
}

.bar {
    height: 2px;
    background: white;
    border-radius: 1px;
    transition: all 0.3s ease;
}

.bar:nth-child(1) { width: 100%; }
.bar:nth-child(2) { width: 80%; }
.bar:nth-child(3) { width: 60%; }

.mobile-menu-toggle.active .bar:nth-child(1) {
    transform: rotate(45deg) translate(6px, 6px);
    width: 100%;
}

.mobile-menu-toggle.active .bar:nth-child(2) {
    opacity: 0;
    transform: translateX(-10px);
}

.mobile-menu-toggle.active .bar:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
    width: 100%;
}

/* Animations */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 1200px) {
    .sidebar {
        width: 260px;
    }
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 320px;
        box-shadow: 10px 0 40px rgba(0, 0, 0, 0.5);
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .mobile-menu-toggle {
        display: flex;
    }
    
    .profile-section {
        padding: 20px 15px;
    }
    
    .menu {
        padding: 0 12px;
    }
}

@media (max-width: 480px) {
    .sidebar {
        width: 100%;
    }
    
    .mobile-menu-toggle {
        top: 16px;
        left: 16px;
        padding: 10px;
    }
}

/* Scrollbar Styling */
.menu-container::-webkit-scrollbar {
    width: 4px;
}

.menu-container::-webkit-scrollbar-track {
    background: transparent;
}

.menu-container::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 2px;
}

.menu-container::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}
</style>