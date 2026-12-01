<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    // Tampilkan semua event
    public function index()
    {
        $events = Event::daftar()->get();

        return view('pages.events', compact('events'));
    }

    // Halaman detail dan pendaftaran event
    public function register(Request $request, $event_id)
    {
        $event = Event::with(['kategori', 'organizer'])->withCount('peserta')->findOrFail($event_id);
        $user = $request->user();

        $pemilik = $user && $event->dibuatOleh($user);
        $terdaftar = $user && $event->peserta()->whereKey($user->user_id)->exists();

        // Data peserta hanya boleh dilihat penyelenggara
        $peserta = $pemilik ? $event->peserta()->orderByPivot('created_at')->get() : collect();

        return view('pages.event_register', compact('event', 'pemilik', 'terdaftar', 'peserta'));
    }

    // Form tambah event
    public function create()
    {
        return view('pages.event_form', [
            'event' => new Event(),
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    // Simpan event baru
    public function store(EventRequest $request)
    {
        $data = $request->safe()->except('gambar');
        $data['created_by'] = $request->user()->user_id;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request);
        }

        $event = Event::create($data);

        return redirect()->route('event.register', $event->event_id)->with('success', 'Event berhasil dibuat.');
    }

    // Form edit event
    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        return view('pages.event_form', [
            'event' => $event,
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    // Update event
    public function update(EventRequest $request, Event $event)
    {
        $data = $request->safe()->except('gambar');

        if ($request->hasFile('gambar')) {
            $gambarLama = $event->gambar;
            $data['gambar'] = $this->simpanGambar($request);
        }

        $event->update($data);

        if (isset($gambarLama)) {
            $this->hapusGambar($gambarLama);
        }

        return redirect()->route('event.register', $event->event_id)->with('success', 'Perubahan disimpan.');
    }

    // Hapus event
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        $event->delete();
        $this->hapusGambar($event->gambar);

        return redirect()->route('activities')->with('success', 'Event dihapus.');
    }

    private function simpanGambar(Request $request): string
    {
        return 'storage/' . $request->file('gambar')->store('events', 'public');
    }

    // Hanya file hasil unggahan yang dihapus, bukan foto bawaan atau URL luar
    private function hapusGambar(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/events/')) {
            Storage::disk('public')->delete(substr($path, strlen('storage/')));
        }
    }
}
