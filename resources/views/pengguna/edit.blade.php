@extends('layouts.app')
@section('title','Edit Pengguna | Apotekin')
@section('content')
<div class="page-heading"><h1>Edit Pengguna</h1><p>Isi informasi pengguna.</p></div><div class="dashboard-welcome"><form action="{{ route('pengguna.update',$pengguna) }}" method="POST">@csrf @method("PUT")
<label>Nama Pengguna</label><input name="name" value="{{ old('name', $pengguna->name) }}" required>@error('name')<small>{{ $message }}</small>@enderror
<label>Username</label><input name="username" value="{{ old('username', $pengguna->username) }}" required>@error('username')<small>{{ $message }}</small>@enderror
<label>Email</label><input type="email" name="email" value="{{ old('email', $pengguna->email) }}" required>@error('email')<small>{{ $message }}</small>@enderror
<label>Role</label><select name="role" required><option value="Staff" {{ old('role', $pengguna->role) == 'Staff' ? 'selected' : '' }}>Staff</option><option value="Administrator" {{ old('role', $pengguna->role) == 'Administrator' ? 'selected' : '' }}>Administrator</option></select>@error('role')<small>{{ $message }}</small>@enderror
<label>Password (kosongkan jika tidak diubah)</label><input type="password" name="password"  >@error('password')<small>{{ $message }}</small>@enderror
<div style="margin-top:18px"><button type="submit">Simpan</button> <a href="{{ route('pengguna.index') }}">Batal</a></div></form></div>
@endsection
