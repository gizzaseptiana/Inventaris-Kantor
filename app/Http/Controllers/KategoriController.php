<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    /**
     * Menampilkan halaman kategori
     */
    public function index()
    {
        $kategoris = Kategori::latest()->get();

        return view('kategori.index', compact('kategoris'));
    }

    /**
     * Mengambil semua data kategori (AJAX)
     */
    public function getData()
    {
        return response()->json(
            Kategori::latest()->get()
        );
    }

    /**
     * Menyimpan kategori
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategoris,nama_kategori'
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan.',
            'data' => $kategori
        ]);
    }

    /**
     * Mengambil 1 data kategori
     */
    public function edit(Kategori $kategori)
    {
        return response()->json($kategori);
    }

    /**
     * Update kategori
     */
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => [
                'required',
                'max:100',
                Rule::unique('kategoris')
                    ->ignore($kategori->id)
            ]
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui.'
        ]);
    }

    /**
     * Hapus kategori
     */
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus.'
        ]);
    }

    /**
     * Live Search
     */
    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $data = Kategori::where(
            'nama_kategori',
            'like',
            "%{$keyword}%"
        )->latest()->get();

        return response()->json($data);
    }
}