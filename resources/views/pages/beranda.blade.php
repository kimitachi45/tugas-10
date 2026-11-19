@extends('layouts.master')

@section('content')
<h1>Selamat Datang</h1>
<hr>

<div class="card">
    <div class="card-header">Beranda</div>
    <div class="card-body">
        <h5 class="card-title">Toko Makanan Kami</h5>
        <p class="card-text">
            Selamat datang di website toko kami. Lihat berbagai produk makanan
            pilihan pada halaman produk.
        </p>
        <a href="/product" class="btn btn-primary">Lihat Produk</a>
    </div>
</div>
@endsection
