
@extends('layouts.app')

@section('title', 'Home | Apotekin')

@section('content')
    <section class="hero">
        <div class="hero-text">
            <p class="subtitle">SELAMAT DATANG DI</p>
            <h1>Apotekin</h1>
            <p>
                Kami menyediakan informasi obat-obatan
                untuk membantu pengelolaan apotek dengan
                lebih mudah dan teratur.
            </p>
            <a href="/barang" class="btn">Lihat Data Obat</a>
        </div>

        <div class="hero-icon">✚</div>
    </section>

    <section class="feature-grid">
        <div class="feature-card">
            <h3>Obat Berkualitas</h3>
            <p>Informasi obat tersusun dengan rapi.</p>
        </div>

        <div class="feature-card">
            <h3>Data Terorganisir</h3>
            <p>Data harga dan stok mudah diperiksa.</p>
        </div>

        <div class="feature-card">
            <h3>Pelayanan Ramah</h3>
            <p>Mendukung pengelolaan apotek.</p>
        </div>
    </section>
@endsection
