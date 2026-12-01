@extends('layouts.app')

@section('title', 'Program - VolunteerAction.id')

@section('content')
    <section class="features" style="padding-top: 130px; min-height: 70vh;">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h1 class="section-title h2 mb-4">Program Volunteer Populer</h1>
                    <p class="section-subtitle">Berbagai kategori kegiatan volunteer yang dapat Anda ikuti</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach([
                    ['fa-graduation-cap', 'Pendidikan', 'Mengajar anak-anak, literasi digital, beasiswa, dan program pengembangan keterampilan untuk masyarakat'],
                    ['fa-leaf', 'Lingkungan', 'Penanaman pohon, bersih-bersih pantai, kampanye ramah lingkungan, dan konservasi alam'],
                    ['fa-heart', 'Kesehatan', 'Donor darah, penyuluhan kesehatan, bantuan medis, dan program kesehatan masyarakat'],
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
            <div class="text-center mt-5">
                <a href="{{ route('events') }}" class="btn-view-more">Lihat semua event</a>
            </div>
        </div>
    </section>
@endsection
