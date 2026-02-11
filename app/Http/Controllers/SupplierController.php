<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
  public function index(Request $request)
{
    $query = Supplier::query();

    // SEARCH
    if ($request->filled('search')) {
        $query->where('NamaSupplier', 'like', '%' . $request->search . '%')
              ->orWhere('Alamat', 'like', '%' . $request->search . '%')
              ->orWhere('NoTelp', 'like', '%' . $request->search . '%');
    }

    // 🔥 FIX DI SINI
    $suppliers = $query->paginate(10)->withQueryString();

    return view('supplier.index', compact('suppliers'));
}


    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NamaSupplier' => 'required'
        ]);

        Supplier::create($request->all());

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Supplier ditambahkan');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($request->all());

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Supplier berhasil diupdate');
    }

    public function destroy($id)
    {
        Supplier::destroy($id);

        return redirect()
            ->back()
            ->with('success', 'Supplier dihapus');
    }
}