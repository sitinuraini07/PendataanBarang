<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
public function index(Request $request)
{
    $query = BarangKeluar::with('barang');

    // 🔍 SEARCH NAMA BARANG
    if ($request->filled('search')) {
        $query->whereHas('barang', function ($q) use ($request) {
            $q->where('NamaBarang', 'like', '%' . $request->search . '%');
        });
    }

    // 📆 FILTER BULAN
    if ($request->filled('bulan')) {
        $query->whereMonth('tanggal_keluar', $request->bulan);
    }

    // 📅 FILTER TAHUN
    if ($request->filled('tahun')) {
        $query->whereYear('tanggal_keluar', $request->tahun);
    }

    // 🔥 INI YANG DIPERBAIKI
    $data = $query->orderBy('tanggal_keluar', 'desc')
                  ->paginate(10)
                  ->withQueryString();

    return view('barang_keluar.index', compact('data'));
}


    public function create()
    {
        $barangs = Barang::all();
        return view('barang_keluar.create', compact('barangs'));
    }

    public function show($id)
    {
        $barangKeluar = BarangKeluar::with('barang')->findOrFail($id);
        return view('barang_keluar.show', compact('barangKeluar'));
    }

    public function edit($id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        $barangs = Barang::all();

        return view('barang_keluar.edit', compact('barangKeluar', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // ❗ CEK STOK
        if ($barang->Stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        BarangKeluar::create($request->all());

        // ➖ KURANGI STOK
        $barang->decrement('Stok', $request->jumlah);

        return redirect()
            ->route('barang_keluar.index')
            ->with('success', 'Barang keluar berhasil ditambahkan');
    }

    // 🔥 INI YANG KEMARIN HILANG
    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
        ]);

        $barangKeluar = BarangKeluar::findOrFail($id);
        $barang = Barang::findOrFail($barangKeluar->barang_id);

        // ➕ BALIKIN STOK LAMA
        $barang->increment('Stok', $barangKeluar->jumlah);

        // ❗ CEK STOK BARU
        if ($barang->Stok < $request->jumlah) {
            // balikin lagi
            $barang->decrement('Stok', $barangKeluar->jumlah);
            return back()->with('error', 'Stok tidak mencukupi');
        }

        // update data
        $barangKeluar->update($request->all());

        // ➖ KURANGI STOK BARU
        $barang->decrement('Stok', $request->jumlah);

        return redirect()
            ->route('barang_keluar.index')
            ->with('success', 'Barang keluar berhasil diupdate');
    }

    public function destroy($id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        $barang = Barang::findOrFail($barangKeluar->barang_id);

        // ➕ BALIKIN STOK
        $barang->increment('Stok', $barangKeluar->jumlah);

        $barangKeluar->delete();

        return redirect()
            ->route('barang_keluar.index')
            ->with('success', 'Barang keluar berhasil dihapus');
    }
}
