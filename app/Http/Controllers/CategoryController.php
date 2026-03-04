<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf; // untuk mencetak PDF
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inisialisasi query
        $query = \App\Models\Category::query();

        // 2. Filter Kode (Pencarian Eksak)
        if ($request->filled('kode')) {
            $query->where('kode', $request->kode);
        }

        // 3. Filter Nama (Pencarian Parsial/Like)
        if ($request->filled('nama')) {
            $query->where('nama_kategori', 'LIKE', '%' . $request->nama . '%');
        }

        // 4. Ambil data dengan urutan ID terbaru
        $categories = $query->orderBy('id', 'desc')->get();

        // 5. Kirim data ke view
        return view('categories.index', compact('categories'));
    }

    public function singleView($id)
    {
        // Mengambil kategori berdasarkan ID beserta daftar itemnya
        $category = \App\Models\Category::with('items')->findOrFail($id);

        $data['category'] = $category;
        return view('categories.single', $data);
    }

    public function exportPdf(Request $request)
    {
        $query = \App\Models\Category::query();

        // Tetap gunakan filter agar user bisa cetak hasil pencarian saja
        if ($request->filled('kode')) $query->where('kode', $request->kode);
        if ($request->filled('nama')) $query->where('nama_kategori', 'LIKE', '%' . $request->nama . '%');

        $categories = $query->get();

        // Memanggil view khusus untuk layout PDF
        $pdf = Pdf::loadView('categories.pdf', compact('categories'));

        // Download file dengan nama 'daftar-kategori.pdf'
        return $pdf->download('daftar-kategori.pdf');
    }
}
