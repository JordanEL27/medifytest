<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Tambahkan ini di atas

class MasterItemsController extends Controller
{
    public function index()
    {
        $all_categories = \App\Models\Category::all();
        return view('master_items.index.index', compact('all_categories'));
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin)->where('harga_beli', '<=', $hargamax);

        $data_search = $data_search->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')->orderBy('id')->get();

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
        if (!empty($request->category_id)) {
        
        $data_search = $data_search->whereHas('categories', function($q) use ($request) {
            $q->where('categories.id', $request->category_id);
        });
        }
    }

    public function formView($method, $id = 0)
    {
        // 1. Ambil data item
        if ($method == 'new' || $id == 0) {
            $item = new MasterItem(); // Menggunakan object model kosong
        } else {
            $item = MasterItem::with('categories')->find($id);
        }

        // 2. AMBIL DATA KATEGORI (Ini yang menyebabkan error jika hilang)
        $categories = \App\Models\Category::all(); 

        // 3. Masukkan ke array data dengan nama yang tepat
        return view('master_items.form.index', [
            'item'           => $item,
            'method'         => $method,
            'all_categories' => $categories // Pastikan kuncinya 'all_categories'
        ]);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    // FUNGSI TAMBAH DATA
    public function formSubmit(Request $request, $method, $id = 0)
    {
        // 1. Tentukan apakah ini data baru atau edit
        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::count('id') + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        // 2. LOGIKA UPLOAD GAMBAR (Jangan sampai hilang)
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika sedang edit
            if ($method != 'new' && $data_item->foto) {
                Storage::disk('public')->delete($data_item->foto);
            }
            
            // Simpan foto baru
            $path = $request->file('foto')->store('produk', 'public');
            $data_item->foto = $path; 
        }

        // 3. ISI DATA TEXT LAINNYA
        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        // 4. SIMPAN MASTER ITEM (Wajib sebelum sync relasi)
        $data_item->save();

        // 5. LOGIKA SIMPAN RELASI KATEGORI (Sync Pivot Table)
        // Mengambil array categories[] dari form, jika kosong beri array kosong []
        $categories = $request->input('categories', []); 
        $data_item->categories()->sync($categories);

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::find($id);
        if ($item->foto) {
            Storage::disk('public')->delete($item->foto); // Hapus foto saat data dihapus
        }
        $item->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
        return redirect('master-items');
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        return $array[rand(0,4)];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        return $array[rand(0,4)];
    }
}