<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel Administrativo - Todas las Solicitudes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Contadores -->
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-yellow-100 p-4 rounded shadow">
                    <h3 class="font-bold text-yellow-800">⏳ Pendientes</h3>
                    <p class="text-3xl font-bold text-yellow-900">{{ $pendientes }}</p>
                </div>
                <div class="bg-blue-100 p-4 rounded shadow">
                    <h3 class="font-bold text-blue-800">🔄 En Proceso</h3>
                    <p class="text-3xl font-bold text-blue-900">{{ $enProceso }}</p>
                </div>
                <div class="bg-green-100 p-4 rounded shadow">
                    <h3 class="font-bold text-green-800">✅ Resueltas</h3>
                    <p class="text-3xl font-bold text-green-900">{{ $resueltas }}</p>
                </div>
            </div>

            <!-- Filtro -->
            <form method="GET" action="{{ route('admin.tickets') }}" class="mb-4 flex gap-2">
                <select name="status" class="border rounded p-2">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="en proceso" {{ request('status') == 'en proceso' ? 'selected' : '' }}>En Proceso</option>
                    <option value="resuelto" {{ request('status') == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                </select>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Filtrar</button>
                <a href="{{ route('admin.tickets') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Limpiar</a>
            </form>

            <!-- Tabla -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left">ID</th>
                            <th class="p-3 text-left">Título</th>
                            <th class="p-3 text-left">Usuario</th>
                            <th class="p-3 text-left">Categoría</th>
                            <th class="p-3 text-left">Prioridad</th>
                            <th class="p-3 text-left">Estado</th>
                            <th class="p-3 text-left">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr class="border-b">
                            <td class="p-3">{{ $ticket->id }}</td>
                            <td class="p-3">{{ $ticket->title }}</td>
                            <td class="p-3">{{ $ticket->user->name }}<br><small class="text-gray-500">{{ $ticket->user->email }}</small></td>
                            <td class="p-3">{{ ucfirst($ticket->category) }}</td>
                            <td class="p-3">
                                @if($ticket->priority == 'alta')
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">{{ $ticket->priority }}</span>
                                @elseif($ticket->priority == 'media')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">{{ $ticket->priority }}</span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">{{ $ticket->priority }}</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @if($ticket->status == 'pendiente')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">{{ $ticket->status }}</span>
                                @elseif($ticket->status == 'en proceso')
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">{{ $ticket->status }}</span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">{{ $ticket->status }}</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('admin.tickets.updateStatus', $ticket) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="border rounded p-1 text-sm">
                                        <option value="pendiente" {{ $ticket->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                        <option value="en proceso" {{ $ticket->status == 'en proceso' ? 'selected' : '' }}>En Proceso</option>
                                        <option value="resuelto" {{ $ticket->status == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                                    </select>
                                    <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded text-sm hover:bg-green-600">Actualizar</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-4 text-center text-gray-500">No hay solicitudes registradas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>