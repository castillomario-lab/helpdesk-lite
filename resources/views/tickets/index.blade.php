<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <h2 class="text-xl font-bold mb-4">Nuevo Ticket de Soporte</h2>

        <form method="POST" action="{{ route('tickets.store') }}" class="mb-8 space-y-4">
            @csrf {{-- Token anti-CSRF obligatorio --}}
            <div>
                <label class="block font-medium">Título</label>
                <input type="text" name="titulo" value="{{ old('titulo') }}"
                       class="w-full border rounded p-2" required>
                @error('titulo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-medium">Descripción</label>
                <textarea name="descripcion" rows="3"
                          class="w-full border rounded p-2" required>{{ old('descripcion') }}</textarea>
                @error('descripcion') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded">
                Registrar Ticket
            </button>
        </form>

        <h3 class="text-lg font-bold mb-3">Tickets Registrados</h3>
        @foreach($tickets as $ticket)
            <div class="border p-4 rounded mb-3 flex justify-between items-center">
                <div>
                    {{-- Escape automático XSS con doble llave --}}
                    <h4 class="font-bold">{{ $ticket->titulo }}</h4>
                    <p class="text-gray-700">{{ $ticket->descripcion }}</p>
                    <small class="text-gray-500">Por: {{ $ticket->user->name }}</small>
                </div>
                @can('delete', $ticket)
                    <form method="POST" action="{{ route('tickets.destroy', $ticket) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 underline">Eliminar</button>
                    </form>
                @endcan
            </div>
        @endforeach
    </div>
</x-app-layout>