@extends('layouts.admin')

@section('title', 'Daftar Pengguna')
@section('page-title', 'Daftar Pengguna')
@section('page-description', 'Table Daftar Pengguna')
@push('styles')
    @livewireStyles
@endpush

@push('scripts')
    @livewireScripts
@endpush

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
    <livewire:user-table />
@endsection
