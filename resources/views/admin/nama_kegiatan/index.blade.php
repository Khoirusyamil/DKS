@extends('layouts.admin')

@section('title', 'Nama Kegiatan')
@section('page-title', 'Nama Kegiatan')
@section('page-description', 'Table Nama Kegiatan')
@push('styles')
    @livewireStyles
@endpush

@push('scripts')
    @livewireScripts
@endpush

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
    <livewire:nama-kegiatan-table />
@endsection
