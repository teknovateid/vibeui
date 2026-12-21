<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

class DemoStickyPinnedTable extends VibeDataTableComponent
{
    public string $tableName = 'sticky_pinned_table';

    public function configure(): void
    {
        parent::configure();

        $this->setPrimaryKey('id')
            ->setPerPageAccepted([10, 25, 50])
            ->setDefaultPerPage(10)
            ->setStickyHeaderEnabled()
            ->setStickyFooterEnabled()
            ->setTableMaxHeight('320px')
            ->setFooterStatus(true)
            ->setPinnedColumns([
                'id' => 'left',
                'name' => 'left',
                'created_at' => 'right',
            ]);
    }

    public function builder(): Builder
    {
        return User::query()->select(['id', 'name', 'email', 'email_verified_at', 'created_at', 'updated_at']);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')
                ->sortable()
                ->footer(fn ($rows) => 'Rows: ' . $rows->count()),

            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),

            Column::make('Email', 'email')
                ->sortable()
                ->searchable(),

            Column::make('Verified At', 'email_verified_at')
                ->sortable()
                ->format(fn ($value) => $value ? 'Verified (' . substr((string) $value, 0, 10) . ')' : 'Pending Verification'),

            Column::make('Updated At', 'updated_at')
                ->sortable(),

            Column::make('Created At', 'created_at')
                ->sortable()
                ->footer(fn () => 'Pinned Right'),
        ];
    }
}
