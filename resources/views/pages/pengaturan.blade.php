@extends('layouts.app')

@section('title', 'Pengaturan - Kantinbaraya')
@section('header-icon', 'fa-cog')
@section('page-title', 'Pengaturan Aplikasi')

@section('content')
    @if (session('success'))
        <div class="alert success-alert">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert error-alert">{{ session('error') }}</div>
    @endif

    <!-- Import Transaksi -->
    <div class="main-card">
        <h3>Import Transaksi (Excel)</h3>
        <form action="{{ route('pengaturan.import.transaksi') }}" method="POST" enctype="multipart/form-data" class="import-form">
            @csrf
            <div class="form-group">
                <label><i class="fas fa-file-excel"></i> File Excel (.xlsx, .xls, .csv)</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required>
                <small class="hint">Gunakan heading: Original Amount, Transaction Date, Transaction Time, Payer Name, Payment Type, Makanan, Minuman, Delivery</small>
            </div>
            <button type="submit" class="btn-import"><i class="fas fa-upload"></i> Import Data</button>
        </form>
    </div>

    <!-- Main Settings Card -->
    <div class="main-card">
        <h3>Pengaturan Sistem</h3>
        
        <form id="settingsForm" class="settings-form">
            <!-- Informasi Umum -->
            <div class="form-group">
                <label><i class="fas fa-store"></i> Nama Kantin</label>
                <input type="text" value="Kantinbaraya" placeholder="Masukkan nama kantin">
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat</label>
                <textarea placeholder="Masukkan alamat kantin">Jl. Contoh No. 123, Kota Bandung, Jawa Barat</textarea>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-phone"></i> Nomor Telepon</label>
                <input type="text" value="0812-3456-7890" placeholder="Masukkan nomor telepon">
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" value="admin@kantinbaraya.com" placeholder="Masukkan email">
            </div>

            <!-- Pengaturan Laporan -->
            <div class="form-group">
                <label><i class="fas fa-calendar-alt"></i> Periode Laporan Default</label>
                <select>
                    <option>Harian</option>
                    <option selected>Mingguan</option>
                    <option>Bulanan</option>
                    <option>Tahunan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-file-excel"></i> Format Export Data</label>
                <select>
                    <option selected>.xlsx (Excel)</option>
                    <option>.csv</option>
                    <option>.pdf</option>
                </select>
            </div>

            <!-- Toggle Settings -->
            <div class="toggle-group">
                <div class="toggle-label">
                    <i class="fas fa-chart-line"></i>
                    <span>Auto-refresh Dashboard</span>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-clock"></i> Interval Refresh</label>
                <select>
                    <option value="30">30 detik</option>
                    <option value="60" selected>1 menit</option>
                    <option value="300">5 menit</option>
                    <option value="600">10 menit</option>
                </select>
            </div>

            <!-- Theme Settings -->
            <div class="form-group">
                <label><i class="fas fa-palette"></i> Tema Warna</label>
                <select>
                    <option value="blue" selected>Biru (Default)</option>
                    <option value="green">Hijau</option>
                    <option value="purple">Ungu</option>
                    <option value="dark">Gelap</option>
                </select>
            </div>
            
            <div class="toggle-group">
                <div class="toggle-label">
                    <i class="fas fa-moon"></i>
                    <span>Mode Gelap</span>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox">
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <!-- Notification Settings -->
            <div class="toggle-group">
                <div class="toggle-label">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi Email</span>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            
            <div class="toggle-group">
                <div class="toggle-label">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi Transaksi Baru</span>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <!-- Save Button -->
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Simpan Pengaturan
            </button>
        </form>
    </div>

    <!-- Info Card -->
    <div class="main-card" style="background: #f8faff;">
        <h4><i class="fas fa-info-circle"></i> Informasi Pengaturan</h4>
        <p style="margin-top: 10px; color: #555; line-height: 1.6;">
            Pengaturan yang disimpan akan berlaku untuk semua pengguna sistem. 
            Perubahan akan diterapkan setelah Anda menekan tombol "Simpan Pengaturan".
            Untuk perubahan yang memerlukan restart server, sistem akan memberi tahu Anda.
        </p>
    </div>

    <style>
        .main-card {
            background: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        
        .main-card:hover {
            transform: translateY(-5px);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .success-alert {
            background: #e8f7ee;
            color: #2f7a47;
            border: 1px solid #b6e0c1;
        }

        .error-alert {
            background: #fdecea;
            color: #b3261e;
            border: 1px solid #f5c2c0;
        }

        .import-form {
            max-width: 500px;
        }

        .btn-import {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(79, 93, 228, 0.25);
        }

        .btn-import:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(79, 93, 228, 0.3);
        }

        .hint {
            display: block;
            margin-top: 8px;
            color: #6b7280;
            font-size: 13px;
        }
        
        .main-card h3 {
            margin-bottom: 25px;
            font-size: 24px;
            color: var(--secondary);
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray);
        }

        .settings-form {
            max-width: 800px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--secondary);
            font-size: 16px;
        }
        
        .form-group label i {
            color: var(--primary);
            width: 20px;
            text-align: center;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e7ff;
            border-radius: 12px;
            background: var(--white);
            font-size: 15px;
            color: #333;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="email"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 93, 228, 0.2);
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .btn-save {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: var(--white);
            border: none;
            padding: 15px 30px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            box-shadow: 0 6px 20px rgba(79, 93, 228, 0.3);
        }
        
        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(79, 93, 228, 0.4);
        }

        .toggle-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
        }
        
        .toggle-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: var(--secondary);
            font-size: 16px;
        }
        
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e0e7ff;
            transition: .4s;
            border-radius: 34px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: var(--white);
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: var(--primary);
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }

        @media (max-width: 768px) {
            .main-card {
                padding: 20px;
            }
            
            .toggle-group {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>

    <script>
        // Form submission
        document.getElementById('settingsForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const saveBtn = this.querySelector('.btn-save');
            const originalText = saveBtn.innerHTML;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            saveBtn.disabled = true;
            
            // Simulate save
            setTimeout(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
                
                // Show notification
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: var(--success);
                    color: var(--white);
                    padding: 15px 25px;
                    border-radius: 10px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                    z-index: 10000;
                    animation: slideIn 0.3s ease;
                `;
                notification.innerHTML = '<i class="fas fa-check-circle"></i> Pengaturan berhasil disimpan!';
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            }, 1500);
        });

        // Add animation styles
        document.addEventListener('DOMContentLoaded', function() {
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
@endsection