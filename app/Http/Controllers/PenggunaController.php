<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
class PenggunaController extends Controller {
 public function index(){ $penggunas=User::latest()->get(); return view('pengguna.index',compact('penggunas')); }
 public function create(){ return view('pengguna.create'); }
 public function store(Request $request){ $data=$request->validate(['name'=>'required|string|max:255','username'=>'required|string|max:100|unique:users,username','email'=>'required|email|unique:users,email','role'=>'required|in:Administrator,Staff','password'=>'required|string|min:8']); $data['password']=\Illuminate\Support\Facades\Hash::make($data['password']); User::create($data); return redirect()->route('pengguna.index')->with('success','Pengguna berhasil ditambahkan.'); }
 public function edit(User $pengguna){ return view('pengguna.edit',compact('pengguna')); }
 public function update(Request $request,User $pengguna){ $data=$request->validate(['name'=>'required|string|max:255','username'=>'required|string|max:100|unique:users,username,'.$pengguna->id,'email'=>'required|email|unique:users,email,'.$pengguna->id,'role'=>'required|in:Administrator,Staff','password'=>'nullable|string|min:8']); if(!empty($data['password'])){$data['password']=\Illuminate\Support\Facades\Hash::make($data['password']);}else{unset($data['password']);} $pengguna->update($data); return redirect()->route('pengguna.index')->with('success','Pengguna berhasil diperbarui.'); }
 public function destroy(User $pengguna){ $pengguna->delete(); return redirect()->route('pengguna.index')->with('success','Pengguna berhasil dihapus.'); }
}
