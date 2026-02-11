<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
public function index(Request $request)
{
    $query = Kategori::query();

    // SEARCH
    if ($request->filled('search')) {
        $query->where('NamaKategori', 'like', '%' . $request->search . '%')
              ->orWhere('Deskripsi', 'like', '%' . $request->search . '%');
    }

    // ✅ FIX PENTING: pakai paginate, BUKAN get()
    $kategoris = $query->paginate(10)->withQueryString();

    return view('kategoris.index', compact('kategoris'));
}



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('kategoris.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'NamaKategori' => 'required',
            'Deskripsi' => 'required',
        ]);
        Kategori::create([
            'NamaKategori' => $request->NamaKategori,
            'Deskripsi' => $request->Deskripsi,
        ]);
        return redirect('/kategoris')
                ->with('success', 'Data kategori berhasil disimpan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($kategori)
    {
        $kategori = Kategori::findOrFail($kategori);
        return view('kategoris.edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

public function update(Request $request, $kategori)
{
    $request->validate([
        'NamaKategori' => 'required',
        'Deskripsi'    => 'required',
    ]);

    $data = Kategori::findOrFail($kategori);
    $data->update([
        'NamaKategori' => $request->NamaKategori,
        'Deskripsi'    => $request->Deskripsi,
    ]);

    return redirect('/kategoris')
            ->with('success', 'Data kategori berhasil diperbarui');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 public function destroy($kategori)
{
    $data = Kategori::findOrFail($kategori);
    $data->delete();

    return redirect('/kategoris')
            ->with('success', 'Data kategori berhasil dihapus');
}
}
