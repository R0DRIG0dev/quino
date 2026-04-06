@php
    $titulo = 'Cine';
@endphp

<x-admin-layout :titulo="$titulo">
    <x-slot name="action">
        <x-wire-button wire:navigate href="{{ route('admin.films.create') }}" blue>
        <!-- <a wire:navigate href="{{ route('admin.films.create') }}"> -->
            Nuevo
        <!-- </a> -->
        </x-wire-button>
    </x-slot>
    
    @livewire('film-table')

    <!-- @push('js')
        <script>
            forms = document.querySelectorAll('.delete-form');
            forms.forEach(form => {                
                form.addEventListener('submit', function(e){
                    e.preventDefault();
                    Swal.fire({
                        title: "¿Estas seguro?",
                        text: "No podrás revertir esta acción",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Si, eliminar",
                        cancelButtonText: "Cancelar"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                })
            });
        </script>
    @endpush -->

</x-admin-layout>