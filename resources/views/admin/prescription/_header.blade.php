<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">{{ $title ?? 'Page' }}</h5>
    @isset($createRoute)
    <a href="{{ $createRoute }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add New
    </a>
    @endisset
</div>
