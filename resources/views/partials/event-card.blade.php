@php($disukai = auth()->check() && auth()->user()->menyukai($event))
<div class="col-lg-3 col-md-6">
    <div class="event-card" data-category="event">
        <div class="event-image">
            <img src="{{ $event->gambar_url }}" alt="{{ $event->nama_event }}" class="img-fluid"
                 onerror="this.onerror=null;this.src='{{ asset('images/event-placeholder.svg') }}'">
            @if($event->sudahSelesai())
                <div class="event-badge bg-secondary">Selesai</div>
            @else
                <div class="event-badge event-badge-red">Event</div>
            @endif

            @auth
                <button type="button" class="like-btn {{ $disukai ? 'liked' : '' }}" data-url="{{ route('event.like', $event) }}"
                        aria-label="Sukai {{ $event->nama_event }}" aria-pressed="{{ $disukai ? 'true' : 'false' }}">
                    <i class="{{ $disukai ? 'fas' : 'far' }} fa-heart"></i>
                </button>
            @else
                <a class="like-btn text-decoration-none" href="{{ route('login') }}" aria-label="Masuk untuk menyukai event">
                    <i class="far fa-heart"></i>
                </a>
            @endauth
        </div>
        <div class="event-content">
            <h5 class="event-title">
                <a style="color: #2C5282; text-decoration: none;" href="{{ route('event.register', ['event_id' => $event->event_id]) }}">
                    {{ $event->nama_event }}
                </a>
            </h5>
            <p class="event-organizer">{{ $event->organizer?->name }}</p>
            <div class="event-tag">
                <span class="tag-label">{{ $event->kategori?->nama_kategori }}</span>
            </div>
            <div class="event-details">
                <div class="event-detail-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>{{ $event->tanggal?->translatedFormat('d F Y') }}</span>
                </div>
                <div class="event-detail-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $event->lokasi }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        document.querySelectorAll('button.like-btn').forEach(btn => {
            btn.addEventListener('click', async function () {
                this.disabled = true;
                try {
                    const res = await fetch(this.dataset.url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                    });
                    if (!res.ok) throw new Error(res.status);
                    const { liked } = await res.json();

                    // Samakan semua kartu event yang sama di halaman ini
                    document.querySelectorAll('button.like-btn[data-url="' + this.dataset.url + '"]').forEach(el => {
                        el.classList.toggle('liked', liked);
                        el.setAttribute('aria-pressed', liked);
                        el.querySelector('i').classList.toggle('fas', liked);
                        el.querySelector('i').classList.toggle('far', !liked);
                    });
                } catch (e) {
                    alert('Gagal menyimpan. Muat ulang halaman lalu coba lagi.');
                } finally {
                    this.disabled = false;
                }
            });
        });
    </script>
    @endpush
@endonce
