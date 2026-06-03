@extends('admin.layouts.app')

@section('title', 'Medicine Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Medicine Details</h5>
    <div>
        <a href="{{ route('admin.prescription.medicines.edit', $record) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.prescription.medicines.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th style="width:200px;">Brand Name</th>
                <td>{{ $record->brand_name }}</td>
            </tr>
            <tr>
                <th>Generic Name</th>
                <td>{{ $record->generic_name }}</td>
            </tr>
            <tr>
                <th>Strength</th>
                <td>{{ $record->strength ?? '-' }}</td>
            </tr>
            <tr>
                <th>Dosage Form</th>
                <td>{{ $record->dosage_form ?? '-' }}</td>
            </tr>
            <tr>
                <th>Manufacturer</th>
                <td>{{ $record->manufacturer ?? '-' }}</td>
            </tr>
            <tr>
                <th>Category</th>
                <td>{{ $record->category ?? '-' }}</td>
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
