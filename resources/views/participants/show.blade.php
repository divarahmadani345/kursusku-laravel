@extends('layouts.staff')

@section('title', 'Detail Peserta')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h4 class="fw-bold mb-0">Detail Peserta</h4>
                    <a href="{{ route('participants.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($participant->photo)
                            <img src="{{ asset('storage/' . $participant->photo) }}" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center fw-bold mx-auto" style="width: 120px; height: 120px; font-size: 40px;">
                                {{ strtoupper(substr($participant->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%;">Nama Lengkap</th>
                            <td>{{ $participant->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $participant->email }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>{{ $participant->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Terdaftar Pada</th>
                            <td>{{ $participant->created_at->format('d F Y, H:i') }} WIB</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection