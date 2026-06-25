@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="container text-center">

        <span class="badge-soft">Data Program MBG</span>

        <h1 class="display-4 mt-3">
            Monitoring Distribusi & Penerima
        </h1>

    </div>
</section>

<!-- STAT -->
<section class="py-5">
    <div class="container">

        <div class="row g-4 text-center">

            <div class="col-md-3"><div class="cardx"><h2 class="text-primary">10K+</h2><p>Penerima</p></div></div>
            <div class="col-md-3"><div class="cardx"><h2 class="text-primary">150</h2><p>Sekolah</p></div></div>
            <div class="col-md-3"><div class="cardx"><h2 class="text-primary">12</h2><p>SPPG</p></div></div>
            <div class="col-md-3"><div class="cardx"><h2 class="text-primary">3.2K</h2><p>Distribusi</p></div></div>

        </div>

    </div>
</section>

<!-- TABLE -->
<section class="py-5 bg-light">
    <div class="container">

        <h3 class="fw-bold text-center mb-4">Distribusi Terbaru</h3>

        <div class="cardx p-0">

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>SPPG</th>
                            <th>Sekolah</th>
                            <th>Penerima</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr><td>01 Juli</td><td>Utara</td><td>SDN 1</td><td>500</td></tr>
                        <tr><td>02 Juli</td><td>Timur</td><td>SMPN 2</td><td>450</td></tr>
                        <tr><td>03 Juli</td><td>Pengandonan</td><td>SMAN 1</td><td>350</td></tr>
                    </tbody>

                </table>
            </div>

        </div>

    </div>
</section>

<!-- IMAGE GRID -->
<section class="py-5">

    <div class="container">

        <h3 class="fw-bold text-center mb-4">Dokumentasi</h3>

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