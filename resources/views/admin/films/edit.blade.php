@php
    $titulo = 'Editar película';
@endphp

<x-admin-layout :titulo="$titulo">
    <x-slot name="action">
        holas
    </x-slot>
    
    <x-wire-button> EDICIONNNN </x-wire-button>
</x-admin-layout>