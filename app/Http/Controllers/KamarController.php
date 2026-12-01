<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    // === UNTUK ADMIN ===
    public function adminIndex()
    {
        abort_if(!auth('admin')->check(), 403, 'Akses hanya untuk admin.');

        $kamars = Kamar::all();
        return view('admin.kamars.index', compact('kamars'));
    }

    public function create()
    {
        abort_if(!auth('admin')->check(), 403, 'Akses hanya untuk admin.');
        return view('admin.kamars.create');
    }

    public function store(Request $request)
    {
        abort_if(!auth('admin')->check(), 403, 'Akses hanya untuk admin.');

        $request->validate([
            'no_kamar' => 'required|unique:kamars,no_kamar',
            'tipe_kamar' => 'required|string',
            'harga_per_malam' => 'required|numeric',
            'status_kamar' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kamars', 'public');
        }

        Kamar::create($data);
        return redirect()->route('admin.kamars.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        abort_if(!auth('admin')->check(), 403, 'Akses hanya untuk admin.');
        return view('admin.kamars.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        abort_if(!auth('admin')->check(), 403, 'Akses hanya untuk admin.');

        $request->validate([
            'no_kamar' => 'required|unique:kamars,no_kamar,'.$kamar->id_kamar.',id_kamar',
            'tipe_kamar' => 'required|string',
            'harga_per_malam' => 'required|numeric',
            'status_kamar' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
                Storage::disk('public')->delete($kamar->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('kamars', 'public');
        }

        $kamar->update($data);
        return redirect()->route('admin.kamars.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        abort_if(!auth('admin')->check(), 403, 'Akses hanya untuk admin.');

        // Hapus gambar jika ada
        if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
            Storage::disk('public')->delete($kamar->gambar);
        }

        $kamar->delete();
        return redirect()->route('admin.kamars.index')->with('success', 'Kamar berhasil dihapus.');
    }

    // === UNTUK PELANGGAN ===
    public function index(Request $request)
    {
        abort_if(!auth('web')->check(), 403, 'Akses hanya untuk pelanggan.');

        $query = Kamar::where('status_kamar', 'tersedia');

        // Filter tipe kamar
        if ($request->filled('tipe_kamar')) {
            $query->where('tipe_kamar', $request->tipe_kamar);
        }

        // Filter tanggal ketersediaan (hindari double booking)
        if ($request->filled('tgl_checkin') && $request->filled('tgl_checkout')) {
            $query->whereNotIn('id_kamar', function ($subQuery) use ($request) {
                $subQuery->select('id_kamar')
                    ->from('reservasis')
                    ->where('status_reservasi', '!=', 'dibatalkan')
                    ->where(function ($q) use ($request) {
                        $q->whereBetween('tgl_checkin', [$request->tgl_checkin, $request->tgl_checkout])
                          ->orWhereBetween('tgl_checkout', [$request->tgl_checkin, $request->tgl_checkout])
                          ->orWhere(function ($q2) use ($request) {
                              $q2->where('tgl_checkin', '<=', $request->tgl_checkin)
                                 ->where('tgl_checkout', '>=', $request->tgl_checkout);
                          });
                    });
            });
        }

        $kamars = $query->get();
        $tipeKamar = Kamar::distinct()->pluck('tipe_kamar');

        return view('kamars.index', compact('kamars', 'tipeKamar'));
    }

    public function show(Kamar $kamar)
    {
        abort_if(!auth('web')->check(), 403, 'Akses hanya untuk pelanggan.');
        return view('kamars.show', compact('kamar'));
    }
}
   