@extends('layouts.app')
@section('title','Data Obat | Apotekin')
@section('content')
<div class="page-heading"><h1>Data Obat</h1><p>Kelola informasi barang Apotekin.</p></div>
<div class="dashboard-welcome">
@if(session('success'))<p class="success-message">{{ session('success') }}</p>@endif
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap"><h2>Daftar Obat</h2><a class="crud-button" href="{{ route('barang.create') }}">+ Tambah Data</a></div>
<div style="overflow-x:auto"><table><thead><tr><th>No.</th><th>Nama Obat</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
@forelse($barangs as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item->nama }}</td><td>{{ $item->kategori }}</td><td>{{ $item->harga }}</td><td>{{ $item->stok }}</td><td><a href="{{ route('barang.edit',$item->id) }}">Edit</a> <form action="{{ route('barang.destroy',$item->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="6">Belum ada data.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
