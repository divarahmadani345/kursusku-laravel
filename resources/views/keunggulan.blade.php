@extends('layouts.app')

@section('title', 'Keunggulan - KursusKu')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Mengapa Memilih KursusKu?</h1>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4">
                <h4 class="fw-bold text-success">Materi Terarah</h4>
                <p class="text-muted">Belajar dari dasar hingga mahir dengan kurikulum yang tersusun rapi.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4">
                <h4 class="fw-bold text-success">Belajar dengan Proyek</h4>
                <p class="text-muted">Praktik langsung membuat aplikasi nyata, bukan hanya teori.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4">
                <h4 class="fw-bold text-success">Pendampingan Praktik</h4>
                <p class="text-muted">Dibimbing oleh instruktur yang berpengalaman di bidangnya.</p>
            </div>
        </div>
    </div>
</div>
@endsection