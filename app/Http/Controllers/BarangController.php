<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Menampilkan data barang
     */
    public function index()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.index', compact('kategoris'));
    }

    /**
     * Ambil semua data barang (AJAX)
     */
    public function getData()
    {
        $barangs = Barang::with('kategori')
            ->latest()
            ->get();

        return response()->json($barangs);
    }

    /**
     * Live Search Barang
     */
    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $barangs = Barang::with('kategori')
            ->where(function ($query) use ($keyword) {
                $query->where('nama_barang', 'like', "%{$keyword}%")
                      ->orWhere('kode_barang', 'like', "%{$keyword}%");
            })
            ->latest()
            ->get();

        return response()->json($barangs);
    }

    /**
     * Simpan barang
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang|max:20',
            'nama_barang' => 'required|max:100',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|max:20',
        ]);

        $barang = Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil ditambahkan.',
            'data' => $barang
        ]);
    }

    /**
     * Form edit barang
     */
    public function edit(Barang $barang)
    {
        return response()->json(
            Barang::with('kategori')->find($barang->id)
        );
    }

    /**
     * Update barang
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|max:20|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required|max:100',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|max:20',
        ]);

        $barang->update([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil diubah.',
            'data' => $barang
        ]);
    }

    /**
     * Hapus barang
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dihapus.'
        ]);
    }

    /**
     * Cek kode barang (untuk validasi)
     */
    public function cekKode(Request $request)
    {
        $query = Barang::where('kode_barang', $request->kode_barang);
        
        // Jika ada ID (mode edit), abaikan ID tersebut
        if ($request->id) {
            $query->where('id', '!=', $request->id);
        }
        
        $ada = $query->exists();

        return response()->json([
            'status' => $ada
        ]);
    }
}