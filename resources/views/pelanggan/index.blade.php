@extends('layouts.app')
@section('title','Data Pelanggan | Apotekin')
@section('content')
<div class="page-heading"><h1>Data Pelanggan</h1><p>Kelola informasi pelanggan Apotekin.</p></div>
<div class="dashboard-welcome">
@if(session('success'))<p class="success-message">{{ session('success') }}</p>@endif
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap"><h2>Daftar Pelanggan</h2><a class="crud-button" href="{{ route('pelanggan.create') }}">+ Tambah Data</a></div>
<div style="overflow-x:auto"><table><thead><tr><th>No.</th><th>Nama Pelanggan</th><th>Alamat</th><th>No. Telepon</th><th>Aksi</th></tr></thead><tbody>
@forelse($pelanggans as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item->nama }}</td><td>{{ $item->alamat }}</td><td>{{ $item->telepon }}</td><td><a href="{{ route('pelanggan.edit',$item->id) }}">Edit</a> <form action="{{ route('pelanggan.destroy',$item->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
