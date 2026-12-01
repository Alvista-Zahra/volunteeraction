@extends('layouts.app')

@section('title', 'Tentang - VolunteerAction.id')

@section('content')
    <section class="features" style="padding-top: 130px; min-height: 70vh;">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h1 class="section-title h2 mb-4">Tentang VolunteerAction.id</h1>
                    <p class="section-subtitle">Platform digital yang menghubungkan para relawan dengan berbagai kegiatan sosial dan kemanusiaan di seluruh Indonesia</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach([
                    ['fa-search', 'Mudah Menemukan', 'Temukan kegiatan volunteer yang sesuai dengan minat, keahlian, dan lokasi Anda dengan sistem pencarian yang canggih'],
                    ['fa-shield-alt', 'Terpercaya & Aman', 'Semua organisasi dan kegiatan telah diverifikasi untuk memastikan keamanan dan kredibilitas setiap program volunteer'],
                    ['fa-chart-line', 'Dampak Terukur', 'Pantau kontribusi dan dampak positif yang Anda berikan melalui dashboard personal yang informatif'],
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
