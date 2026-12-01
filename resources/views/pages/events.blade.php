@extends('layouts.app')

@section('title', 'Event - VolunteerAction.id')

@section('content')
    <section class="events-section" style="padding-top: 130px; min-height: 70vh;">
        <div class="container">
            <div class="row text-center mb-4">
                <div class="col-lg-8 mx-auto">
                    <h1 class="section-title h2 mb-4">Semua Event Volunteer</h1>
                    <p class="section-subtitle mb-4">Pilih aktivitas kerelawanan sesuai minat, lokasi, dan isu yang kamu sukai</p>
                    <a href="{{ route('events.create') }}" class="btn-view-more">
                        <i class="fas fa-plus me-2"></i>Buat Event
                    </a>
                </div>
            </div>

            <div class="row g-4 mb-5">
                @forelse($events as $event)
                    @include('partials.event-card')
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Tidak ada event yang tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
