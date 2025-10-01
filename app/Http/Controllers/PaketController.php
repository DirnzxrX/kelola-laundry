<?php

namespace App\Http\Controllers;
use App\Models\Paket;
use App\Models\Outlet;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $pakets = Paket::with('outlet')->get();
        return view('pakets.index', compact('pakets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
           $outlets = Outlet::all();
        return view('pakets.create', compact('outlets'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'id_outlet' => 'required|exists:outlets,id',
            'jenis' => 'required|string|max:50',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|numeric',
        ]);

        Paket::create($request->all());
        return redirect()->route('pakets.index')->with('success', 'Paket berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('pakets.show',compact('id'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $paket = Paket::findOrFail( $id );
        $outlets = Outlet::all();
        return view('pakets.edit',compact('paket','outlets'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_outlet'=> 'required|exists:outlets,id',
            'jenis' => 'required|string|max:50',
            'nama_paket' => 'required|string|max:100',
            'harga'=> 'required|numeric',
        ]);

        $paket = Paket::findOrFail( $id );
        $paket->update($request->all());
        return redirect()->route('pakets.index')->with('success','paket berhasil di update');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $paket = Paket::findOrFail( $id );
         $paket->delete();
         return redirect()->route('pakets.index')->with('success','paket berhasil di hapus');
    }
}
