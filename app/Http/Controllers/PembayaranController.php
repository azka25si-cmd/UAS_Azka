<?php
namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use App\Mail\PaymentVerified;
use Illuminate\Support\Facades\Mail;

class PembayaranController extends Controller
{
    public function create(Reservasi $reservasi)
    {
        $this->authorizePembayaran($reservasi);

        return view('pembayaran.create', compact('reservasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_reservasi'   => 'required|exists:reservasis,id_reservasi',
            'tgl_bayar'      => 'required|date',
            'jumlah_bayar'   => 'required|numeric|min:1',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $reservasi = Reservasi::findOrFail($request->id_reservasi);

        if ($reservasi->id_user != auth('web')->id()) {
            abort(403);
        }

        // Simpan file bukti pembayaran
        $path = $request->file('bukti_transfer')
            ->store('bukti_pembayaran', 'public');

        // Simpan data pembayaran
        Pembayaran::create([
            'id_reservasi'      => $reservasi->id_reservasi,
            'id_admin'          => null,
            'tgl_bayar'         => $request->tgl_bayar,
            'jumlah_bayar'      => $request->jumlah_bayar,
            'bukti_transfer'    => $path,
            'status_pembayaran' => 'menunggu',
        ]);

        return redirect()
            ->route('reservasi.show', $reservasi->id_reservasi)
            ->with('success', 'Bukti pembayaran berhasil diupload. Tunggu verifikasi admin.');
    }

    public function adminIndex() 
    {
        abort_if(! auth('admin')->check(), 403, 'Akses hanya untuk admin.');

        $pembayarans = Pembayaran::with(['reservasi.user', 'reservasi.kamar'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.pembayarans.index', compact('pembayarans'));
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:diterima,ditolak',
        ]);

        $statusLama = $pembayaran->status_pembayaran;
        $statusBaru = $request->status_pembayaran;
        $reservasi  = $pembayaran->reservasi;
        $kamar      = $reservasi->kamar;

        $pembayaran->update([
            'status_pembayaran' => $statusBaru,
            'id_admin'          => auth('admin')->id(),
            'tgl_bayar'         => $request->tgl_bayar ?? $pembayaran->tgl_bayar,
        ]);

        // Jika pembayaran diterima, ubah status reservasi jadi dikonfirmasi
        if ($statusBaru === 'diterima' && $statusLama !== 'diterima') {
            $reservasi->update(['status_reservasi' => 'dikonfirmasi']);
            $kamar->update(['status_kamar' => 'terisi']);
        }

        // Jika pembayaran ditolak, kembalikan reservasi ke menunggu
        if ($statusBaru === 'ditolak' && $statusLama !== 'ditolak') {
            $reservasi->update(['status_reservasi' => 'menunggu']);
        }

         Mail::to($reservasi->user->email)->send(new PaymentVerified($reservasi, $pembayaran));
         return redirect()
         ->route('admin.pembayarans.index')
         ->with('success', 'Pembayaran diverifikasi. Email notifikasi telah dikirim ke pelanggan.');
    }
    private function authorizePembayaran(Reservasi $reservasi)
    {
        if ($reservasi->id_user != auth('web')->id()) {
            abort(403);
        }
    }
}
