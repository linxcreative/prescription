@extends('admin.layouts.app')

@section('title', 'Investigation Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Investigation Details</h5>
    <div>
        <a href="{{ route('admin.prescription.investigations.edit', $record) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.prescription.investigations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th style="width:200px;">Name</th>
                <td>{{ $record->investigation_name }}</td>
            </tr>
            <tr>
                <th>Name (Bangla)</th>
                <td>{{ $record->investigation_name_bn ?? '-' }}</td>
            </tr>
            <tr>
                <th>Category</th>
                <td>{{ $record->category ?? '-' }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $record->description ?? '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if ($record->status)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Created</th>
                <td>{{ $record->created_at->format('d M Y, h:i A') }}</td>
            </tr>
            <tr>
                <th>Last Updated</th>
                <td>{{ $record->updated_at->format('d M Y, h:i A') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection
