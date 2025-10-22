<?php

namespace App\Livewire\Admin\Datatables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UserTable extends DataTableComponent
{
    // protected $model = User::class;

    public function builder(): Builder
    {
        return User::query()
            ->with('roles');
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id"),
            Column::make("Nombres", "name")->sortable(),
            Column::make("Documento", "document"),
            Column::make("Telefono", "phone"),
            Column::make("Dirección", "address"),
            Column::make("Email", "email"),
            Column::make("Rol", 'roles')
                ->label(function ($row) {
                    return $row->roles->first()?->name ?? 'Sin rol';
                }),
            Column::make("Acciones")
                ->label(function ($row) {
                    return view('admin.users.actions', [
                        'user' => $row
                    ]);
                }),
        ];
    }
}
