<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VolunteerAction.id - Platform Aksi Sukarela Indonesia')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('style.css') }}" rel="stylesheet">
    <link href="{{ asset('events.css') }}" rel="stylesheet">

    @yield('additional-css')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-hands-helping me-2"></i>VolunteerAction.id
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#program">Program</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#events">Event</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle p-0 d-flex align-items-center gap-1" href="#" id="navbarProfile" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun" style="background: none;">
                                <span class="profile-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                    <i class="fas fa-user" style="font-size:22px;"></i>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarProfile">
                                <li>
                                    <span class="dropdown-item-text text-center">
                                        <strong>{{ auth()->user()->name }}</strong><br>
                                        <small>{{ auth()->user()->email }}</small>
                                    </span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('activities') }}">Aktivitas Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('events.create') }}">Buat Event</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @foreach(['success' => 'success', 'error' => 'danger'] as $kunci => $warna)
            @if(session($kunci))
                <div class="alert alert-{{ $warna }} alert-dismissible fade show position-fixed start-50 translate-middle-x shadow"
                     role="alert" style="top: 100px; z-index: 1050; width: min(92vw, 520px);">
                    {{ session($kunci) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        @endforeach

        @yield('content')
    </main>

    <!-- Footer -->
    <footer id="kontak" class="footer">
        <div class="container">
            <div class="row justify-content-md-center justify-content-start">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-hands-helping me-2"></i>VolunteerAction.id</h5>
                    <p>Platform digital terdepan untuk menghubungkan volunteer dengan kegiatan sosial dan kemanusiaan di Indonesia.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}#home">Beranda</a></li>
                        <li><a href="{{ route('home') }}#tentang">Tentang</a></li>
                        <li><a href="{{ route('home') }}#program">Program</a></li>
                        <li><a href="{{ route('events') }}">Event</a></li>
                        @auth
                        <li><a href="{{ route('activities') }}">Aktivitas Saya</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Kontak</h5>
                    <p><i class="fas fa-envelope me-2"></i>info@volunteeraction.id</p>
                    <p><i class="fas fa-phone me-2"></i>+62 21 1234 5678</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i>Yogyakarta, Indonesia</p>
                </div>
            </div>
            <hr style="border-color: var(--primary-blue); opacity: 0.3;">
            <div class="row">
                <div class="col-12 text-center">
                    <p>&copy; 2025 VolunteerAction.id. Hak Cipta Dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId.length < 2) return;
                    const target = document.querySelector(targetId);
                    
                    if (target) {
                        const navbarHeight = 80;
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
        });
    </script>
    
    @yield('additional-js')
    @stack('scripts')
</body>
</html>