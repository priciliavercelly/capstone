<!-- resources/views/components/month-navigation.blade.php -->
<!-- NAVIGASI BULAN (12 BULAN) -->
@php
    // Gunakan nilai bulan/tahun dari view jika tersedia, fallback ke query, lalu ke tanggal hari ini
    $currentMonth = isset($month) ? (int) $month : (int) request('month', now()->month);
    $currentYear = isset($year) ? (int) $year : (int) request('year', now()->year);
@endphp

<div class="month-navigation" id="monthNavigationComponent" data-current-month="{{ $currentMonth }}" data-current-year="{{ $currentYear }}">
    <div class="month-controls">
        <button class="month-btn" id="prevMonthBtn">
            <i class="fas fa-chevron-left"></i>
        </button>
        
        <div class="current-month" id="currentMonthDisplay">{{ \Carbon\Carbon::createFromDate($currentYear, $currentMonth, 1)->translatedFormat('F Y') }}</div>
        
        <button class="month-btn" id="nextMonthBtn">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

    <div class="month-selector">
        @php
            $months = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agt',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
            ];
        @endphp
        
        @foreach($months as $monthNum => $monthName)
            <div class="month-option {{ $monthNum == $currentMonth ? 'active' : '' }}" 
                 data-month="{{ $monthNum }}" 
                 data-year="{{ $currentYear }}">
                {{ $monthName }}
            </div>
        @endforeach
    </div>
</div>

<style>
/* Style untuk month navigation */
.month-navigation {
    background: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.month-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
}

.month-btn {
    background: #4f5de4;
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s ease;
}

.month-btn:hover {
    background: #3a4bdb;
    transform: scale(1.1);
}

.month-btn:active {
    transform: scale(0.95);
}

.current-month {
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
    padding: 8px 20px;
    background: #f0f4ff;
    border-radius: 10px;
    min-width: 200px;
    text-align: center;
}

.month-selector {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 8px;
}

.month-option {
    padding: 10px 5px;
    text-align: center;
    background: #f8faff;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.month-option:hover {
    background: #e0e7ff;
    transform: translateY(-2px);
}

.month-option.active {
    background: #4f5de4;
    color: white;
    border-color: #3a4bdb;
    font-weight: 600;
    box-shadow: 0 4px 8px rgba(79, 93, 228, 0.3);
}

/* Responsive */
@media (min-width: 768px) {
    .month-selector {
        grid-template-columns: repeat(12, 1fr);
    }
}

@media (max-width: 768px) {
    .month-selector {
        grid-template-columns: repeat(4, 1fr);
    }
    
    .current-month {
        font-size: 16px;
        min-width: 150px;
    }
}

@media (max-width: 576px) {
    .month-controls {
        flex-direction: column;
        gap: 10px;
    }
    
    .current-month {
        order: -1;
        width: 100%;
    }
    
    .month-btn {
        width: 100%;
        border-radius: 8px;
        height: 45px;
    }
    
    .month-selector {
        grid-template-columns: repeat(3, 1fr);
    }
}
</style>

<script>
// NAVIGASI BULAN DENGAN 12 BULAN - VERSION 2.0
console.log('Month Navigation Script Loading...');

