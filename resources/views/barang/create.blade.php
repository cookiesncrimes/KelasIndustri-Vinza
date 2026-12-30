@extends('layouts.app')
@section('title','Tambah Data Obat | Apotekin')
@section('content')
<div class="page-heading"><h1>Tambah Data Obat</h1><p>Isi formulir berikut dengan benar.</p></div>
<div class="dashboard-welcome"><form action="{{ route('barang.store') }}" method="POST">@csrf 
<label>Nama Obat</label><input type="text" name="nama" value="{{ old('nama') }}" required >@error('nama')<small>{{ $message }}</small>@enderror
<label>Kategori</label><input type="text" name="kategori" value="{{ old('kategori') }}" required >@error('kategori')<small>{{ $message }}</small>@enderror
<label>Harga</label><input type="number" name="harga" value="{{ old('harga') }}" required min="0">@error('harga')<small>{{ $message }}</small>@enderror
<label>Stok</label><input type="number" name="stok" value="{{ old('stok') }}" required min="0">@error('stok')<small>{{ $message }}</small>@enderror
<div style="margin-top:18px"><button type="submit">Simpan</button> <a href="{{ route('barang.index') }}">Batal</a></div></form></div>
@endsection
