<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

class DemoCollapseAlwaysTable extends VibeDataTableComponent
{
    public string $tableName = 'collapse_always_table';

    public function configure(): void
    {
        parent::configure();

        $this->setPrimaryKey('id')
            ->setCollapsingColumnsEnabled()
            ->setPerPageAccepted([5, 10, 25])
            ->setDefaultPerPage(5);
    }

    public function builder(): Builder
    {
        return User::query()->select([
            'id',
            'name',
            'email',
            'username',
            'phone',
            'role',
            'email_verified_at',
            'created_at',
        ]);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')
                ->sortable(),

            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),

            Column::make('Email', 'email')
                ->sortable()
                ->searchable(),

            Column::make('Role', 'role')
                ->sortable()
                ->format(function ($value) {
                    $variant = match ((string) $value) {
                        'admin' => 'primary',
                        'editor' => 'info',
                        default => 'secondary',
                    };

                    return Blade::render(
                        '<vibe:badge :variant="$variant" class="rounded-full uppercase">{{ $label }}</vibe:badge>',
                        ['variant' => $variant, 'label' => (string) ($value ?: 'member')]
                    );
                })
                ->html(),

            Column::make('Username', 'username')
                ->searchable()
                ->format(fn ($value) => $value ? '@' . $value : '—')
                ->collapseAlways(),

            Column::make('Phone', 'phone')
                ->searchable()
                ->collapseAlways(),

            Column::make('Verification', 'email_verified_at')
                ->format(fn ($value) => $value
                    ? Blade::render('<vibe:badge variant="success" dot class="rounded-full">Verified</vibe:badge>')
                    : Blade::render('<vibe:badge variant="warning" dot class="rounded-full">Pending</vibe:badge>')
                )
                ->html()
                ->collapseAlways(),

            Column::make('Joined At', 'created_at')
                ->sortable()
                ->collapseAlways(),
        ];
    }
}
