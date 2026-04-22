<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\User;

class BusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::select('nama', 'alamat', 'no_hp', 'kota', 'provinsi', 'tahun_program')->get();
        $businesses = Business::select('nama_usaha', 'kategori_usaha', 'jenis_produk')->get();
        
        return view('business.create', compact('users', 'businesses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    Business::create([
        'user_id' => 1, // sementara hardcode dulu
        'nama_usaha' => $request->nama_usaha,
        'kategori_usaha' => $request->kategori_usaha,
        'jenis_produk' => $request->jenis_produk,
    ]);

    return redirect('/business');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
