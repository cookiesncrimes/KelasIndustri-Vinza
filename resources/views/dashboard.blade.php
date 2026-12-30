
@extends('layouts.app')

@section('title', 'Dashboard | Apotekin')

@section('content')
<div class="page-heading">
    <h1>Dashboard</h1>
    <p>Selamat datang di Sistem Informasi Apotekin.</p>
</div>

<div class="dashboard-cards">
    <div class="dashboard-card">
        <p>Pengelolaan Obat</p>
        <h2>Data Obat</h2>
        <a href="/obat">Lihat data &rarr;</a>
    </div>

    <div class="dashboard-card">
        <p>Data Pelanggan</p>
        <h2>Pelanggan</h2>
        <a href="/pelanggan">Lihat data &rarr;</a>
    </div>

    <div class="dashboard-card">
        <p>Data Supplier</p>
        <h2>Supplier</h2>
        <a href="/supplier">Lihat data &rarr;</a>
    </div>
</div>

<div class="dashboard-welcome">
    <h2>Selamat Datang di Apotekin</h2>
    <p>
        Apotekin merupakan sistem informasi apotek yang membantu
        pengelolaan data obat, pengguna, pelanggan, dan supplier
        dalam satu tempat.
    </p>
</div>
@endsection
