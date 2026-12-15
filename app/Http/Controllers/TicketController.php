<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())->latest()->get();
        return view('tickets.index', ['tickets' => $tickets,
            'waiting' => $tickets->where('status', 'Menunggu')->count(),
            'process' => $tickets->where('status', 'Diproses')->count(),
            'done' => $tickets->where('status', 'Selesai')->count()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['judul' => 'required|max:100', 'kategori' => 'required', 'deskripsi' => 'required']);
        $data['user_id'] = auth()->id();
        Ticket::create($data);
        return back()->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function update(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === auth()->id(), 403);
        $ticket->update($request->validate(['status' => 'required|in:Menunggu,Diproses,Selesai']));
        return back()->with('success', 'Progress tiket berhasil diperbarui.');
    }
}
