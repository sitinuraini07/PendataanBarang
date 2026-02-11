<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BarangMasukExport;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
 public function index(Request $request)
{
    $query = BarangMasuk::with('barang');

    if ($request->filled('search')) {
        $query->whereHas('barang', function ($q) use ($request) {
            $q->where('NamaBarang', 'like', '%' . $request->search . '%');
        });
    }

    $barangMasuk = $query->paginate(10)->withQueryString();

    return view('barang_masuk.index', compact('barangMasuk'));
}


    public function create()
    {
        $barangs = Barang::orderBy('NamaBarang')->get();
        $suppliers = Supplier::orderBy('NamaSupplier')->get();

        return view('barang_masuk.create', compact('barangs', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'     => 'required|exists:barangs,id',
            'supplier_id'   => 'required|exists:suppliers,SupplierID',
            'jumlah'        => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        BarangMasuk::create([
            'barang_id'     => $request->barang_id,
            'supplier_id'   => $request->supplier_id,
            'jumlah'        => $request->jumlah,
            'tanggal_masuk' => $request->tanggal_masuk,
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $barang->increment('Stok', $request->jumlah);

        return redirect()
            ->route('barang_masuk.index')
            ->with('success', 'Barang masuk berhasil ditambahkan');
    }

    public function edit($id)
{
    $barangMasuk = BarangMasuk::findOrFail($id);
    $barangs = Barang::orderBy('NamaBarang')->get();
    $suppliers = Supplier::orderBy('NamaSupplier')->get();

    return view('barang_masuk.edit', compact('barangMasuk', 'barangs', 'suppliers'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'barang_id'     => 'required|exists:barangs,id',
        'supplier_id'   => 'required|exists:suppliers,SupplierID',
        'jumlah'        => 'required|integer|min:1',
        'tanggal_masuk' => 'required|date',
    ]);

    $barangMasuk = BarangMasuk::findOrFail($id);

    // BALIKIN STOK LAMA
    $barang = Barang::findOrFail($barangMasuk->barang_id);
    $barang->increment('Stok', $barangMasuk->jumlah);

    // UPDATE DATA
    $barangMasuk->update([
        'barang_id'     => $request->barang_id,
        'supplier_id'   => $request->supplier_id,
        'jumlah'        => $request->jumlah,
        'tanggal_masuk' => $request->tanggal_masuk,
    ]);

    // TAMBAH STOK BARU
    $barangBaru = Barang::findOrFail($request->barang_id);
    $barangBaru->decrement('Stok', $request->jumlah);

    return redirect()
        ->route('barang_masuk.index')
        ->with('success', 'Data barang masuk berhasil diupdate');
}


     public function show($id)
    {
        $barangMasuk = BarangMasuk::with(['barang', 'supplier'])
            ->findOrFail($id);

        return view('barang_masuk.show', compact('barangMasuk'));
    }


    public function destroy($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);

        // KURANGI STOK BARANG
        $barang = Barang::findOrFail($barangMasuk->barang_id);
        $barang->decrement('Stok', $barangMasuk->jumlah);

        $barangMasuk->delete();

        return redirect()
            ->route('barang_masuk.index')
            ->with('success', 'Data barang masuk berhasil dihapus');
    }

    public function exportPdf()
    {
        $data = BarangMasuk::with(['barang', 'supplier'])->get();

        $pdf = Pdf::loadView('barang_masuk.export_pdf', compact('data'));

        return $pdf->download('laporan-barang-masuk.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(
            new BarangMasukExport,
            'laporan-barang-masuk.xlsx'
        );
    }


}
