@extends('layouts.app')

@section('title', 'Layanan Kami - Inaklug Indonesia')

@section('content')

<!-- Section 1: Hero Banner Layanan Kami -->
<!-- Hero Section -->
<section class="inner-hero-section">
    <div class="inner-hero-image">
        <img src="{{ asset('images/gatescambride.png') }}" alt="Layanan Kami" class="w-100">
        <div class="inner-hero-overlay">
            <div class="container">
                <h1 class="inner-hero-title">LAYANAN KAMI</h1>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Daftar Layanan Kami -->
<section class="layanan-list-section py-5">
  <div class="layanan-container">
    <div class="row g-4">
      <!-- Layanan 1 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="layanan-card">
          <img src="{{ asset('images/bachelor.png') }}" alt="Studi S1 - Bachelor" class="w-100">
          <div class="layanan-overlay">
            <h3>Studi S1 - Bachelor</h3>
          </div>
        </div>
      </div>

      <!-- Layanan 2 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="layanan-card">
          <img src="{{ asset('images/master.png') }}" alt="Studi S2 - Master" class="w-100">
          <div class="layanan-overlay">
            <h3>Studi S2 - Master</h3>
          </div>
        </div>
      </div>

      <!-- Layanan 3 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="layanan-card">
          <img src="{{ asset('images/phd.jpg') }}" alt="Studi S3 - Ph.D" class="w-100">
          <div class="layanan-overlay">
            <h3>Studi S3 - Ph.D</h3>
          </div>
        </div>
      </div>

      <!-- Layanan 4 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="layanan-card">
          <img src="{{ asset('images/bahasajerman.png') }}" alt="Kursus Bahasa Asing" class="w-100">
          <div class="layanan-overlay">
            <h3>Kursus Bahasa Asing</h3>
          </div>
        </div>
      </div>

      <!-- Layanan 5 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="layanan-card">
          <img src="{{ asset('images/studytour.png') }}" alt="Study Tour" class="w-100">
          <div class="layanan-overlay">
            <h3>Study Tour</h3>
          </div>
        </div>
      </div>

      <!-- Layanan 6 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="layanan-card">
          <img src="{{ asset('images/ausbildung.jpg') }}" alt="Ausbildung" class="w-100">
          <div class="layanan-overlay">
            <h3>Ausbildung</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Divider: Between Layanan and Hubungi Kami -->
<div class="container">
    <div class="section-divider"></div>
</div>

<!-- Section 3: Hubungi Kami -->
<div class="container">
    <div class="section-divider"></div>
</div>

<!-- Section 6: Hubungi Kami -->
<section id="hubungi" class="hubungi-section py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">HUBUNGI KAMI</h2>
        
        <div class="text-center mb-4">
            <h4>KANTOR PUSAT</h4>
            <p>Gedung Ir. H. M. Suseno - Jl. R.P. Soeroso No.6, Menteng, Jakarta Pusat</p>
            <p>Phone : 085286754052</p>
        </div>
        
        <!-- Button Container - Simplified -->
        <div class="row justify-content-center">
            <div class="col-md-4">
                <a href="#" class="btn btn-lokasi">LOKASI KAMI</a>
            </div>
            <div class="col-md-4">
                <a href="#" class="btn btn-pesan">KIRIM PESAN</a>
            </div>
        </div>
    </div>
</section>

@endsection