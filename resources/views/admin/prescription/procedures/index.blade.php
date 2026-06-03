@extends('admin.layouts.app')

@section('title', 'Procedures')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Procedures</h5>
        <a href="{{ route('admin.prescription.procedures.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add New
        </a>
    </div>

    @include('partials._flash')

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table">
                    <thead>
                        <tr>
                            <th>SL#</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $key => $record)
                            <tr id="row-{{ $record->id }}">
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $record->procedure_code }}</td>
                                <td>{{ $record->procedure_name }}</td>
                                <td>{{ Str::limit($record->description, 40) }}</td>
                                <td>
                                    <span class="badge bg-{{ $record->status ? 'success' : 'danger' }} status-badge">
                                        {{ $record->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.prescription.procedures.edit', $record->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-info btn-toggle-status" data-url="{{ route('admin.prescription.procedures.toggle-status', $record->id) }}" data-id="{{ $record->id }}" title="{{ $record->status ? 'Deactivate' : 'Activate' }}">
                                        <i class="bi bi-toggle-{{ $record->status ? 'on' : 'off' }}"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" data-url="{{ route('admin.prescription.procedures.destroy', $record->id) }}" data-id="{{ $record->id }}" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No procedures found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@include('partials._datatable')

@push('scripts')
<script>
    $(document).ready(function () {
        $('.btn-toggle-status').on('click', function () {
            const btn = $(this);
            const url = btn.data('url');
            const id = btn.data('id');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _method: 'PATCH',
                    _token: '{{ csrf_token() }}'
                },
                success: function () {
                    const row = $('#row-' + id);
                    const badge = row.find('.status-badge');
                    const icon = btn.find('i');

                    if (badge.text().trim() === 'Active') {
                        badge.removeClass('bg-success').addClass('bg-danger').text('Inactive');
                        icon.removeClass('bi-toggle-on').addClass('bi-toggle-off');
                        btn.attr('title', 'Activate');
                    } else {
                        badge.removeClass('bg-danger').addClass('bg-success').text('Active');
                        icon.removeClass('bi-toggle-off').addClass('bi-toggle-on');
                        btn.attr('title', 'Deactivate');
                    }
                },
                error: function () {
                    alert('Failed to toggle status. Please try again.');
                }
            });
        });

        $('.btn-delete').on('click', function () {
            if (!confirm('Are you sure you want to delete this procedure?')) return;

            const btn = $(this);
            const url = btn.data('url');
            const id = btn.data('id');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: '{{ csrf_token() }}'
                },
                success: function () {
                    $('#row-' + id).fadeOut(300, function () {
                        $(this).remove();
                    });
                },
                error: function () {
                    alert('Failed to delete. Please try again.');
                }
            });
        });
    });
</script>
@endpush
