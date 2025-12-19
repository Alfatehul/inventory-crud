<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventaris = Inventaris::all();
        return view('inventaris.index', compact('inventaris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventaris.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:inventaris',
            'kategori'    => 'required',
            'jumlah'      => 'required|numeric',
            'kondisi'     => 'required',
            'lokasi'      => 'required',
        ]);

        Inventaris::create($request->all());

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $inventaris = Inventaris::findOrFail($id);
        return view('inventaris.edit', compact('inventaris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'nama_barang' => 'required',
        'kode_barang' => 'required',
        'kategori'    => 'required',
        'jumlah'      => 'required|numeric',
        'kondisi'     => 'required',
        'lokasi'      => 'required',
    ]);

    $inventaris = Inventaris::findOrFail($id);
    $inventaris->update($request->all());

    return redirect()
        ->route('inventaris.index')
        ->with('success', 'Data inventaris berhasil diupdate');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $inventaris = Inventaris::findOrFail($id);
        $inventaris->delete();

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus');
    }
}
