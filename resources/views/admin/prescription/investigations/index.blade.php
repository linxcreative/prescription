@extends('admin.layouts.app')

@section('title', 'Investigations')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Investigations</h5>
        <a href="{{ route('admin.prescription.investigations.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add New
        </a>
    </div>

    @include('partials._flash')

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTable">
                    <thead>
                        <tr>
                            <th>SL#</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Remarks</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $key => $record)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $record->investigation_code }}</td>
                                <td>{{ $record->investigation_name }}</td>
                                <td>{{ $record->category }}</td>
                                <td>{{ Str::limit($record->remarks, 30) }}</td>
                                <td>
                                    @if ($record->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.prescription.investigations.edit', $record->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.prescription.investigations.toggle-status', $record->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-info" title="{{ $record->status ? 'Deactivate' : 'Activate' }}">
                                            <i class="bi bi-toggle-{{ $record->status ? 'on' : 'off' }}"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $record->id }})" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $record->id }}" action="{{ route('admin.prescription.investigations.destroy', $record->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">No investigations found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                pageLength: 10,
                language: { emptyTable: 'No data available' },
                order: [[0, 'asc']]
            });
        });

        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this investigation?')) {
                document.getElementById('delete-form-' + id).submit();
            }
        }
    </script>
@endpush
