@extends('layouts.app')

@section('title', 'Dashboard - Kantinbaraya')

@section('content')
    <!-- Konten Dashboard Spesifik -->
    @yield('dashboard-content')
@endsection

@push('styles')
    <style>
        /* CSS khusus dashboard */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush