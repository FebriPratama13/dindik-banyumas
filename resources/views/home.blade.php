@extends('layouts.public')

@section('title', 'Beranda Utama')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3 text-center">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Selamat Datang di Dinas Pendidikan</h1>
            <h2 class="h4">Kabupaten Banyumas</h2>
            <p class="col-md-8 mx-auto fs-4 mt-3">Mewujudkan pendidikan yang merata, berkualitas, dan berkarakter.</p>
        </div>
    </div>

    <div class="container mt-5">
        <h3 class="mb-4 border-bottom pb-2">Berita Terbaru</h3>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Judul Berita Dummy</h5>
                        <p class="card-text text-muted">Ringkasan singkat dari isi berita akan ditampilkan di sini agar pengunjung tertarik untuk membaca...</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            </div>
    </div>
@endsection