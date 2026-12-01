<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');

        return $event === null || $this->user()->can('update', $event);
    }

    public function rules(): array
    {
        $event = $this->route('event');

        $tanggal = ['required', 'date'];

        // Tanggal baru tidak boleh di masa lalu; tanggal lama event yang sudah ada boleh dipertahankan
        if ($event === null || $this->input('tanggal') !== $event->tanggal?->format('Y-m-d')) {
            $tanggal[] = 'after_or_equal:today';
        }

        // Kuota tidak boleh lebih kecil dari jumlah peserta yang sudah terdaftar
        $kuotaMinimal = max(1, $event?->peserta()->count() ?? 0);

        return [
            'nama_event' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'integer', 'exists:kategori_volunteer,kategori_id'],
            'tanggal' => $tanggal,
            'lokasi' => ['required', 'string', 'max:150'],
            'provinsi' => ['required', Rule::in(config('wilayah.provinsi'))],
            'kuota' => ['nullable', 'integer', 'min:' . $kuotaMinimal, 'max:100000'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
