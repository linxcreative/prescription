@extends('admin.layouts.app')

@section('title', 'Doctors')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Doctors</h5>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add New Doctor
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table" id="doctors-table">
                    <thead>
                        <tr>
                            <th>SL#</th>
                            <th>Doctor Code</th>
                            <th>Name</th>
                            <th>Degree</th>
                            <th>Specialization</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($doctors as $key => $doctor)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $doctor->doctor_code }}</td>
                                <td>{{ $doctor->name }}</td>
                                <td>{{ $doctor->degree }}</td>
                                <td>{{ $doctor->specialization }}</td>
                                <td>{{ $doctor->mobile }}</td>
                                <td>{{ $doctor->email ?? 'N/A' }}</td>
                                <td>
                                    @include('partials._status_badge', ['status' => $doctor->status ? 'Active' : 'Inactive'])
                                </td>
                                <td>
                                    <a href="{{ route('admin.doctors.show', $doctor->id) }}" class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.doctors.edit', $doctor->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $doctor->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $doctor->id }}" action="{{ route('admin.doctors.destroy', $doctor->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">No doctors found</td>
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
    @include('partials._datatable')
    <script>
        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this doctor?')) {
                document.getElementById('delete-form-' + id).submit();
            }
        }
    </script>
@endpush
