@extends('layouts.app')
@section('title','Edit Data Pelanggan | Apotekin')
@section('content')
<div class="page-heading"><h1>Edit Data Pelanggan</h1><p>Isi formulir berikut dengan benar.</p></div>
<div class="dashboard-welcome"><form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST">@csrf @method("PUT")
<label>Nama Pelanggan</label><input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required >@error('nama')<small>{{ $message }}</small>@enderror
<label>Alamat</label><textarea name="alamat" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>@error('alamat')<small>{{ $message }}</small>@enderror
<label>No. Telepon</label><input type="text" name="telepon" value="{{ old('telepon', $pelanggan->telepon) }}" required >@error('telepon')<small>{{ $message }}</small>@enderror
<div style="margin-top:18px"><button type="submit">Simpan</button> <a href="{{ route('pelanggan.index') }}">Batal</a></div></form></div>
@endsection
