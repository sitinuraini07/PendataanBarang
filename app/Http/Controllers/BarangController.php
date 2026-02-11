<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\BarangCreatedMail;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = Barang::with('kategori');

    // 🔍 SEARCH NAMA BARANG
    if ($request->search) {
        $query->where('NamaBarang', 'like', '%' . $request->search . '%');
    }

    // 🗂️ FILTER KATEGORI
    if ($request->kategori) {
        $query->where('KategoriID', $request->kategori);
    }

    // ✅ PAGINATION (FIX ERROR total())
    $barangs = $query
        ->orderBy('NamaBarang', 'asc')
        ->paginate(10)
        ->withQueryString(); // biar search & filter tidak hilang

    $kategoris = Kategori::all();

    return view('barangs.index', compact('barangs', 'kategoris'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('barangs.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'KategoriID' => 'required',
            'NamaBarang' => 'required|string|max:255',
            'Harga'      => 'required|integer',
            'Stok'       => 'required|integer',
            'Foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'Deskripsi'  => 'required'
        ]);

        $data = $request->all();

        // Upload Foto
        if ($request->hasFile('Foto')) {
            $data['Foto'] = $request->file('Foto')->store('barang', 'public');
        }

        // Simpan data
        $barang = Barang::create($data);

        // Kirim email
        Mail::to('dummy@mail.com')->send(
            new BarangCreatedMail($barang)
        );

        return redirect()->route('barangs.index')
                         ->with('success', 'Data barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return view('barangs.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $barang    = Barang::findOrFail($id);
        $kategoris = Kategori::all();

        return view('barangs.edit', compact('barang', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'KategoriID' => 'required',
            'NamaBarang' => 'required|string|max:255',
            'Harga'      => 'required|integer',
            'Stok'       => 'required|integer',
            'Foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'Deskripsi'  => 'required'
        ]);

        $data = $request->all();

        // Update Foto
        if ($request->hasFile('Foto')) {
            if ($barang->Foto) {
                Storage::disk('public')->delete($barang->Foto);
            }
            $data['Foto'] = $request->file('Foto')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('barangs.index')
                         ->with('success', 'Data barang berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        if ($barang->Foto) {
            Storage::disk('public')->delete($barang->Foto);
        }

        $barang->delete();

        return redirect()->route('barangs.index')
                         ->with('success', 'Data barang berhasil dihapus');
    }
}
