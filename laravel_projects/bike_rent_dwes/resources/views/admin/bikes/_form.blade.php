<form method="POST" action="{{ $bike->exists ? route('admin.bikes.update', $bike) : route('admin.bikes.store') }}" class="space-y-5">
    @csrf
    @if ($bike->exists)
        @method('PUT')
    @endif

    @if ($errors->any())
        <ul class="list-disc space-y-1 ps-5 text-sm text-red-600 dark:text-red-400">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <div>
        <x-input-label for="serial_number" value="Número de serie" />
        <x-text-input id="serial_number" name="serial_number" type="text" class="mt-1 block w-full" :value="old('serial_number', $bike->serial_number)" required maxlength="255" />
    </div>

    <div>
        <x-input-label for="model" value="Modelo" />
        <x-text-input id="model" name="model" type="text" class="mt-1 block w-full" :value="old('model', $bike->model)" required maxlength="255" />
    </div>

    <div>
        <x-input-label for="price_per_hour" value="Precio por hora (€)" />
        <x-text-input id="price_per_hour" name="price_per_hour" type="number" step="0.01" min="0.01" max="9999.99" class="mt-1 block w-full" :value="old('price_per_hour', $bike->price_per_hour)" required />
    </div>

    <div>
        <x-input-label for="status" value="Estado" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300" required>
            @foreach (['available' => 'Disponible', 'maintenance' => 'En mantenimiento', 'retired' => 'Retirada'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $bike->status ?? 'available') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ $submitLabel }}</x-primary-button>
        <a href="{{ route('admin.panel') }}" class="text-sm text-gray-600 underline dark:text-gray-300">Cancelar</a>
    </div>
</form>
