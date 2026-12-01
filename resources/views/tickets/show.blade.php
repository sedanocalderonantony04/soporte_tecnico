<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle de Solicitud
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-2xl font-bold mb-4">{{ $ticket->title }}</h3>
                
                <div class="mb-3">
                    <strong class="text-gray-700">Descripción:</strong>
                    <p class="mt-1">{{ $ticket->description }}</p>
                </div>
                
                <div class="mb-3">
                    <strong class="text-gray-700">Categoría:</strong>
                    <span class="ml-2 bg-gray-100 px-3 py-1 rounded">{{ ucfirst($ticket->category) }}</span>
                </div>
                
                <div class="mb-3">
                    <strong class="text-gray-700">Prioridad:</strong>
                    @if($ticket->priority == 'alta')
                        <span class="ml-2 bg-red-100 text-red-800 px-3 py-1 rounded">{{ ucfirst($ticket->priority) }}</span>
                    @elseif($ticket->priority == 'media')
                        <span class="ml-2 bg-yellow-100 text-yellow-800 px-3 py-1 rounded">{{ ucfirst($ticket->priority) }}</span>
                    @else
                        <span class="ml-2 bg-green-100 text-green-800 px-3 py-1 rounded">{{ ucfirst($ticket->priority) }}</span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <strong class="text-gray-700">Estado:</strong>
                    @if($ticket->status == 'pendiente')
                        <span class="ml-2 bg-yellow-100 text-yellow-800 px-3 py-1 rounded">{{ ucfirst($ticket->status) }}</span>
                    @elseif($ticket->status == 'en proceso')
                        <span class="ml-2 bg-blue-100 text-blue-800 px-3 py-1 rounded">{{ ucfirst($ticket->status) }}</span>
                    @else
                        <span class="ml-2 bg-green-100 text-green-800 px-3 py-1 rounded">{{ ucfirst($ticket->status) }}</span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <strong class="text-gray-700">Fecha de creación:</strong>
                    <span class="ml-2">{{ $ticket->created_at->format('d/m/Y H:i') }}</span>
                </div>

                <div class="mt-6 flex gap-2">
                    <a href="{{ route('tickets.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Volver</a>
                    <a href="{{ route('tickets.edit', $ticket) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Editar</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>