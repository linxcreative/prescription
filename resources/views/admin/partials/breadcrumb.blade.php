@php
    $routeName = request()->route() ? request()->route()->getName() : '';
    $segments = $routeName ? explode('.', $routeName) : [];
@endphp

@if(count($segments) > 0)
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-transparent p-0 mb-0 small">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-house-door me-1"></i>Home
                </a>
            </li>
            @foreach($segments as $index => $segment)
                @php
                    $label = ucwords(str_replace(['-', '_'], ' ', $segment));
                    $route = implode('.', array_slice($segments, 0, $index + 1));
                @endphp
                @if($index === count($segments) - 1)
                    <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
                @else
                    <li class="breadcrumb-item">{{ $label }}</li>
                @endif
            @endforeach
        </ol>
    </nav>
@endif
