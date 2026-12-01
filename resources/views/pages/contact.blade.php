@extends('layouts.app')

@section('title', 'Kontak - VolunteerAction.id')

@section('content')
    <section class="features" style="padding-top: 130px; min-height: 70vh;">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h1 class="section-title h2 mb-4">Hubungi Kami</h1>
                    <p class="section-subtitle">Punya pertanyaan seputar kegiatan volunteer? Hubungi kami lewat kontak berikut</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach([
                    ['fa-envelope', 'Email', 'info@volunteeraction.id'],
                    ['fa-phone', 'Telepon', '+62 21 1234 5678'],
                    ['fa-map-marker-alt', 'Lokasi', 'Yogyakarta, Indonesia'],
                ] as [$icon, $judul, $teks])
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas {{ $icon }}"></i></div>
                            <h4 class="feature-title">{{ $judul }}</h4>
                            <p>{{ $teks }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
