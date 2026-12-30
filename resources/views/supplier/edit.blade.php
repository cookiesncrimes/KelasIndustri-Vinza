@extends('layouts.app')
@section('title','Edit Data Supplier | Apotekin')
@section('content')
<div class="page-heading"><h1>Edit Data Supplier</h1><p>Isi formulir berikut dengan benar.</p></div>
<div class="dashboard-welcome"><form action="{{ route('supplier.update', $supplier) }}" method="POST">@csrf @method("PUT")
<label>Nama Supplier</label><input type="text" name="nama" value="{{ old('nama', $supplier->nama) }}" required >@error('nama')<small>{{ $message }}</small>@enderror
<label>Alamat</label><textarea name="alamat" required>{{ old('alamat', $supplier->alamat) }}</textarea>@error('alamat')<small>{{ $message }}</small>@enderror
<label>No. Telepon</label><input type="text" name="telepon" value="{{ old('telepon', $supplier->telepon) }}" required >@error('telepon')<small>{{ $message }}</small>@enderror
<div style="margin-top:18px"><button type="submit">Simpan</button> <a href="{{ route('supplier.index') }}">Batal</a></div></form></div>
@endsection
