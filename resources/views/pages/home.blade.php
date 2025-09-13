@extends('layouts.app')

@section('title', 'VolunteerAction.id - Platform Aksi Sukarela Indonesia')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content animate-fade-in">
                    <h1>Bersama Membangun Indonesia Melalui Aksi Nyata</h1>
                    <p>Platform digital yang menghubungkan para relawan dengan berbagai kegiatan sosial dan kemanusiaan di seluruh Indonesia</p>
                    <a class="btn btn-hero" href="#events" onclick="showLoginAlert()">
                        <i class="fas fa-rocket me-2"></i>Mulai Bervolunteer
                    </a>
                </div>
                <div class="col-lg-6 text-center animate-slide-in">
                    <div class="hero-image">
                        <i class="fas fa-users" style="font-size: 15rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="tentang" class="features">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title mb-4">Mengapa VolunteerAction.id?</h2>
                    <p class="section-subtitle">Platform terpercaya untuk menghubungkan hati yang ingin berbagi dengan aksi nyata yang berdampak</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4 class="feature-title">Mudah Menemukan</h4>
                        <p>Temukan kegiatan volunteer yang sesuai dengan minat, keahlian, dan lokasi Anda dengan sistem pencarian yang canggih</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="feature-title">Terpercaya & Aman</h4>
                        <p>Semua organisasi dan kegiatan telah diverifikasi untuk memastikan keamanan dan kredibilitas setiap program volunteer</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="feature-title">Dampak Terukur</h4>
                        <p>Pantau kontribusi dan dampak positif yang Anda berikan melalui dashboard personal yang informatif</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($statistics['userCount']) }}</span>
                        <div class="stat-label">Volunteer Aktif</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($statistics['organizerCount']) }}</span>
                        <div class="stat-label">Organisasi Partner</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($statistics['eventCount']) }}</span>
                        <div class="stat-label">Program Tersedia</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($statistics['provincesReached']) }}</span>
                        <div class="stat-label">Provinsi Terjangkau</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="program" class="features">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title mb-4">Program Volunteer Populer</h2>
                    <p class="section-subtitle">Berbagai kategori kegiatan volunteer yang dapat Anda ikuti</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4 class="feature-title">Pendidikan</h4>
                        <p>Mengajar anak-anak, literasi digital, beasiswa, dan program pengembangan keterampilan untuk masyarakat</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h4 class="feature-title">Lingkungan</h4>
                        <p>Penanaman pohon, bersih-bersih pantai, kampanye ramah lingkungan, dan konservasi alam</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4 class="feature-title">Kesehatan</h4>
                        <p>Donor darah, penyuluhan kesehatan, bantuan medis, dan program kesehatan masyarakat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="events-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title mb-4">Banyak Aktivitas Butuh Bantuan Kamu</h2>
                    <p class="section-subtitle">Pilih aktivitas kerelawanan sesuai minat, lokasi, dan isu yang kamu sukai</p>
                </div>
            </div>

            <!-- Event Filter Tabs -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="event-tabs">
                        <button class="event-tab active" data-filter="all">Event</button>
                    </div>
                </div>
            </div>

            <!-- Events Grid -->
            <div class="row g-4 mb-5">
                @forelse($events as $event)
                    <div class="col-lg-3 col-md-6">
                        <div class="event-card" data-category="event">
                            <div class="event-image">
                                <img src="{{ $event['gambar'] }}" alt="{{ $event['nama_event'] }}" class="img-fluid">
                                <div class="event-badge event-badge-red">Event</div>
                                <div class="like-btn">
                                    <i class="far fa-heart"></i>
                                </div>
                            </div>
                            <div class="event-content">
                                <h5 class="event-title">
                                    <a style="color: #2C5282; text-decoration: none;" href="{{ route('event.register', ['event_id' => $event['event_id']]) }}">
                                        {{ $event['nama_event'] }}
                                    </a>
                                </h5>
                                <p class="event-organizer">{{ $event['nama_organizer'] }}</p>
                                <div class="event-tag">
                                    <span class="tag-label">{{ $event['nama_kategori'] }}</span>
                                </div>
                                <div class="event-details">
                                    <div class="event-detail-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>{{ $event['tanggal'] }}</span>
                                    </div>
                                    <div class="event-detail-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>{{ $event['lokasi'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Tidak ada event yang tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId.length > 1 && document.querySelector(targetId)) {
                    e.preventDefault();
                    const target = document.querySelector(targetId);
                    // Ambil tinggi navbar yang fixed
                    const navbar = document.querySelector('.navbar');
                    const navbarHeight = navbar ? navbar.offsetHeight : 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'linear-gradient(135deg, rgba(107, 163, 229, 0.95) 0%, rgba(168, 208, 240, 0.95) 100%)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, var(--primary-blue) 0%, var(--soft-blue) 100%)';
                navbar.style.backdropFilter = 'none';
            }
        });

        // Like button functionality
        const likeBtns = document.querySelectorAll('.like-btn');
        likeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('far')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    this.classList.add('liked');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    this.classList.remove('liked');
                }
            });
        });
    });

    function showLoginAlert() {
        alert('Silakan login terlebih dahulu untuk mulai bervolunteer.');
        window.location.href = "{{ route('login') }}";
    }
</script>
@endpush