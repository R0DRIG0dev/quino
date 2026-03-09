@php
    $titulo = 'Editar película';
@endphp

<x-admin-layout :titulo="$titulo">
    <x-wire-card>
        <form action="{{route('admin.films.update',$film)}}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <x-wire-input label="Titulo" name="name" value="{{old('name', $film->name)}}"/>
            <x-wire-input label="Duración" name="duration" value="{{old('duration', $film->duration)}}"/>
            <x-wire-input label="Capacidad" name="capacity" value="{{old('capacity', $film->capacity)}}"/>
            <x-wire-input label="Precio regular" name="regular_price" value="{{old('regular_price', $film->regular_price)}}"/>
            <!-- <x-wire-native-select label="¿Gratis?" name="is_free" :value="old('is_free', (int) $film->is_free)" :options="[
                ['opcion' => 'Si', 'id' => 1],
                ['opcion' => 'No', 'id' => 0],
            ]" option-value="id" option-label="opcion"/> -->
            <x-wire-native-select label="¿Gratis?" name="is_free">
                <option value="1" @selected(old('is_free', $film->is_free) == 1)> Si </option>
                <option value="0" @selected(old('is_free', $film->is_free) == 0)> No </option>
            </x-wire-native-select>
            <div class="flex justify-end">
                <x-wire-button type="submit">Actualizar</x-wire-button>
            </div>
        </form>
    </x-wire-card>
</x-admin-layout>