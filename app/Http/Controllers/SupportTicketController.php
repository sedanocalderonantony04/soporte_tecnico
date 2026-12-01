<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    /**
     * Mostrar todas las solicitudes del usuario autenticado
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $tickets = $user->tickets()->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Mostrar formulario para crear nueva solicitud
     */
    public function create()
    {
        return view('tickets.create');
    }

    /**
     * Guardar una nueva solicitud
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'category' => 'required|in:hardware,software,red,otros',
            'priority' => 'required|in:baja,media,alta',
        ], [
            'title.required' => 'El título es obligatorio.',
            'description.required' => 'La descripción es obligatoria.',
            'description.min' => 'La descripción debe tener al menos 10 caracteres.',
            'category.required' => 'La categoría es obligatoria.',
            'priority.required' => 'La prioridad es obligatoria.',
        ]);

        $user = $request->user();
        $user->tickets()->create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'priority' => $request->priority,
            'status' => 'pendiente',
        ]);

        return redirect()->route('tickets.index')->with('success', 'Solicitud creada correctamente.');
    }

    /**
     * Mostrar el detalle de una solicitud
     */
    public function show(Request $request, SupportTicket $ticket)
    {
        $user = $request->user();
        if ($ticket->user_id !== $user->id) {
            abort(403, 'No autorizado para ver esta solicitud.');
        }

        return view('tickets.show', compact('ticket'));
    }

    /**
     * Mostrar formulario para editar una solicitud
     */
    public function edit(Request $request, SupportTicket $ticket)
    {
        $user = $request->user();
        if ($ticket->user_id !== $user->id) {
            abort(403, 'No autorizado para editar esta solicitud.');
        }

        return view('tickets.edit', compact('ticket'));
    }

    /**
     * Actualizar una solicitud
     */
    public function update(Request $request, SupportTicket $ticket)
    {
        $user = $request->user();
        if ($ticket->user_id !== $user->id) {
            abort(403, 'No autorizado para actualizar esta solicitud.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'category' => 'required|in:hardware,software,red,otros',
            'priority' => 'required|in:baja,media,alta',
        ], [
            'title.required' => 'El título es obligatorio.',
            'description.required' => 'La descripción es obligatoria.',
            'description.min' => 'La descripción debe tener al menos 10 caracteres.',
            'category.required' => 'La categoría es obligatoria.',
            'priority.required' => 'La prioridad es obligatoria.',
        ]);

        $ticket->update([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'priority' => $request->priority,
        ]);

        return redirect()->route('tickets.index')->with('success', 'Solicitud actualizada correctamente.');
    }

    /**
     * Eliminar una solicitud
     */
    public function destroy(Request $request, SupportTicket $ticket)
    {
        $user = $request->user();
        if ($ticket->user_id !== $user->id) {
            abort(403, 'No autorizado para eliminar esta solicitud.');
        }

        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Solicitud eliminada correctamente.');
    }
}