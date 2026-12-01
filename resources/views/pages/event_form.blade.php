@extends('layouts.app')

@php($baru = ! $event->exists)

@section('title', ($baru ? 'Buat Event' : 'Ubah Event') . ' - VolunteerAction.id')

@section('content')
    <section class="events-section" style="padding-top: 130px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h1 class="section-title h3 mb-4">{{ $baru ? 'Buat Event Baru' : 'Ubah Event' }}</h1>

                            <form action="{{ $baru ? route('events.store') : route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @unless($baru) @method('PUT') @endunless

                                <div class="mb-3">
                                    <label for="nama_event" class="form-label">Nama Event</label>
                                    <input type="text" id="nama_event" name="nama_event" maxlength="255" required
                                           class="form-control @error('nama_event') is-invalid @enderror"
                                           value="{{ old('nama_event', $event->nama_event) }}">
                                    @error('nama_event') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="kategori_id" class="form-label">Kategori</label>
                                        <select id="kategori_id" name="kategori_id" required class="form-select @error('kategori_id') is-invalid @enderror">
                                            <option value="">Pilih kategori</option>
                                            @foreach($kategori as $item)
                                                <option value="{{ $item->kategori_id }}" @selected(old('kategori_id', $event->kategori_id) == $item->kategori_id)>{{ $item->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input type="date" id="tanggal" name="tanggal" required
                                               class="form-control @error('tanggal') is-invalid @enderror"
                                               value="{{ old('tanggal', $event->tanggal?->format('Y-m-d')) }}">
                                        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="lokasi" class="form-label">Lokasi</label>
                                        <input type="text" id="lokasi" name="lokasi" maxlength="150" required
                                               class="form-control @error('lokasi') is-invalid @enderror"
                                               value="{{ old('lokasi', $event->lokasi) }}">
                                        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="provinsi" class="form-label">Provinsi</label>
                                        <select id="provinsi" name="provinsi" required class="form-select @error('provinsi') is-invalid @enderror">
                                            <option value="">Pilih provinsi</option>
                                            @foreach(config('wilayah.provinsi') as $provinsi)
                                                <option value="{{ $provinsi }}" @selected(old('provinsi', $event->provinsi) === $provinsi)>{{ $provinsi }}</option>
                                            @endforeach
                                        </select>
                                        @error('provinsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="kuota" class="form-label">Kuota Relawan <span class="text-muted">(kosongkan jika tidak dibatasi)</span></label>
                                    <input type="number" id="kuota" name="kuota" min="1" max="100000"
                                           class="form-control @error('kuota') is-invalid @enderror"
                                           value="{{ old('kuota', $event->kuota) }}">
                                    @error('kuota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi</label>
                                    <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="5000"
                                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                                    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="gambar" class="form-label">Foto Event <span class="text-muted">(JPG, PNG, atau WEBP, maksimal 2 MB)</span></label>
                                    @unless($baru)
                                        <img src="{{ $event->gambar_url }}" alt="Foto saat ini" class="d-block rounded mb-2" style="height: 120px;">
                                    @endunless
                                    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                                           class="form-control @error('gambar') is-invalid @enderror">
                                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">{{ $baru ? 'Terbitkan Event' : 'Simpan Perubahan' }}</button>
                                <a href="{{ $baru ? route('events') : route('event.register', $event->event_id) }}" class="btn btn-link">Batal</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
