<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    /**
     * Halaman utama
     */
    public function index()
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('barang-masuk.index', compact('barangs'));
    }

    /**
     * Ambil semua data (AJAX)
     */
    public function getData()
    {
        $barangMasuks = BarangMasuk::with('barang')
            ->latest()
            ->get();

        return response()->json($barangMasuks);
    }

    /**
     * Live Search
     */
    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $barangMasuks = BarangMasuk::with('barang')
            ->whereHas('barang', function ($query) use ($keyword) {
                $query->where('nama_barang', 'like', "%{$keyword}%")
                      ->orWhere('kode_barang', 'like', "%{$keyword}%");
            })
            ->latest()
            ->get();

        return response()->json($barangMasuks);
    }

    /**
     * Simpan Barang Masuk
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id'   => 'required|exists:barangs,id',
            'tanggal'     => 'required|date',
            'jumlah'      => 'required|integer|min:1',
            'keterangan'  => 'nullable|max:255',
        ]);

        $barangMasuk = BarangMasuk::create([
            'barang_id'   => $request->barang_id,
            'tanggal'     => $request->tanggal,
            'jumlah'      => $request->jumlah,
            'keterangan'  => $request->keterangan,
        ]);

        // Tambah stok otomatis
        $barang = Barang::find($request->barang_id);
        $barang->stok += $request->jumlah;
        $barang->save();

        return response()->json([
            'success' => true,
            'message' => 'Barang masuk berhasil ditambahkan.',
            'data' => $barangMasuk
        ]);
    }

    /**
     * Ambil satu data untuk edit
     */
    public function edit(BarangMasuk $barangMasuk)
    {
        return response()->json(
            BarangMasuk::with('barang')->find($barangMasuk->id)
        );
    }

    /**
     * Update Barang Masuk
     */
    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $request->validate([
            'barang_id'   => 'required|exists:barangs,id',
            'tanggal'     => 'required|date',
            'jumlah'      => 'required|integer|min:1',
            'keterangan'  => 'nullable|max:255',
        ]);

        // Kurangi stok lama
        $barangLama = Barang::find($barangMasuk->barang_id);
        $barangLama->stok -= $barangMasuk->jumlah;
        $barangLama->save();

        // Update transaksi
        $barangMasuk->update([
            'barang_id'   => $request->barang_id,
            'tanggal'     => $request->tanggal,
            'jumlah'      => $request->jumlah,
            'keterangan'  => $request->keterangan,
        ]);

        // Tambah stok baru
        $barangBaru = Barang::find($request->barang_id);
        $barangBaru->stok += $request->jumlah;
        $barangBaru->save();

        return response()->json([
            'success' => true,
            'message' => 'Barang masuk berhasil diperbarui.'
        ]);
    }

    /**
     * Hapus Barang Masuk
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        // Kurangi stok
        $barang = Barang::find($barangMasuk->barang_id);

        if ($barang) {
            $barang->stok -= $barangMasuk->jumlah;
            $barang->save();
        }

        $barangMasuk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang masuk berhasil dihapus.'
        ]);
    }
}