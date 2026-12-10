@extends('layouts.app')

@section('title', 'Dashboard - E-Waroeng')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @endpush
    <div class="dashboard-page">
        <div class="dashboard-header">
            <a href="{{ route('beranda') }}" class="btn btn-secondary btn-small"
                style="margin-bottom:12px; display:inline-flex; align-items:center; gap:8px;">
                ← Kembali ke Menu
            </a>
            <h1>Dashboard</h1>
        </div>

        <div class="card">
            <p>Selamat datang! <strong>{{ auth()->user()->role }}</strong></p>
        </div>
    </div>
@endsection
