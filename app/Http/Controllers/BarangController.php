<?php
namespace App\Http\Controllers;
use App\Models\Barang;
use Illuminate\Http\Request;
class BarangController extends Controller {
 public function index() { $barangs = Barang::latest()->get(); return view('barang', compact('barangs')); }
 public function create() { return view('barang.create'); }
 public function store(Request $request) { $data=$request->validate(['nama' => 'required|string|max:255', 'kategori' => 'required|string|max:255', 'harga' => 'required|integer|min:0', 'stok' => 'required|integer|min:0']); Barang::create($data); return redirect()->route('barang.index')->with('success','Data berhasil ditambahkan.'); }
 public function edit(Barang $barang) { return view('barang.edit', compact('barang')); }
 public function update(Request $request, Barang $barang) { $data=$request->validate(['nama' => 'required|string|max:255', 'kategori' => 'required|string|max:255', 'harga' => 'required|integer|min:0', 'stok' => 'required|integer|min:0']); $barang->update($data); return redirect()->route('barang.index')->with('success','Data berhasil diperbarui.'); }
 public function destroy(Barang $barang) { $barang->delete(); return redirect()->route('barang.index')->with('success','Data berhasil dihapus.'); }
}
