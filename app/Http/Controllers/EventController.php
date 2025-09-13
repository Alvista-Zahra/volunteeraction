<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    // Tampilkan semua event
    public function index()
    {
        $events = Event::all();
        return view('pages.events', compact('events'));
    }

    // Tampilkan detail event
    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('pages.event_detail', compact('event'));
    }

    // Form tambah event
    public function create()
    {
        return view('pages.event_create');
    }

    // Simpan event baru
    public function store(Request $request)
    {
        $event = Event::create($request->all());
        return redirect()->route('events');
    }

    // Form edit event
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('pages.event_edit', compact('event'));
    }

    // Update event
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $event->update($request->all());
        return redirect()->route('events');
    }

    // Hapus event
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        return redirect()->route('events');
    }
}
