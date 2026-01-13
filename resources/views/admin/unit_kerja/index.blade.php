@extends('layouts.admin')

@section('title', 'Unit Kerja')
@section('page-title', 'Unit Kerja')
@section('page-description', 'Table Unit Kerja')

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
    <livewire:unit-kerja-table />
@endsection
