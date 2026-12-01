@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kamar Tersedia</h2>
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    <!-- Form Pencarian -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('kamars.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Tipe Kamar</label>
                    <select name="tipe_kamar" class="form-select">
                        <option value="">Semua Tipe</option>
                        @foreach($tipeKamar as $tipe)
                            <option value="{{ $tipe }}" {{ old('tipe_kamar') === $tipe ? 'selected' : '' }}>
                                {{ $tipe }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Check-in</label>
                    <input type="date" name="tgl_checkin" class="form-control" value="{{ old('tgl_checkin') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Check-out</label>
                    <input type="date" name="tgl_checkout" class="form-control" value="{{ old('tgl_checkout') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <a href="{{ route('kamars.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Kamar -->
    @if($kamars->count() > 0)
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($kamars as $kamar)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        @if($kamar->gambar)
                            <img src="{{ asset('storage/'.$kamar->gambar) }}" class="card-img-top" alt="{{ $kamar->no_kamar }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-muted">Tidak ada gambar</span>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">Kamar {{ $kamar->no_kamar }}</h5>
                            <p class="card-text">
                                <strong>Tipe:</strong> {{ $kamar->tipe_kamar }}<br>
                                <strong>Harga:</strong> Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }} / malam
                            </p>
                            <a href="{{ route('reservasi.create', $kamar->id_kamar) }}" class="btn btn-primary w-100">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-search-off display-4 text-muted"></i>
            <p class="mt-2">Tidak ada kamar tersedia untuk kriteria yang dipilih.</p>
            <a href="{{ route('kamars.index') }}" class="btn btn-primary">Lihat Semua Kamar</a>
        </div>
    @endif
</div>
@endsection