@props([
    'id' => 'chart',
    'type' => 'bar',
    'title' => 'Chart',
    'height' => '400px',
    'clickable' => false,
    'route' => null
])

@if($clickable && $route)
    <a href="{{ route($route) }}" class="clickable-chart">
@endif

<div class="chart-container">
    <h3><i class="fas fa-chart-{{ $type }}"></i> {{ $title }}</h3>
    <div class="chart-wrapper" style="height: {{ $height }};">
        <canvas id="{{ $id }}"></canvas>
    </div>
</div>

@if($clickable && $route)
    </a>
@endif

<style>
    .chart-container {
        background: var(--white);
        padding: 30px;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        margin-bottom: 30px;
    }

    .chart-container h3 {
        margin-bottom: 25px;
        color: var(--secondary);
        font-size: 22px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--gray);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chart-wrapper {
        position: relative;
    }

    .clickable-chart {
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .clickable-chart:hover h3 {
        color: var(--primary);
    }
</style>