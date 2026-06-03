@if(isset($breadcrumbs) && count($breadcrumbs) > 0)
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-transparent p-0 mb-0 small">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">
                    <i class="bi bi-house-door me-1"></i>Home
                </a>
            </li>
            @foreach($breadcrumbs as $item)
                @if(isset($item['active']) && $item['active'])
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $item['label'] }}
                    </li>
                @elseif(isset($item['url']))
                    <li class="breadcrumb-item">
                        <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                    </li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $item['label'] }}
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
@else
    @php
        $routeName = request()->route() ? request()->route()->getName() : '';
        $segments = $routeName ? explode('.', $routeName) : [];
    @endphp
    @if(count($segments) > 0)
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb bg-transparent p-0 mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">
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
@endif
