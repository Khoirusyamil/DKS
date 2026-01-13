@extends('layouts.admin')

@section('title', 'Jenis Dokumen')
@section('page-title', 'Jenis Dokumen')
@section('page-description', 'Table Jenis Dokumen')
@push('styles')
    @livewireStyles
@endpush

@push('scripts')
    @livewireScripts
@endpush

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
    <livewire:jenis-dokumen-table />
@endsection
