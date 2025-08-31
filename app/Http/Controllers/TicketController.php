<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\TicketClassifier;
use Illuminate\Http\Request;
use App\Jobs\ClassifyTicket;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::query();

        // Optional filters
        if ($request->has('status')) $query->where('status', $request->status);
        if ($request->has('search')) $query->where('subject', 'like', "%{$request->search}%");

        return $query->paginate(10);
    }

    public function store(Request $request)
    {
        $ticket = Ticket::create($request->only(['subject', 'body']));
        return response()->json($ticket, 201);
    }

    public function show(Ticket $ticket)
    {
        return $ticket;
    }

    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update($request->only(['status', 'category', 'note']));
        return response()->json($ticket);
    }

    public function classify(Ticket $ticket)
    {
        // Dispatch job to queue instead of running directly
        ClassifyTicket::dispatch($ticket);

        return response()->json([
            'message' => 'Classification job queued',
            'ticket_id' => $ticket->id
        ]);
    }

    public function stats()
    {
        return [
            'by_status' => Ticket::select('status')->get()->groupBy('status')->map->count(),
            'by_category' => Ticket::select('category')->get()->groupBy('category')->map->count(),
        ];
    }
}
