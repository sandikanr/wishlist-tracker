<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller {
    public function index() {
        $data = Wishlist::all();
        return response()->json($data); // Mengembalikan JSON sesuai syarat tugas
    }
    public function store(Request $request) 
    {
    // Validasi data yang masuk
    $request->validate([
        'nama_barang' => 'required',
        'harga_target' => 'required|integer',
        'kategori' => 'required'
    ]);

    // Simpan ke Database
    $wishlist = Wishlist::create([
        'nama_barang' => $request->nama_barang,
        'harga_target' => $request->harga_target,
        'kategori' => $request->kategori,
        'tabungan_saat_ini' => 0 // Default mulai dari 0
    ]);

    return response()->json([
        'message' => 'Wishlist berhasil ditambah!',
        'data' => $wishlist
    ], 201);
    }
    public function addSaving(Request $request, $id) 
    {
    // Cari barangnya berdasarkan ID
    $wishlist = Wishlist::findOrFail($id);

    // Validasi input nominal tabungan
    $request->validate([
        'nominal' => 'required|integer|min:1'
    ]);

    // Update jumlah tabungan: tabungan lama + nominal baru
    $wishlist->tabungan_saat_ini += $request->nominal;
    $wishlist->save();

    return response()->json([
        'message' => 'Tabungan berhasil ditambahkan!',
        'data' => $wishlist
    ]);
    }
    public function destroy($id)
    {
    $wishlist = Wishlist::findOrFail($id);
    $wishlist->delete();

    return response()->json([
        'message' => 'Wishlist berhasil dihapus!'
    ]);
    }
    public function summary() 
    {
    $wishlists = Wishlist::all();
    
    $totalTabungan = $wishlists->sum('tabungan_saat_ini');
    $totalTarget = $wishlists->sum('harga_target');
    $jumlahBarang = $wishlists->count();
    $terbeli = $wishlists->filter(function($item) {
        return $item->tabungan_saat_ini >= $item->harga_target;
    })->count();

    return response()->json([
        'total_tabungan' => $totalTabungan,
        'sisa_kekurangan' => $totalTarget - $totalTabungan,
        'jumlah_barang' => $jumlahBarang,
        'terbeli' => $terbeli
    ]);
    }
}
