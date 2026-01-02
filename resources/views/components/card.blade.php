@props([
    'title' => '',
    'value' => '',
    'icon' => 'fas fa-chart-line',
    'trend' => '',
    'trendType' => 'up', // up, down, neutral
    'color' => 'primary'
])

<div class="card card-{{ $color }}">
    <div class="card-header">
        <div class="card-icon">
            <i class="{{ $icon }}"></i>
        </div>
        <div class="card-badge">
            {{ $title }}
        </div>
    </div>
    <div class="card-content">
        <div class="card-value">{{ $value }}</div>
        @if($trend)
        <div class="card-trend {{ $trendType }}">
            <i class="fas fa-arrow-{{ $trendType === 'up' ? 'up' : ($trendType === 'down' ? 'down' : 'minus') }}"></i>
            {{ $trend }}
        </div>
        @endif
    </div>
</div>

<style>
    .card {
        background: var(--white);
        border-radius: var(--border-radius);
        padding: 20px 30px;
        box-shadow: var(--shadow);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        border: none;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
    }

    .card-primary::before { background: linear-gradient(90deg, #667eea, #764ba2); }
    .card-success::before { background: linear-gradient(90deg, #43e97b, #38f9d7); }
    .card-warning::before { background: linear-gradient(90deg, #f093fb, #f5576c); }
    .card-info::before { background: linear-gradient(90deg, #4facfe, #00f2fe); }

    .card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .card-icon {
        font-size: 40px;
        opacity: 0.9;
        color: var(--primary);
    }

    .card-badge {
        background: rgba(79, 93, 228, 0.1);
        color: var(--primary);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
        border: 1px solid rgba(79, 93, 228, 0.2);
    }

    .card-content {
        flex-grow: 1;
    }

    .card-value {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 15px;
        line-height: 1;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        color: var(--secondary);
    }

    .card-trend {
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: rgba(79, 93, 228, 0.1);
        border-radius: 10px;
        width: fit-content;
        color: var(--text-dark);
        border: 1px solid rgba(79, 93, 228, 0.2);
    }

    .card-trend.up { color: var(--success); }
    .card-trend.down { color: var(--danger); }
    .card-trend.neutral { color: var(--warning); }
</style>