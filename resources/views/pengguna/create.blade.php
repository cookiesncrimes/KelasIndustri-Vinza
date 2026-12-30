@extends('layouts.app')
@section('title','Tambah Pengguna | Apotekin')
@section('content')
<div class="page-heading"><h1>Tambah Pengguna</h1><p>Isi informasi pengguna.</p></div><div class="dashboard-welcome"><form action="{{ route('pengguna.store') }}" method="POST">@csrf 
<label>Nama Pengguna</label><input name="name" value="{{ old('name') }}" required>@error('name')<small>{{ $message }}</small>@enderror
<label>Username</label><input name="username" value="{{ old('username') }}" required>@error('username')<small>{{ $message }}</small>@enderror
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>@error('email')<small>{{ $message }}</small>@enderror
<label>Role</label><select name="role" required><option value="Staff" {{ old('role', 'Staff') == 'Staff' ? 'selected' : '' }}>Staff</option><option value="Administrator" {{ old('role', 'Staff') == 'Administrator' ? 'selected' : '' }}>Administrator</option></select>@error('role')<small>{{ $message }}</small>@enderror
<label>Password </label><input type="password" name="password"   required>@error('password')<small>{{ $message }}</small>@enderror
<div style="margin-top:18px"><button type="submit">Simpan</button> <a href="{{ route('pengguna.index') }}">Batal</a></div></form></div>
@endsection
