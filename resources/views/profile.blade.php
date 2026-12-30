
@extends('layouts.app')

@section('title', 'Profile | Apotekin')

@section('content')
    <section class="page-heading">
        <div>
            <p class="subtitle">INFORMASI PENGGUNA</p>
            <h1>Profile</h1>
            <p>Informasi profil pengelola aplikasi.</p>
        </div>
    </section>

    <section class="profile-layout">
        <div class="profile-card">
            <h2>Vinza Dwi Cahya Ningtias</h2>
            <p class="profile-role">Administrator</p>
            <span class="status available">Pengguna Aktif</span>
        </div>

        <div class="content-card profile-details">
            <h2>Informasi Pengguna</h2>

            <div class="profile-row">
                <span>Nama</span>
                <strong>Vinza Dwi Cahya Ningtias</strong>
            </div>

            <div class="profile-row">
                <span>Kelas</span>
                <strong>XI RPL</strong>
            </div>

            <div class="profile-row">
                <span>Absen</span>
                <strong>08</strong>
            </div>

            <div class="profile-row">
                <span>Jurusan</span>
                <strong>Rekayasa Perangkat Lunak</strong>
            </div>

            <div class="profile-row">
                <span>Aplikasi</span>
                <strong>Apotekin</strong>
            </div>
        </div>
    </section>
@endsection