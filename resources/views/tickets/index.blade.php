<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Solicitudes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('tickets.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">➕ Nueva Solicitud</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left">Título</th>
                            <th class="p-3 text-left">Categoría</th>
                            <th class="p-3 text-left">Prioridad</th>
                            <th class="p-3 text-left">Estado</th>
                            <th class="p-3 text-left">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr class="border-b">
                            <td class="p-3">{{ $ticket->title }}</td>
                            <td class="p-3">{{ ucfirst($ticket->category) }}</td>
                            <td class="p-3">{{ ucfirst($ticket->priority) }}</td>
                            <td class="p-3">{{ ucfirst($ticket->status) }}</td>
                            <td class="p-3 flex gap-2">
                                <a href="{{ route('tickets.show', $ticket) }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Ver</a>
                                <a href="{{ route('tickets.edit', $ticket) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Editar</a>
                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600" onclick="return confirm('¿Eliminar esta solicitud?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">No tienes solicitudes registradas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>