<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-900">Bienvenido, {{ auth()->user()->name }}!</p>
                <p class="text-gray-600 mt-2">Tu rol es: <strong>{{ auth()->user()->role }}</strong></p>

                <div class="mt-6 flex gap-4 flex-wrap">
                    <a href="{{ route('tickets.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        📋 Mis Solicitudes
                    </a>
                    <a href="{{ route('tickets.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        ➕ Nueva Solicitud
                    </a>
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.tickets') }}" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                        ⚙️ Panel Admin
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>