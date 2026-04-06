<div class="flex items-center space-x-2">
    {{--<x-wire-button href="{{route('admin.films.edit', $film )}}" blue xs>--}}
    <x-wire-button wire:navigate href="{{route('admin.films.edit', $film )}}" blue xs>
        Editar
    </x-wire-button>
    {{--<form action="{{route('admin.films.destroy', $film )}}" method="POST" class="delete-form">
        @csrf
        @method('DELETE')
        <x-wire-button red xs type="submit">
            Eliminar
        </x-wire-button>
    </form>--}}
    <x-wire-button
        wire:click="confirmDelete({{ $film->id }})"
        red xs>
        Eliminar
    </x-wire-button>
</div>