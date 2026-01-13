@extends('layouts.user')

@section('title', 'Cari Data')
@section('page-title', 'Dokumentasi Kegiatan Statistik')
@section('page-description', 'Table Pencarian Dokumentasi')
@push('styles')
    @livewireStyles
@endpush

@push('scripts')
    @livewireScripts
@endpush

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
    <livewire:pencarian-table />
@endsection
