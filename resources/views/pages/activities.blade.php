@extends('layouts.app')

@section('title', 'Aktivitas Saya - VolunteerAction.id')

@section('content')
    <section class="events-section" style="padding-top: 130px; min-height: 70vh;">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <h1 class="section-title h2 mb-0">Aktivitas Saya</h1>
                <a href="{{ route('events.create') }}" class="btn-view-more"><i class="fas fa-plus me-2"></i>Buat Event</a>
            </div>

            <h2 class="section-title h4 mt-4 mb-3">Event yang Saya Ikuti</h2>
            <div class="row g-4">
                @forelse($diikuti as $event)
                    @include('partials.event-card')
                @empty
                    <div class="col-12">
                        <p class="text-muted">Anda belum mengikuti event apa pun. <a href="{{ route('events') }}">Cari event</a></p>
                    </div>
                @endforelse
            </div>

            <h2 class="section-title h4 mt-5 mb-3">Event yang Saya Buat</h2>
            @if($dibuat->isEmpty())
                <p class="text-muted">Anda belum membuat event.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr><th>Nama Event</th><th>Tanggal</th><th>Relawan</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach($dibuat as $item)
                                <tr>
                                    <td><a href="{{ route('event.register', $item->event_id) }}">{{ $item->nama_event }}</a></td>
                                    <td>{{ $item->tanggal?->translatedFormat('d F Y') }}</td>
                                    <td>{{ $item->peserta_count }}{{ $item->kuota ? ' / ' . $item->kuota : '' }}</td>
                                    <td class="text-end"><a href="{{ route('events.edit', $item) }}" class="btn btn-sm btn-outline-primary">Ubah</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <h2 class="section-title h4 mt-5 mb-3">Event yang Saya Sukai</h2>
            <div class="row g-4 mb-5">
                @forelse($disukai as $event)
                    @include('partials.event-card')
                @empty
                    <div class="col-12"><p class="text-muted">Belum ada event yang disukai.</p></div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
