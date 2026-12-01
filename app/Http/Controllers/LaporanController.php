<?php
namespace App\Http\Controllers;

use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Hanya admin yang boleh akses
        abort_if(! auth('admin')->check(), 403, 'Akses hanya untuk admin.');

        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $reservasis = Reservasi::with(['user', 'kamar', 'pembayarans'])
            ->whereBetween('tgl_checkin', [$startDate, $endDate])
            ->orderBy('tgl_checkin', 'asc')
            ->get();

        // Hitung total omset dari pembayaran yang diterima 
        $totalOmset = $reservasis
            ->where('status_reservasi', 'dikonfirmasi')
            ->sum(function ($r) {
                $pembayaran = $r->pembayarans->first(); // ambil pembayaran pertama
                return $pembayaran && $pembayaran->status_pembayaran === 'diterima'
                    ? $pembayaran->jumlah_bayar
                    : 0;
            });

        $totalReservasi    = $reservasis->count();
        $totalDikonfirmasi = $reservasis->where('status_reservasi', 'dikonfirmasi')->count();
        $totalMenunggu     = $reservasis->where('status_reservasi', 'menunggu')->count();
        $totalDibatalkan   = $reservasis->where('status_reservasi', 'dibatalkan')->count();

        return view('admin.laporan', compact(
            'reservasis',
            'startDate',
            'endDate',
            'totalOmset',
            'totalReservasi',
            'totalDikonfirmasi',
            'totalMenunggu',
            'totalDibatalkan'
        ));
    }
}