(function() {
    const navElement = document.getElementById('monthNavigationComponent');
    const initialMonth = navElement ? parseInt(navElement.dataset.currentMonth) || new Date().getMonth() + 1 : new Date().getMonth() + 1;
    const initialYear = navElement ? parseInt(navElement.dataset.currentYear) || new Date().getFullYear() : new Date().getFullYear();

    // Variabel lokal untuk komponen
    let currentMonth = initialMonth;
    let currentYear = initialYear;
    
    const monthNames = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    // Format nama bulan dengan tahun
    function getMonthName(month) {
        return `${monthNames[month - 1]} ${currentYear}`;
    }
    
    // Update tampilan bulan
    function updateMonthDisplay() {
        console.log('Updating month display to:', currentMonth, currentYear);
        
        const displayElement = document.getElementById('currentMonthDisplay');
        if (displayElement) {
            displayElement.textContent = getMonthName(currentMonth);
        }
        
        // Update active month in selector
        document.querySelectorAll('.month-option').forEach(option => {
            const optionMonth = parseInt(option.dataset.month);
            const optionYear = parseInt(option.dataset.year);
            
            option.classList.remove('active');
            if (optionMonth === currentMonth && optionYear === currentYear) {
                option.classList.add('active');
            }
        });
        
        // Simpan ke localStorage
        localStorage.setItem('selectedMonth', currentMonth);
        localStorage.setItem('selectedYear', currentYear);
        
        // Dispatch custom event
        dispatchMonthChanged();
    }
    
    // Dispatch event bulan berubah
    function dispatchMonthChanged() {
        console.log('Dispatching monthChanged event:', { month: currentMonth, year: currentYear });
        
        try {
            const monthChangedEvent = new CustomEvent('monthChanged', {
                detail: { 
                    month: currentMonth, 
                    year: currentYear 
                },
                bubbles: true,
                cancelable: true
            });
            
            // Dispatch dari document
            document.dispatchEvent(monthChangedEvent);
            
            // Juga dispatch dari window untuk memastikan
            window.dispatchEvent(new CustomEvent('monthChanged', {
                detail: { month: currentMonth, year: currentYear }
            }));
            
            // Simpan ke window global untuk akses mudah
            window.currentSelectedMonth = currentMonth;
            window.currentSelectedYear = currentYear;
            
            console.log('monthChanged event dispatched successfully');
        } catch (error) {
            console.error('Error dispatching monthChanged event:', error);
        }
    }
    
    // Navigasi ke bulan sebelumnya
    function goToPrevMonth() {
        currentMonth--;
        if (currentMonth < 1) {
            currentMonth = 12;
            currentYear--;
        }
        updateMonthDisplay();
    }
    
    // Navigasi ke bulan berikutnya
    function goToNextMonth() {
        currentMonth++;
        if (currentMonth > 12) {
            currentMonth = 1;
            currentYear++;
        }
        updateMonthDisplay();
    }
    
    // Pilih bulan tertentu
    function selectMonth(month, year) {
        currentMonth = month;
        currentYear = year;
        updateMonthDisplay();
    }
    
    // Inisialisasi event listeners
    function initEventListeners() {
        console.log('Initializing event listeners...');
        
        // Previous month button
        const prevMonthBtn = document.getElementById('prevMonthBtn');
        if (prevMonthBtn) {
            prevMonthBtn.addEventListener('click', goToPrevMonth);
            console.log('Previous month button listener added');
        }
        
        // Next month button
        const nextMonthBtn = document.getElementById('nextMonthBtn');
        if (nextMonthBtn) {
            nextMonthBtn.addEventListener('click', goToNextMonth);
            console.log('Next month button listener added');
        }
        
        // Month options
        const monthOptions = document.querySelectorAll('.month-option');
        monthOptions.forEach(option => {
            option.addEventListener('click', function() {
                const month = parseInt(this.dataset.month);
                const year = parseInt(this.dataset.year);
                selectMonth(month, year);
            });
        });
        
        console.log('Event listeners initialized for', monthOptions.length, 'month options');
    }
    
    // Inisialisasi komponen
    function init() {
        console.log('Initializing month navigation...');
        
        // Cek localStorage untuk bulan yang dipilih sebelumnya; gunakan dataset (initial) sebagai sumber utama
        const savedMonth = localStorage.getItem('selectedMonth');
        const savedYear = localStorage.getItem('selectedYear');

        if (savedMonth && savedYear && (parseInt(savedMonth) !== initialMonth || parseInt(savedYear) !== initialYear)) {
            console.log('Found saved month in localStorage:', savedMonth, savedYear);
            currentMonth = parseInt(savedMonth);
            currentYear = parseInt(savedYear);
        } else {
            console.log('Using initial month/year from server:', initialMonth, initialYear);
            currentMonth = initialMonth;
            currentYear = initialYear;
            localStorage.setItem('selectedMonth', currentMonth);
            localStorage.setItem('selectedYear', currentYear);
        }
        
        // Inisialisasi event listeners
        initEventListeners();
        
        // Update tampilan
        updateMonthDisplay();
        
        // Buat fungsi global untuk testing
        window.testMonthNavigation = function() {
            console.log('Testing month navigation...');
            console.log('Current month:', currentMonth);
            console.log('Current year:', currentYear);
            console.log('LocalStorage:', localStorage.getItem('selectedMonth'), localStorage.getItem('selectedYear'));
            dispatchMonthChanged();
            return { month: currentMonth, year: currentYear };
        };
        
        console.log('Month navigation initialized successfully');
    }
    
    // Tunggu DOM siap
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        // DOM sudah siap
        init();
    }
})();

// Fungsi global untuk diakses dari luar
window.monthNavigation = {
    setMonth: function(month, year) {
        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        let currentMonth = month;
        let currentYear = year || new Date().getFullYear();
        
        // Update display
        const displayElement = document.getElementById('currentMonthDisplay');
        if (displayElement) {
            displayElement.textContent = `${monthNames[month - 1]} ${currentYear}`;
        }
        
        // Update active class
        document.querySelectorAll('.month-option').forEach(option => {
            option.classList.remove('active');
            if (parseInt(option.dataset.month) === month) {
                option.classList.add('active');
            }
        });
        
        // Save to localStorage
        localStorage.setItem('selectedMonth', month);
        localStorage.setItem('selectedYear', currentYear);
        
        // Dispatch event
        const event = new CustomEvent('monthChanged', {
            detail: { month: month, year: currentYear }
        });
        document.dispatchEvent(event);
    },
    
    getCurrentMonth: function() {
        return parseInt(localStorage.getItem('selectedMonth') || 9);
    },
    
    getCurrentYear: function() {
        return parseInt(localStorage.getItem('selectedYear') || 2025);
    }
};

console.log('Month Navigation Script Loaded');

// Redirect halaman dengan query month/year saat bulan berubah
(function() {
    let firstEventHandled = false;

    function handleMonthChanged(event) {
        const { month, year } = event.detail || {};
        if (!month || !year) return;

        const url = new URL(window.location.href);
        const urlMonth = parseInt(url.searchParams.get('month'));
        const urlYear = parseInt(url.searchParams.get('year'));
        const needSync = !urlMonth || !urlYear || urlMonth !== month || urlYear !== year;

        if (!firstEventHandled) {
            firstEventHandled = true;

            // Pada load pertama, langsung sinkronkan URL dengan bulan yang tampil
            if (needSync) {
                url.searchParams.set('month', month);
                url.searchParams.set('year', year);
                window.location.replace(url.toString());
            }

            return;
        }

        url.searchParams.set('month', month);
        url.searchParams.set('year', year);
        window.location.href = url.toString();
    }

    document.addEventListener('monthChanged', handleMonthChanged);
})();
</script>