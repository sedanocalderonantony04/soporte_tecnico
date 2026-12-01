<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Mostrar todas las solicitudes (panel admin)
     */
    public function index(Request $request)
    {
        $query = SupportTicket::with('user');

        // Filtro por estado
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->latest()->get();

        // Contadores
        $pendientes = SupportTicket::where('status', 'pendiente')->count();
        $enProceso = SupportTicket::where('status', 'en proceso')->count();
        $resueltas = SupportTicket::where('status', 'resuelto')->count();

        return view('admin.tickets', compact('tickets', 'pendientes', 'enProceso', 'resueltas'));
    }

    /**
     * Actualizar el estado de una solicitud
     */
    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'status' => 'required|in:pendiente,en proceso,resuelto',
        ]);

        $ticket->update(['status' => $request->status]);

        return back()->with('success', 'Estado actualizado correctamente.');
    }
}