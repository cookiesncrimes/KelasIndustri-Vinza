@extends('layouts.app')
@section('title','Data Pengguna | Apotekin')
@section('content')
<div class="page-heading"><h1>Data Pengguna</h1><p>Informasi pengguna sistem Apotekin.</p></div><div class="dashboard-welcome">
@if(session('success'))<p>{{ session('success') }}</p>@endif
<div style="display:flex;justify-content:space-between;align-items:center"><h2>Daftar Pengguna</h2><a class="crud-button" href="{{ route('pengguna.create') }}">+ Tambah Pengguna</a></div>
<div style="overflow-x:auto"><table><thead><tr><th>No.</th><th>Nama Pengguna</th><th>Username</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead><tbody>
@forelse($penggunas as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item->name }}</td><td>{{ $item->username ?? '-' }}</td><td>{{ $item->email }}</td><td>{{ $item->role ?? 'Staff' }}</td><td><a href="{{ route('pengguna.edit',$item->id) }}">Edit</a> <form action="{{ route('pengguna.destroy',$item->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="6">Belum ada pengguna.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
