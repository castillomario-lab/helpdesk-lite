<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('user')->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo'      => ['required', 'string', 'min:5', 'max:120'],
            'descripcion' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $request->user()->tickets()->create($validated);

        return redirect()->route('tickets.index')
            ->with('status', 'Ticket registrado de forma segura.');
    }

    public function destroy(Ticket $ticket)
    {
        Gate::authorize('delete', $ticket);

        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('status', 'Ticket eliminado correctamente.');
    }
}