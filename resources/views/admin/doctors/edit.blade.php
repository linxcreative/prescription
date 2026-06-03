@extends('admin.layouts.app')

@section('title', 'Edit Doctor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Edit Doctor</h5>
        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.doctors.update', $doctor->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">Doctor Information</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="doctor_code" class="form-label">Doctor Code <span class="text-danger">*</span></label>
                            <input type="text" id="doctor_code" name="doctor_code" class="form-control @error('doctor_code') is-invalid @enderror" value="{{ old('doctor_code', $doctor->doctor_code) }}" required>
                            @error('doctor_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $doctor->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="degree" class="form-label">Degree</label>
                            <input type="text" id="degree" name="degree" class="form-control @error('degree') is-invalid @enderror" value="{{ old('degree', $doctor->degree) }}">
                            @error('degree')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="specialization" class="form-label">Specialization</label>
                            <select id="specialization" name="specialization" class="form-select @error('specialization') is-invalid @enderror">
                                <option value="">Select Specialization</option>
                                <option value="Cardiologist" {{ old('specialization', $doctor->specialization) == 'Cardiologist' ? 'selected' : '' }}>Cardiologist</option>
                                <option value="Neurologist" {{ old('specialization', $doctor->specialization) == 'Neurologist' ? 'selected' : '' }}>Neurologist</option>
                                <option value="Orthopedic" {{ old('specialization', $doctor->specialization) == 'Orthopedic' ? 'selected' : '' }}>Orthopedic</option>
                                <option value="Ophthalmologist" {{ old('specialization', $doctor->specialization) == 'Ophthalmologist' ? 'selected' : '' }}>Ophthalmologist</option>
                                <option value="General Physician" {{ old('specialization', $doctor->specialization) == 'General Physician' ? 'selected' : '' }}>General Physician</option>
                                <option value="Pediatrician" {{ old('specialization', $doctor->specialization) == 'Pediatrician' ? 'selected' : '' }}>Pediatrician</option>
                                <option value="Dermatologist" {{ old('specialization', $doctor->specialization) == 'Dermatologist' ? 'selected' : '' }}>Dermatologist</option>
                                <option value="Gynecologist" {{ old('specialization', $doctor->specialization) == 'Gynecologist' ? 'selected' : '' }}>Gynecologist</option>
                                <option value="ENT Specialist" {{ old('specialization', $doctor->specialization) == 'ENT Specialist' ? 'selected' : '' }}>ENT Specialist</option>
                                <option value="Dentist" {{ old('specialization', $doctor->specialization) == 'Dentist' ? 'selected' : '' }}>Dentist</option>
                            </select>
                            @error('specialization')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="text" id="mobile" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $doctor->mobile) }}">
                            @error('mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $doctor->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{ old('status', $doctor->status) == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status">Active</label>
                            </div>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Update Doctor
            </button>
            <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
