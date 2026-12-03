<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Teknovate\VibeUi\DataTable\EditableColumn;
use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

class DemoEditableTable extends VibeDataTableComponent
{
    public string $tableName = 'editable_table';

    /**
     * In-memory Livewire overrides so interactive edits stay stateful across search/sort/pagination
     * without mutating seeded authentication accounts in the database.
     *
     * @var array<string, array<string, mixed>>
     */
    public array $overrides = [];

    public function configure(): void
    {
        parent::configure();

        $this->setPrimaryKey('id')
            ->setPerPageAccepted([5, 10, 25])
            ->setDefaultPerPage(5);
    }

    public function builder(): Builder
    {
        return User::query()->select(['id', 'name', 'email', 'created_at']);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')
                ->sortable(),

            EditableColumn::make('Name', 'name')
                ->sortable()
                ->searchable()
                ->wireSave('updateCell')
                ->valueUsing(fn ($value, $row) => (string) ($this->overrides[(string) $row->id]['name'] ?? $value))
                ->block(),

            EditableColumn::make('Email', 'email')
                ->sortable()
                ->searchable()
                ->type('email')
                ->wireSave('updateCell')
                ->valueUsing(fn ($value, $row) => (string) ($this->overrides[(string) $row->id]['email'] ?? $value))
                ->block(),

            EditableColumn::make('Role')
                ->select(['admin' => 'Admin', 'editor' => 'Editor', 'viewer' => 'Viewer'])
                ->wireSave('updateCell')
                ->valueUsing(fn ($value, $row) => (string) ($this->overrides[(string) $row->id]['role'] ?? match ($row->id % 3) {
                    1 => 'admin',
                    2 => 'editor',
                    default => 'viewer',
                })),
        ];
    }

    public function updateCell(int $id, string $field, mixed $value): void
    {
        $rules = match ($field) {
            'name' => ['name' => ['required', 'string', 'min:3', 'max:80']],
            'email' => ['email' => ['required', 'email', 'max:120']],
            'role' => ['role' => ['required', 'in:admin,editor,viewer']],
            default => throw ValidationException::withMessages([
                $field => ['Invalid editable field.'],
            ]),
        };

        Validator::make([$field => $value], $rules)->validate();

        $this->overrides[(string) $id][$field] = $value;

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => __('docs/editable.datatable_saved', [
                'id' => $id,
                'field' => $field,
                'value' => (string) $value,
            ]),
        ]);
    }
}
