<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Solicitud
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block font-bold mb-1">Título</label>
                        <input type="text" name="title" class="w-full border rounded p-2" value="{{ old('title', $ticket->title) }}">
                        @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-1">Descripción</label>
                        <textarea name="description" rows="4" class="w-full border rounded p-2">{{ old('description', $ticket->description) }}</textarea>
                        @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-1">Categoría</label>
                        <select name="category" class="w-full border rounded p-2">
                            <option value="hardware" {{ $ticket->category == 'hardware' ? 'selected' : '' }}>Hardware</option>
                            <option value="software" {{ $ticket->category == 'software' ? 'selected' : '' }}>Software</option>
                            <option value="red" {{ $ticket->category == 'red' ? 'selected' : '' }}>Red</option>
                            <option value="otros" {{ $ticket->category == 'otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-1">Prioridad</label>
                        <select name="priority" class="w-full border rounded p-2">
                            <option value="baja" {{ $ticket->priority == 'baja' ? 'selected' : '' }}>Baja</option>
                            <option value="media" {{ $ticket->priority == 'media' ? 'selected' : '' }}>Media</option>
                            <option value="alta" {{ $ticket->priority == 'alta' ? 'selected' : '' }}>Alta</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Actualizar</button>
                    <a href="{{ route('tickets.index') }}" class="ml-2 text-gray-600 hover:text-gray-800">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>