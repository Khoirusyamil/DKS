@extends('layouts.admin')

@section('title', 'Dokumentasi')
@section('page-title', 'Dokumentasi Kegiatan Statistik')
@section('page-description', 'Table Dokumentasi')
@push('styles')
    @livewireStyles
@endpush

@push('scripts')
    @livewireScripts
@endpush

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
    <livewire:dokumentasi-table />
@endsection
