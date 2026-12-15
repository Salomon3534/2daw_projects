<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel de administración
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800">{{ session('error') }}</div>
            @endif

            <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Gestiona las bicicletas disponibles en el catálogo.</p>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Las bicicletas con reservas asociadas no se pueden eliminar; puedes marcarlas como retiradas.</p>
                </div>
                <a href="{{ route('admin.bikes.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Añadir bicicleta
                </a>
            </div>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Bicicleta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Número de serie</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Precio/hora</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Reservas</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($bikes as $bike)
                            <tr class="text-gray-900 dark:text-gray-100">
                                <td class="whitespace-nowrap px-6 py-4">{{ $bike->model }}</td>
                                <td class="whitespace-nowrap px-6 py-4">{{ $bike->serial_number }}</td>
                                <td class="whitespace-nowrap px-6 py-4">{{ $bike->price_per_hour }} €/hora</td>
                                <td class="whitespace-nowrap px-6 py-4">{{ ucfirst($bike->status) }}</td>
                                <td class="whitespace-nowrap px-6 py-4">{{ $bike->bookings_count }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('bikes.show', $bike) }}" class="text-indigo-600 underline dark:text-indigo-400">Ver</a>
                                        <a href="{{ route('admin.bikes.edit', $bike) }}" class="text-indigo-600 underline dark:text-indigo-400">Editar</a>
                                        <form method="POST" action="{{ route('admin.bikes.destroy', $bike) }}" onsubmit="return confirm('¿Eliminar esta bicicleta?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 underline dark:text-red-400">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-600 dark:text-gray-300">Todavía no hay bicicletas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
