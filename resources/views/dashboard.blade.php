@extends('layouts.app')

@section('title', 'Dashboard - E-Waroeng')

@section('content')
    <div class="dashboard-page">
        <div class="dashboard-header">
            <a href="{{ route('beranda') }}" class="btn btn-secondary btn-small"
                style="margin-bottom:12px; display:inline-flex; align-items:center; gap:8px;">
                ← Kembali ke Menu
            </a>
            <h1>Dashboard</h1>
        </div>

        <div class="card">
            <p>Selamat datang, {{ auth()->user()->name ?? 'Pengguna' }}. Silakan kembali ke menu untuk memulai pemesanan.
            </p>
        </div>
    </div>
@endsection
