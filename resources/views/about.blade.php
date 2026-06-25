@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="badge-soft">Tentang MBG</span>

                <h1 class="display-4 mt-3">
                    Program Gizi Nasional Indonesia
                </h1>

                <p class="mt-3">
                    MBG adalah sistem distribusi makanan bergizi untuk mendukung kesehatan dan pendidikan.
                </p>

            </div>

            <div class="col-lg-6">
                <div class="img-box">
                    <img src="{{ asset('images/tentang-hero.jpg') }}">
                </div>
            </div>

        </div>

    </div>
</section>

<!-- GRID INFO -->
<section class="py-5">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">
                <div class="cardx text-center">
                    <i class="bi bi-bullseye fs-2 text-primary"></i>
                    <h5>Fokus</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="cardx text-center">
                    <i class="bi bi-people fs-2 text-primary"></i>
                    <h5>Sasaran</h5>
                </div>
            </div>

            <div class="col-md-4">
                <div class="cardx text-center">
                    <i class="bi bi-heart-pulse fs-2 text-primary"></i>
                    <h5>Dampak</h5>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- VISI MISI -->
<section class="py-5 bg-light">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-6">
                <div class="cardx">
                    <h4>Visi</h4>
                    <p>Mewujudkan generasi sehat dan unggul.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="cardx">
                    <h4>Misi</h4>
                    <ul>
                        <li>Gizi seimbang</li>
                        <li>Pendidikan lebih baik</li>
                        <li>Penurunan stunting</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- GALLERY -->
<section class="py-5">

    <div class="container">

        <h3 class="text-center fw-bold mb-4">Dokumentasi</h3>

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