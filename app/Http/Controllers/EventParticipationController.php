<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventParticipationController extends Controller
{
    // Daftar ikut event
    public function join(Request $request, Event $event)
    {
        $user = $request->user();

        // Baris event dikunci supaya kuota tidak terlampaui saat banyak yang mendaftar bersamaan
        [$status, $pesan] = DB::transaction(function () use ($event, $user) {
            $event = Event::lockForUpdate()->findOrFail($event->event_id);

            if ($event->dibuatOleh($user)) {
                return ['error', 'Anda adalah penyelenggara event ini.'];
            }

            if ($event->sudahSelesai()) {
                return ['error', 'Event ini sudah selesai.'];
            }

            if ($event->peserta()->whereKey($user->user_id)->exists()) {
                return ['error', 'Anda sudah terdaftar di event ini.'];
            }

            if ($event->kuota !== null && $event->peserta()->count() >= $event->kuota) {
                return ['error', 'Maaf, kuota event ini sudah penuh.'];
            }

            $event->peserta()->attach($user->user_id);

            return ['success', 'Pendaftaran berhasil. Sampai jumpa di lokasi!'];
        });

        return redirect()->route('event.register', $event->event_id)->with($status, $pesan);
    }

    // Batalkan pendaftaran
    public function cancel(Request $request, Event $event)
    {
        $redirect = redirect()->route('event.register', $event->event_id);

        if ($event->sudahSelesai()) {
            return $redirect->with('error', 'Event ini sudah selesai.');
        }

        if (! $event->peserta()->detach($request->user()->user_id)) {
            return $redirect->with('error', 'Anda belum terdaftar di event ini.');
        }

        return $redirect->with('success', 'Pendaftaran dibatalkan.');
    }

    // Tombol suka
    public function like(Request $request, Event $event)
    {
        $hasil = $request->user()->eventDisukai()->toggle($event->event_id);

        if ($request->expectsJson()) {
            return response()->json(['liked' => count($hasil['attached']) > 0]);
        }

        return back();
    }
}
