@php
    $titulo = 'Dashboardddd';
@endphp

<x-admin-layout :titulo="$titulo">
    <x-slot name="action">
        holas
    </x-slot>
    
    <x-wire-button> Prueba </x-wire-button>
</x-admin-layout>