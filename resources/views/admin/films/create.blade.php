@php
    $titulo = 'Crear película';
@endphp

<x-admin-layout :titulo="$titulo">
    <x-wire-card>
        <form action="{{route('admin.films.store')}}" method="POST" class="space-y-4">
            @csrf
            <x-wire-input label="Titulo" name="name" value="{{old('name')}}"/>
            <x-wire-input label="Duración" name="duration" value="{{old('duration')}}"/>
            <x-wire-input label="Capacidad" name="capacity" value="{{old('capacity')}}"/>
            <x-wire-input label="Precio regular" name="regular_price" value="{{old('regular_price')}}"/>
            <x-wire-native-select label="¿Gratis?" name="is_free" value="{{old('is_free')}}" :options="[
                ['opcion' => 'Si', 'id' => 1],
                ['opcion' => 'No', 'id' => 0],
            ]" option-value="id" option-label="opcion"/>
            <div class="flex justify-end">
                <x-wire-button type="submit">Guardar</x-wire-button>
            </div>
        </form>
    </x-wire-card>
</x-admin-layout>