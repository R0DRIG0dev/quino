@php
    $titulo = 'Cine';
@endphp

<x-admin-layout :titulo="$titulo">
    <x-slot name="action">
        <x-wire-button href="{{ route('admin.films.create') }}" blue>
            Nuevo
        </x-wire-button>
    </x-slot>
    
    @livewire('film-table')
</x-admin-layout>