@extends('layouts.user')

@section('title', 'Kelola Dokumentasi')
@section('page-title', 'Dokumentasi Kegiatan Statistik')
@section('page-description', 'Table Kelola Dokumentasi')
@push('styles')
    @livewireStyles
@endpush

@push('scripts')
    @livewireScripts
@endpush

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
    <livewire:kelola-dokumentasi-table />
@endsection
