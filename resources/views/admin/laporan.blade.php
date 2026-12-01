@extends('layouts.admin.app')

@section('title', 'Laporan Reservasi')
@section('page-heading', 'Laporan Reservasi')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">

        <!-- Judul & Filter -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
        <h2 class="fw-bold mb-1" style="color: #245c45;">Laporan Reservasi</h2>
        <p class="text-muted mb-0">
            Lihat statistik dan detail reservasi dalam rentang tanggal tertentu.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
        <a href="{{ route('admin.laporan.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
    </div>
</div>

        <!-- Filter Tanggal -->
        <div class="card mb-4 border-0" style="background: #f7f5ed; border-radius: 14px;">
            <div class="card-body p-3 p-md-4">
                <form method="GET" action="{{ route('admin.laporan') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">Tampilkan</button>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary w-100">Reset</a>
                    </div>
                    <div class="col-md-2">
                        <div class="form-text">Filter berdasarkan tanggal check-in</div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px; background: #fffdf7;">
                    <div class="card-body p-4">
                        <p class="text-muted mb-1">Total Reservasi</p>
                        <h3 class="fw-bold mb-0" style="color: #245c45;">{{ $totalReservasi }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px; background: #fffdf7;">
                    <div class="card-body p-4">
                        <p class="text-muted mb-1">Dikonfirmasi</p>
                        <h3 class="fw-bold mb-0" style="color: #245c45;">{{ $totalDikonfirmasi }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px; background: #fffdf7;">
                    <div class="card-body p-4">
                        <p class="text-muted mb-1">Menunggu</p>
                        <h3 class="fw-bold mb-0 text-warning">{{ $totalMenunggu }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px; background: #fffdf7;">
                    <div class="card-body p-4">
                        <p class="text-muted mb-1">Dibatalkan</p>
                        <h3 class="fw-bold mb-0 text-danger">{{ $totalDibatalkan }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Omset -->
        <div class="alert alert-info mb-4 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="d-flex align-items-center">
                <div class="bg-white rounded-3 p-3 me-3" style="border-radius: 12px;">
                    <i class="bi bi-currency-dollar fs-4 text-primary"></i>
                </div>
                <div>
                    <h5 class="mb-1" style="color: #245c45;">Total Omset (Pembayaran Diterima)</h5>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($totalOmset, 0, ',', '.') }}</h3>
                    <p class="mb-0 text-muted small">
                        Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header border-0 bg-transparent p-4 pb-2">
                <h5 class="fw-bold mb-1" style="color: #245c45;">
                    <i class="bi bi-list-ul me-2"></i>Detail Reservasi
                </h5>
                <p class="text-muted small mb-0">Informasi reservasi dalam periode yang dipilih.</p>
            </div>

            <div class="card-body p-3 p-md-4">
                @if($reservasis->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr style="background-color: #e8efe7; color: #245c45;">
                                    <th>No</th>
                                    <th>Tanggal Check-in</th>
                                    <th>Pelanggan</th>
                                    <th>Kamar</th>
                                    <th>Total Bayar</th>
                                    <th>Status Reservasi</th>
                                    <th>Status Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($reservasis as $r)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $r->tgl_checkin }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $r->user->nama_lengkap }}</div>
                                            <small class="text-muted">{{ $r->user->email }}</small>
                                        </td>
                                        <td>{{ $r->kamar->no_kamar }}</td>
                                        <td class="fw-semibold">Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge px-3 py-2"
                                                  style="background: {{ $r->status_reservasi === 'dikonfirmasi' ? '#dcefe2' : ($r->status_reservasi === 'menunggu' ? '#fff0c2' : '#f8dddd') }};
                                                         color: {{ $r->status_reservasi === 'dikonfirmasi' ? '#245c45' : ($r->status_reservasi === 'menunggu' ? '#856404' : '#842029') }};">
                                                {{ ucfirst($r->status_reservasi) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($r->pembayarans->first())
                                                <span class="badge px-3 py-2"
                                                      style="background: {{ $r->pembayarans->first()->status_pembayaran === 'diterima' ? '#dcefe2' : ($r->pembayarans->first()->status_pembayaran === 'ditolak' ? '#f8dddd' : '#fff0c2') }};
                                                             color: {{ $r->pembayarans->first()->status_pembayaran === 'diterima' ? '#245c45' : ($r->pembayarans->first()->status_pembayaran === 'ditolak' ? '#842029' : '#856404') }};">
                                                    {{ ucfirst($r->pembayarans->first()->status_pembayaran) }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">Belum Bayar</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x fs-1 text-muted"></i>
                        <p class="mt-2 mb-0 text-muted">Tidak ada data reservasi dalam periode yang dipilih.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
