<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    protected $primaryKey = 'event_id';

    protected $fillable = [
        'nama_event',
        'deskripsi',
        'lokasi',
        'provinsi',
        'tanggal',
        'kuota',
        'kategori_id',
        'created_by',
        'gambar',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'kuota' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'kategori_id');
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function peserta(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'event_registrations', 'event_id', 'user_id')->withTimestamps();
    }

    // Urutan daftar: event yang akan datang dulu (terdekat), lalu yang sudah lewat (terbaru)
    public function scopeDaftar(Builder $query): Builder
    {
        $hariIni = today()->toDateString();

        return $query->with(['kategori', 'organizer'])
            ->orderByRaw('CASE WHEN tanggal < ? THEN 1 ELSE 0 END', [$hariIni])
            ->orderByRaw('CASE WHEN tanggal >= ? THEN tanggal END', [$hariIni])
            ->orderByDesc('tanggal');
    }

    public function dibuatOleh(User $user): bool
    {
        return $this->created_by !== null && (int) $this->created_by === (int) $user->user_id;
    }

    public function sudahSelesai(): bool
    {
        return $this->tanggal !== null && $this->tanggal->lt(today());
    }

    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('images/event-placeholder.svg');
        }

        return str_starts_with($this->gambar, 'http') ? $this->gambar : asset($this->gambar);
    }
}
