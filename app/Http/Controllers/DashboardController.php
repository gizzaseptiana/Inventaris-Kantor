<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        // Request API Kurs Mata Uang
        $response = Http::get('https://open.er-api.com/v6/latest/USD');

        $kurs = null;

        if ($response->successful()) {
            $kurs = $response->json()['rates']['IDR'];
        }

        return view('dashboard', [
            'jumlahKategori' => Kategori::count(),
            'jumlahBarang' => Barang::count(),
            'jumlahMasuk' => BarangMasuk::count(),
            'jumlahKeluar' => BarangKeluar::count(),
            'kurs' => $kurs
        ]);
    }
}