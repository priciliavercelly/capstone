<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kantinbaraya')</title>
    
    <!-- CSS -->
    @include('partials.styles')
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        @include('components.sidebar')
        
        <!-- Content -->
        <div class="content">
            <!-- Header -->
            @include('partials.header')
            
            <!-- Main Content -->
            <main>
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- JavaScript -->
    @include('partials.scripts')
    @stack('scripts')
</body>
</html>