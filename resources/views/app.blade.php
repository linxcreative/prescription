@extends('admin.layouts.app')

@push('styles')
    <meta name="base-url" content="{{ url('/') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
@endpush

@section('content')
    @inertia
@endsection

@push('scripts')
@endpush
