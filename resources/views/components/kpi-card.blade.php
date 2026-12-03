@props(['title', 'value', 'icon' => 'bi-bar-chart', 'tone' => 'primary', 'subtitle' => null, 'href' => null])

<div class="ca-kpi-card d-flex flex-column justify-content-between">
    <div class="d-flex align-items-start justify-content-between gap-2">
        <div>
            <div class="kpi-label mb-1">{{ $title }}</div>
            <div class="kpi-value mb-0">{{ $value }}</div>
        </div>
        <span class="ca-kpi-icon">
            <i class="bi {{ $icon }}"></i>
        </span>
    </div>
    @if($subtitle || $href)
        <div class="mt-3 pt-2 border-top d-flex align-items-center justify-content-between kpi-meta">
            <span>{{ $subtitle }}</span>
            @if($href)
                <a href="{{ $href }}" class="text-decoration-none fw-medium" style="color: var(--ca-accent);">View</a>
            @endif
        </div>
    @endif
</div>
