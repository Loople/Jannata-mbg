@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="container text-center">

        <span class="badge-soft">Program Nasional MBG</span>

        <h1 class="display-4 mt-3">
            Makan Bergizi Gratis Untuk Indonesia Sehat
        </h1>

        <p class="mt-3 mx-auto" style="max-width:750px;">
            Sistem distribusi makanan bergizi berbasis digital untuk mendukung kesehatan siswa Indonesia.
        </p>

        <div class="mt-4">
            <a href="{{ route('info') }}" class="btn btn-main">Lihat Data</a>
        </div>

    </div>
</section>

<!-- FEATURE -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="cardx text-center">
                    <i class="bi bi-heart-pulse fs-2 text-primary"></i>
                    <h5 class="mt-3">Kesehatan</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="cardx text-center">
                    <i class="bi bi-book fs-2 text-primary"></i>
                    <h5 class="mt-3">Pendidikan</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="cardx text-center">
                    <i class="bi bi-graph-up fs-2 text-primary"></i>
                    <h5 class="mt-3">Pertumbuhan</h5>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- IMAGE PREVIEW -->
<section class="py-5 bg-light">
    <div class="container">

        <h2 class="fw-bold text-center mb-4">Galeri Preview</h2>

        <div class="row g-4">

            @for($i=1;$i<=6;$i++)
            <div class="col-6 col-md-4">

                <div class="img-box">
                    <img src="{{ asset('images/gallery'.$i.'.jpg') }}">
                </div>

            </div>
            @endfor

        </div>

    </div>
</section>

@endsection