<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    /**
     * Menampilkan data barang keluar
     */
    public function index()
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('barang-keluar.index', compact('barangs'));
    }

    /**
     * Ambil semua data (AJAX)
     */
    public function getData()
    {
        return response()->json(
            BarangKeluar::with('barang.kategori')
                ->latest()
                ->get()
        );
    }

    /**
     * Live Search
     */
    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $data = BarangKeluar::with('barang.kategori')
            ->whereHas('barang', function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', "%{$keyword}%")
                  ->orWhere('kode_barang', 'like', "%{$keyword}%");
            })
            ->latest()
            ->get();

        return response()->json($data);
    }

    /**
     * Form tambah barang keluar
     */
    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('barang-keluar.create', compact('barangs'));
    }

    /**
     * Simpan barang keluar (AJAX)
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|max:255',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Cek stok
        if ($barang->stok < $request->jumlah) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi.'
            ], 422);
        }

        $keluar = BarangKeluar::create([
            'barang_id' => $request->barang_id,
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        // Kurangi stok
        $barang->stok -= $request->jumlah;
        $barang->save();

        return response()->json([
            'success' => true,
            'message' => 'Barang keluar berhasil ditambahkan.',
            'data' => $keluar
        ]);
    }

    /**
     * Ambil data untuk edit (AJAX)
     */
    public function edit(BarangKeluar $barangKeluar)
    {
        return response()->json($barangKeluar);
    }

    /**
     * Update barang keluar (AJAX)
     */
    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|max:255',
        ]);

        // Kembalikan stok lama
        $barangLama = Barang::findOrFail($barangKeluar->barang_id);
        $barangLama->stok += $barangKeluar->jumlah;
        $barangLama->save();

        $barangBaru = Barang::findOrFail($request->barang_id);

        // Cek stok
        if ($barangBaru->stok < $request->jumlah) {
            // Balikkan stok lama seperti semula
            $barangLama->stok -= $barangKeluar->jumlah;
            $barangLama->save();

            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi.'
            ], 422);
        }

        $barangKeluar->update([
            'barang_id' => $request->barang_id,
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        $barangBaru->stok -= $request->jumlah;
        $barangBaru->save();

        return response()->json([
            'success' => true,
            'message' => 'Barang keluar berhasil diperbarui.'
        ]);
    }

    /**
     * Hapus barang keluar (AJAX)
     */
    public function destroy(BarangKeluar $barangKeluar)
    {
        $barang = Barang::findOrFail($barangKeluar->barang_id);

        $barang->stok += $barangKeluar->jumlah;
        $barang->save();

        $barangKeluar->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang keluar berhasil dihapus.'
        ]);
    }

    /**
     * Ambil data barang untuk modal
     */
    public function getBarang()
    {
        return response()->json(
            Barang::with('kategori')
                ->orderBy('nama_barang')
                ->get()
        );
    }
}