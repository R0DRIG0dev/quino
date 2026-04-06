<?php

namespace App\Livewire;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use WireUi\Traits\WireUiActions;
use App\Models\Film;

class FilmTable extends DataTableComponent
{
    use WireUiActions;

    protected $model = Film::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id','desc');
    }

    public function confirmDelete($id)
    {
        $this->dialog()->confirm([
            'title' => 'Eliminar película',
            'description' => '¿Seguro que deseas eliminar esta película?',
            'accept' => [
                'label' => 'Eliminar',
                'method' => 'deleteFilm',
                'params' => $id
            ],
            'reject' => [
                'label' => 'Cancelar'
            ]
        ]);
    }

    public function deleteFilm($id)
    {
        Film::findOrFail($id)->delete();
    }

    public function columns(): array
    {
        return [
            Column::make("id", "id")
                ->sortable()
                ->hideIf(true),
            Column::make("Titulo", "name")
                ->sortable()->searchable(),
            Column::make("Duración", "duration")
                ->sortable(),
            Column::make("Capacidad", "capacity")
                ->sortable(),
            Column::make("Precio regular", "regular_price")
                ->sortable(),
            Column::make("Gratuito", "is_free")
                ->format(fn ($value, $row) => $value == '1' 
                    ? '<span class="text-green-600 font-bold">Sí</span>' 
                    : '<span class="text-red-600 font-bold">No</span>')
                ->html(),
            Column::make('Acciones')->label(function($row){
                return view('admin.films.actions',['film'=>$row]);
            })
        ];
    }
}
