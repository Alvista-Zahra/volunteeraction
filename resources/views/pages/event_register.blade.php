@extends('layouts.app')

@section('title', $event->nama_event . ' - VolunteerAction.id')

@section('content')
    <section class="events-section" style="padding-top: 130px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <img src="{{ $event->gambar_url }}" alt="{{ $event->nama_event }}" class="card-img-top" style="height: 320px; object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ asset('images/event-placeholder.svg') }}'">
                        <div class="card-body p-4">
                            <span class="tag-label">{{ $event->kategori?->nama_kategori }}</span>
                            <h1 class="section-title h3 mt-3">{{ $event->nama_event }}</h1>
                            <p class="event-organizer">{{ $event->organizer?->name }}</p>

                            <div class="event-detail-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>{{ $event->tanggal?->translatedFormat('l, d F Y') }}</span>
                            </div>
                            <div class="event-detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ implode(', ', array_filter([$event->lokasi, $event->provinsi])) }}</span>
                            </div>
                            <div class="event-detail-item">
                                <i class="fas fa-users"></i>
                                <span>
                                    {{ $event->peserta_count }} relawan terdaftar
                                    @if($event->kuota) dari kuota {{ $event->kuota }} @endif
                                </span>
                            </div>
                            @if($event->deskripsi)
                                <p class="mt-3" style="white-space: pre-line;">{{ $event->deskripsi }}</p>
                            @endif

                            <hr class="my-4">

                            @if($pemilik)
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('events.edit', $event) }}" class="btn btn-primary">
                                        <i class="fas fa-pen me-2"></i>Ubah Event
                                    </a>
                                    <form action="{{ route('events.destroy', $event) }}" method="POST"
                                          onsubmit="return confirm('Hapus event ini beserta data pendaftarnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger"><i class="fas fa-trash me-2"></i>Hapus</button>
                                    </form>
                                </div>
                            @elseif($event->sudahSelesai())
                                <div class="alert alert-secondary mb-0">
                                    Event ini sudah selesai{{ $terdaftar ? '. Terima kasih sudah ikut berpartisipasi!' : ', pendaftaran ditutup.' }}
                                </div>
                            @elseif($terdaftar)
                                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Anda sudah terdaftar di event ini.</div>
                                <form action="{{ route('event.cancel', $event) }}" method="POST"
                                      onsubmit="return confirm('Batalkan pendaftaran Anda?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">Batalkan Pendaftaran</button>
                                </form>
                            @elseif($event->kuota !== null && $event->peserta_count >= $event->kuota)
                                <div class="alert alert-warning mb-0">Kuota event ini sudah penuh.</div>
                            @else
                                {{-- Tamu diarahkan ke halaman login lalu kembali ke sini --}}
                                <form action="{{ route('event.join', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-hand-paper me-2"></i>{{ auth()->check() ? 'Daftar Jadi Relawan' : 'Masuk untuk Mendaftar' }}
                                    </button>
                                </form>
                            @endif

                            <div class="mt-4">
                                <a href="{{ route('events') }}"><i class="fas fa-arrow-left me-2"></i>Kembali ke daftar event</a>
                            </div>
                        </div>
                    </div>

                    @if($pemilik)
                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-body p-4">
                                <h2 class="section-title h5">Daftar Relawan ({{ $peserta->count() }})</h2>
                                @if($peserta->isEmpty())
                                    <p class="text-muted mb-0">Belum ada yang mendaftar.</p>
                                @else
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Tanggal Daftar</th></tr>
                                            </thead>
                                            <tbody>
                                                @foreach($peserta as $relawan)
                                                    <tr>
                                                        <td>{{ $relawan->name }}</td>
                                                        <td>{{ $relawan->email }}</td>
                                                        <td>{{ $relawan->phone ?: '-' }}</td>
                                                        <td>{{ $relawan->pivot->created_at?->translatedFormat('d M Y') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
