@extends('admin.layouts.app')

@section('title', 'Prescription Templates')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Prescription Templates</h5>
    <a href="{{ route('admin.prescription.templates.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add New Template
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.prescription.templates.index') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search templates..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                <a href="{{ route('admin.prescription.templates.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @forelse ($templates as $template)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="card-title mb-1">{{ $template->template_name }}</h6>
                        <span class="badge bg-info">{{ $template->template_category ?? 'General' }}</span>
                    </div>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-outline-warning toggle-favorite" data-id="{{ $template->id }}" title="Favorite">
                            <i class="bi {{ $template->is_favorite ? 'bi-star-fill' : 'bi-star' }}"></i>
                        </button>
                    </div>
                </div>

                <p class="card-text text-muted small mb-2">
                    {{ Str::limit($template->description, 100) }}
                </p>

                <div class="small text-muted mb-2">
                    <div><strong>Diagnoses:</strong> {{ $template->diagnoses->count() }}</div>
                    <div><strong>Medicines:</strong> {{ $template->medicines->count() }}</div>
                </div>

                <div class="d-flex gap-1 mt-2">
                    <button type="button" class="btn btn-sm btn-success use-template" data-id="{{ $template->id }}" title="Use Template">
                        <i class="bi bi-play-fill"></i> Use
                    </button>
                    <a href="{{ route('admin.prescription.templates.edit', $template) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-info duplicate-template" data-id="{{ $template->id }}" title="Duplicate">
                        <i class="bi bi-files"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="confirmDelete({{ $template->id }})">
                        <i class="bi bi-trash"></i>
                    </button>
                    <form id="delete-form-{{ $template->id }}" action="{{ route('admin.prescription.templates.destroy', $template) }}" method="POST" style="display:none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-files" style="font-size:2rem;"></i>
                <p class="mt-2">No templates found</p>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.toggle-favorite').on('click', function () {
            var btn = $(this);
            var id = btn.data('id');
            $.ajax({
                url: '{{ route("admin.prescription.templates.favorite", ":id") }}'.replace(':id', id),
                type: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function () {
                    btn.find('i').toggleClass('bi-star bi-star-fill');
                }
            });
        });

        $('.duplicate-template').on('click', function () {
            var id = $(this).data('id');
            if (confirm('Duplicate this template?')) {
                $.ajax({
                    url: '{{ route("admin.prescription.templates.duplicate", ":id") }}'.replace(':id', id),
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function () {
                        location.reload();
                    }
                });
            }
        });

        $('.use-template').on('click', function () {
            var id = $(this).data('id');
            window.location.href = '{{ route("admin.prescription.prescriptions.create") }}?template_id=' + id;
        });
    });

    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this template?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endpush
