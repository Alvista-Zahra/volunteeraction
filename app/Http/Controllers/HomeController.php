<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page
     */
    public function index()
    {
        $events = Event::daftar()->limit(8)->get();

        // Statistik dihitung langsung dari database
        $statistics = [
            'userCount' => User::doesntHave('eventDibuat')->count(),
            'organizerCount' => User::has('eventDibuat')->count(),
            'eventCount' => Event::count(),
            'provincesReached' => Event::whereNotNull('provinsi')->distinct()->count('provinsi'),
        ];

        return view('pages.home', compact('events', 'statistics'));
    }

    /**
     * Display user activities page
     */
    public function activities(Request $request)
    {
        $user = $request->user();

        return view('pages.activities', [
            'diikuti' => $user->eventDiikuti()->with(['kategori', 'organizer'])->orderBy('tanggal')->get(),
            'dibuat' => $user->eventDibuat()->with('kategori')->withCount('peserta')->orderBy('tanggal')->get(),
            'disukai' => $user->eventDisukai()->with(['kategori', 'organizer'])->orderBy('tanggal')->get(),
        ]);
    }
}
