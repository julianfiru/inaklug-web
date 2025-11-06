@extends('layouts.app')

@section('title', 'Hubungi Kami - Inaklug Indonesia')

@section('content')

<!-- Section 1: Hero Banner Hubungi Kami -->
<!-- Hero Section -->
<section class="inner-hero-section">
    <div class="inner-hero-image">
        <img src="{{ asset('images/becak.png') }}" alt="Hubungi Kami" class="w-100">
        <div class="inner-hero-overlay">
            <div class="container">
                <h1 class="inner-hero-title">HUBUNGI KAMI</h1>
            </div>
        </div>
    </div>
</section>

<!-- Kirim Pesan Section -->
<section class="kirim-pesan-section">
    <div class="container">
        <h2 class="kirim-pesan-title">KIRIM PESAN</h2>

        {{-- ✅ Alert Success - Hijau dengan Icon --}}
        @if(session('success'))
        <div class="alert alert-success alert-custom" role="alert">
            <div class="alert-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </svg>
            </div>
            <div class="alert-content">
                <strong>Berhasil!</strong> {{ session('success') }}
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                <span>&times;</span>
            </button>
        </div>
        @endif

        {{-- ✅ Alert Error - Merah dengan Icon --}}
        @if($errors->any())
        <div class="alert alert-danger alert-custom" role="alert">
            <div class="alert-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z"/>
                </svg>
            </div>
            <div class="alert-content">
                <strong>Perhatian!</strong>
                @if($errors->has('captcha'))
                    {{ $errors->first('captcha') }}
                @else
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                        @if (!$loop->last)<br>@endif
                    @endforeach
                @endif
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                <span>&times;</span>
            </button>
        </div>
        @endif

        <form action="{{ route('hubungi.kirim') }}" method="POST" id="contactForm">
            @csrf
            
            <!-- Form fields tetap sama -->
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Nama<span>*</span></label>
                        <input type="text" 
                               class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" 
                               name="nama" 
                               placeholder="Nama Lengkap Anda"
                               value="{{ old('nama') }}"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">E-Mail<span>*</span></label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               placeholder="Alamat E-mail Anda"
                               value="{{ old('email') }}"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="perusahaan">Perusahaan / Organisasi</label>
                        <input type="text" 
                               class="form-control @error('perusahaan') is-invalid @enderror" 
                               id="perusahaan" 
                               name="perusahaan" 
                               placeholder="Nama Perusahaan / Organisasi"
                               value="{{ old('perusahaan') }}">
                        @error('perusahaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="telepon">Telepon</label>
                        <input type="tel" 
                            class="form-control @error('telepon') is-invalid @enderror" 
                            id="telepon" 
                            name="telepon" 
                            placeholder="Nomor Telepon Anda"
                            value="{{ old('telepon') }}"
                            pattern="[0-9+\-\s()]+"
                            title="Hanya angka, +, -, spasi, dan tanda kurung yang diperbolehkan"
                            oninput="this.value = this.value.replace(/[^0-9+\-\s()]/g, '')">
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="isi_pesan">Isi Pesan<span>*</span></label>
                <textarea class="form-control @error('isi_pesan') is-invalid @enderror" 
                          id="isi_pesan" 
                          name="isi_pesan" 
                          rows="8" 
                          placeholder="Isi pesan Anda"
                          required>{{ old('isi_pesan') }}</textarea>
                @error('isi_pesan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Captcha -->
                <div class="captcha-wrapper">
                    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                </div>

                <!-- Button di tengah -->
                <div class="text-center">
                    <button type="submit" class="btn-kirim-pesan" id="submitBtn">
                        KIRIM PESAN
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Rest of the page... -->

<!-- Divider -->
<div class="container">
    <div class="section-divider"></div>
</div>

<!-- Lokasi Kami Section -->
<section class="lokasi-section">
    <div class="container">
        <h2 class="lokasi-title">LOKASI KAMI</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="kantor-box">
                    <h3>KANTOR PUSAT</h3>
                    <p>Gedung Ir. H. M. Suseno - Jl. R.P. Soeroso No.6, Menteng, Jakarta Pusat</p>
                    <p><strong>Phone :</strong> (+62 21) 398 38706</p>
                    <p><strong>Fax :</strong> (+62 21) 316 1701</p>
                    <p><strong>Hotline :</strong> +6281519040071 / +6281 1998 167</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="kantor-box">
                    <h3>KANTOR CABANG</h3>
                    <p>Gedung Ir. H. M. Suseno - Jl. R.P. Soeroso No.6, Menteng, Jakarta Pusat</p>
                    <p><strong>Phone :</strong> (+62 21) 398 38706</p>
                    <p><strong>Fax :</strong> (+62 21) 316 1701</p>
                    <p><strong>Hotline :</strong> +6281519040071 / +6281 1998 167</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection