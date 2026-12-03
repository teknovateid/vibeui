<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Teknovate\VibeUi\DataTable\EditableColumn;
use Teknovate\VibeUi\DataTable\VibeDataTableComponent;

class DemoFullSpecTable extends VibeDataTableComponent
{
    public string $searchId = '';

    public string $searchName = '';

    public string $searchEmail = '';

    public string $tableName = 'full_spec_table';

    public function updatingSearchId(): void
    {
        $this->resetPage($this->getComputedPageName());
    }

    public function updatingSearchName(): void
    {
        $this->resetPage($this->getComputedPageName());
    }

    public function updatingSearchEmail(): void
    {
        $this->resetPage($this->getComputedPageName());
    }

    public function configure(): void
    {
        parent::configure();

        $this->setPrimaryKey('id')
            ->setVariant('zebra')
            ->setSearchDebounce(300)
            ->setSecondaryHeaderStatus(true)
            ->setFooterStatus(true)
            ->setBulkActions([
                'exportSelected' => 'Ekspor CSV',
                'activateSelected' => 'Aktifkan',
                'deactivateSelected' => 'Nonaktifkan',
                'deleteSelected' => 'Hapus Terpilih',
            ])
            ->setBulkActionConfirmMessage(
                'deleteSelected',
                'Simulasi hapus massal aman: data pengguna tidak akan dihapus dari database. Lanjutkan?'
            )
            ->setContextMenuEnabled()
            ->setContextMenuWidth('56')
            ->setConfigurableAreas(['after-wrapper' => 'docs.datatable.partials.full-spec-modals'])
            ->setPerPageAccepted([5, 10, 25, 50])
            ->setDefaultPerPage(5);
    }

    public function builder(): Builder
    {
        return User::query()
            ->select(['id', 'name', 'email', 'role', 'email_verified_at', 'created_at'])
            ->when(trim($this->searchId) !== '', function (Builder $q): void {
                $idExpr = $q->getConnection()->getDriverName() === 'mysql' ? 'CAST(id AS CHAR)' : 'CAST(id AS TEXT)';
                $q->whereRaw("{$idExpr} LIKE ?", ['%' . trim($this->searchId) . '%']);
            })
            ->when(trim($this->searchName) !== '', fn (Builder $q) => $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower(trim($this->searchName)) . '%']))
            ->when(trim($this->searchEmail) !== '', fn (Builder $q) => $q->whereRaw('LOWER(email) LIKE ?', ['%' . strtolower(trim($this->searchEmail)) . '%']))
            ->when(! $this->hasSorts(), fn (Builder $q) => $q->orderBy('id', 'asc'));
    }

    public function filters(): array
    {
        return [
            SelectFilter::make('Domain Email', 'domain')
                ->options([
                    '' => 'Semua Domain',
                    'example.com' => '@example.com',
                    'example.org' => '@example.org',
                    'example.net' => '@example.net',
                ])
                ->filter(function (Builder $builder, string $value): void {
                    if ($value !== '') {
                        $builder->where('email', 'like', '%' . $value);
                    }
                }),

            SelectFilter::make('Status', 'status')
                ->options([
                    '' => 'Semua Status',
                    'active' => 'Aktif',
                    'pending' => 'Pending',
                ])
                ->filter(function (Builder $builder, string $value): void {
                    if ($value === 'active') {
                        $builder->whereNotNull('email_verified_at');
                    } elseif ($value === 'pending') {
                        $builder->whereNull('email_verified_at');
                    }
                }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')
                ->sortable()
                ->secondaryHeader(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchId" placeholder="ID..." class="w-16" />'))
                ->footer(fn ($rows) => 'Baris: ' . $rows->count())
                ->html(),

            EditableColumn::make('Name', 'name')
                ->idPrefix('dt-full-spec-name')
                ->sortable()
                ->searchable()
                ->wireSave('updateCell')
                ->secondaryHeader(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchName" placeholder="Cari nama..." class="min-w-36" />'))
                ->footer(fn ($rows) => $rows->filter(fn ($row) => str_ends_with((string) $row->email, '@example.com'))->count() . ' @example.com')
                ->block(),

            Column::make('Email', 'email')
                ->sortable()
                ->searchable()
                ->secondaryHeader(fn () => Blade::render('<vibe:input size="sm" wire:model.live.debounce.300ms="searchEmail" placeholder="Cari email..." class="min-w-44" />'))
                ->footer(fn ($rows) => $rows->unique(fn ($row) => substr(strrchr((string) $row->email, '@') ?: '', 1))->count() . ' domain')
                ->html(),

            EditableColumn::make('Role', 'role')
                ->idPrefix('dt-full-spec-role')
                ->sortable()
                ->searchable()
                ->select(['admin' => 'Admin', 'editor' => 'Editor', 'viewer' => 'Viewer'])
                ->wireSave('updateCell')
                ->footer(fn ($rows) => $rows->filter(fn ($row) => $this->normalizeRole($row->role) === 'admin')->count() . ' admin'),

            Column::make('Status', 'email_verified_at')
                ->sortable()
                ->format(fn ($value) => $value !== null
                    ? Blade::render('<vibe:badge variant="success" size="sm" dot class="rounded-full">Aktif</vibe:badge>')
                    : Blade::render('<vibe:badge variant="secondary" size="sm" dot class="rounded-full">Pending</vibe:badge>')
                )
                ->footer(fn ($rows) => $rows->filter(fn ($row) => $row->email_verified_at !== null)->count() . ' aktif')
                ->html(),

            Column::make('Created At', 'created_at')
                ->sortable()
                ->footer(fn ($rows) => $rows->max('created_at')?->format('d M Y') ?? '-'),

            Column::make('Aksi')
                ->label(fn ($row) => Blade::render('
                    <vibe:button.group variant="ghost" data-row-record="{{ json_encode($record) }}">
                        <vibe:button
                            type="button"
                            size="icon-xs"
                            variant="ghost"
                            x-on:click.stop="$dispatch(\'full-spec-detail\', JSON.parse($el.closest(\'[data-row-record]\')?.dataset.rowRecord || \'{}\'))"
                            title="Lihat Detail"
                            aria-label="Lihat detail {{ $row->name }}"
                        >
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </vibe:button>
                        <vibe:button.edit
                            size="icon-xs"
                            variant="ghost"
                            action="window.dispatchEvent(new CustomEvent(\'full-spec-edit\', { detail: JSON.parse($el.closest(\'[data-row-record]\')?.dataset.rowRecord || \'{}\') }))"
                        />
                        <vibe:button.delete
                            size="icon-xs"
                            variant="ghost"
                            message="Mode demo aman: penghapusan permanen untuk ID #{{ $row->id }} dinonaktifkan."
                            wire:click="deleteRow({{ $row->id }})"
                        />
                    </vibe:button.group>
                ', ['row' => $row, 'record' => $this->buildUserPayload($row)]))
                ->footer(fn () => 'Klik kanan baris')
                ->html(),
        ];
    }

    public function contextData($row): array
    {
        return $this->buildUserPayload($row);
    }

    public function contextMenu(): string
    {
        return <<<'HTML'
            <vibe:context.label class="normal-case tracking-normal">
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-medium text-foreground truncate" x-text="$context.data.name"></span>
                    <span class="text-[11px] font-normal text-muted-foreground truncate" x-text="$context.data.email"></span>
                </div>
            </vibe:context.label>
            <vibe:context.divider />

            <vibe:context.item @click="$dispatch('full-spec-detail', $context.data)">
                <svg class="size-4 mr-2 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                Lihat Detail
            </vibe:context.item>

            <vibe:context.item @click="$vibe.copy?.(JSON.parse(document.querySelector('#full_spec_table-row-' + $context.data.id + ' [data-row-record]')?.dataset.rowRecord || 'null')?.email || $context.data.email, { toast: true })">
                <svg class="size-4 mr-2 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                Salin Email
            </vibe:context.item>

            <vibe:context.item @click="$dispatch('full-spec-edit', $context.data)">
                <svg class="size-4 mr-2 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                Edit Data
            </vibe:context.item>

            <vibe:context.divider />

            <vibe:context.item.delete
                message="Mode demo aman: penghapusan permanen ke database dinonaktifkan."
                wire:click="deleteRow($context.data.id)"
            />
        HTML;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function saveEditPayload(array $payload): array
    {
        $userId = (int) ($payload['id'] ?? 0);
        if ($userId <= 0) {
            return [
                'ok' => false,
                'errors' => ['name' => 'Pengguna tidak ditemukan.'],
            ];
        }

        $validator = Validator::make([
            'name' => (string) ($payload['name'] ?? ''),
            'email' => (string) ($payload['email'] ?? ''),
            'role' => (string) ($payload['role'] ?? 'viewer'),
            'is_active' => (bool) ($payload['is_active'] ?? false),
        ], [
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'role' => ['required', 'in:admin,editor,viewer'],
            'is_active' => ['boolean'],
        ], [], [
            'name' => 'nama',
            'email' => 'email',
            'role' => 'peran',
            'is_active' => 'status',
        ]);

        if ($validator->fails()) {
            $firstErrors = [];
            foreach ($validator->errors()->messages() as $field => $messages) {
                $firstErrors[$field] = $messages[0] ?? '';
            }

            return [
                'ok' => false,
                'errors' => $firstErrors,
            ];
        }

        $validated = $validator->validated();
        $user = User::query()->findOrFail($userId);
        $user->forceFill([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'role' => $validated['role'],
            'email_verified_at' => $validated['is_active'] ? ($user->email_verified_at ?? now()) : null,
        ])->save();

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => 'Data Diperbarui',
            'message' => "Perubahan untuk {$user->name} (#{$user->id}) telah disimpan ke database.",
        ]);

        return [
            'ok' => true,
            'record' => $this->buildUserPayload($user->fresh() ?? $user),
        ];
    }

    public function updateCell(int $id, string $field, mixed $value): void
    {
        $rules = match ($field) {
            'name' => ['name' => ['required', 'string', 'min:3', 'max:80']],
            'role' => ['role' => ['required', 'in:admin,editor,viewer']],
            default => throw ValidationException::withMessages([
                $field => ['Invalid editable field.'],
            ]),
        };

        Validator::make([$field => $value], $rules)->validate();

        $normalizedValue = $field === 'name' ? trim((string) $value) : (string) $value;
        User::query()->whereKey($id)->update([$field => $normalizedValue]);

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => 'Perubahan Disimpan',
            'message' => "Baris #{$id} ({$field}) diperbarui menjadi {$normalizedValue}.",
        ]);
    }

    public function exportSelected(): ?StreamedResponse
    {
        $ids = $this->resolveTargetUserIds();
        if ($ids === []) {
            $this->dispatch('toast', [
                'type' => 'warning',
                'title' => 'Ekspor CSV',
                'message' => 'Pilih minimal satu baris untuk diekspor.',
            ]);

            return null;
        }

        $count = count($ids);
        $this->clearSelected();

        $this->dispatch('toast', [
            'type' => 'success',
            'title' => 'Ekspor CSV Berhasil',
            'message' => "{$count} data pengguna berhasil diunduh sebagai CSV.",
        ]);

        $filename = 'users-export-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($ids): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Name', 'Email', 'Role', 'Status', 'Created At']);

            foreach (array_chunk($ids, 500) as $chunk) {
                User::query()
                    ->whereKey($chunk)
                    ->orderBy('id')
                    ->get(['id', 'name', 'email', 'role', 'email_verified_at', 'created_at'])
                    ->each(function (User $user) use ($handle): void {
                        fputcsv($handle, [
                            $user->id,
                            $user->name,
                            $user->email,
                            ucfirst($this->normalizeRole($user->role)),
                            $user->email_verified_at !== null ? 'Aktif' : 'Pending',
                            $user->created_at?->format('Y-m-d H:i:s') ?? '',
                        ]);
                    });
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function activateSelected(): void
    {
        $this->updateSelectedVerificationStatus(true);
    }

    public function deactivateSelected(): void
    {
        $this->updateSelectedVerificationStatus(false);
    }

    public function deleteSelected(): void
    {
        $count = count($this->resolveTargetUserIds());
        $this->clearSelected();

        $this->dispatch('toast', [
            'type' => 'info',
            'title' => 'Simulasi Hapus Massal',
            'message' => $count > 0
                ? "{$count} baris dipilih dilewati — hapus permanen dinonaktifkan (demo aman)."
                : 'Pilih minimal satu baris terlebih dahulu.',
        ]);
    }

    public function deleteRow(int $id): void
    {
        $this->dispatch('toast', [
            'type' => 'info',
            'title' => 'Simulasi Hapus Baris',
            'message' => "Baris ID #{$id} tidak dihapus — hapus permanen dinonaktifkan (demo aman).",
        ]);
    }

    protected function normalizeRole(?string $role): string
    {
        return in_array($role, ['admin', 'editor', 'viewer'], true) ? $role : 'viewer';
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildUserPayload(User $user): array
    {
        $role = $this->normalizeRole($user->role);

        return [
            'id' => $user->id,
            'name' => (string) $user->name,
            'email' => (string) $user->email,
            'role' => $role,
            'role_label' => ucfirst($role),
            'is_active' => $user->email_verified_at !== null,
            'verified_at' => $user->email_verified_at?->format('d M Y H:i') ?? 'Belum terverifikasi',
            'created_at' => $user->created_at?->format('d M Y H:i') ?? '-',
        ];
    }

    /**
     * @return list<int>
     */
    protected function resolveTargetUserIds(): array
    {
        if ($this->selectAllIsEnabled()) {
            return (clone $this->baseQuery())
                ->pluck($this->getBuilder()->getModel()->getTable() . '.' . $this->getPrimaryKey())
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        return array_values(array_unique(array_map('intval', $this->getSelected())));
    }

    protected function updateSelectedVerificationStatus(bool $active): void
    {
        $ids = $this->resolveTargetUserIds();
        if ($ids === []) {
            $this->dispatch('toast', [
                'type' => 'warning',
                'title' => 'Status Pengguna',
                'message' => 'Pilih minimal satu baris terlebih dahulu.',
            ]);

            return;
        }

        $updated = 0;
        $timestamp = $active ? now() : null;

        foreach (array_chunk($ids, 500) as $chunk) {
            $updated += User::query()
                ->whereKey($chunk)
                ->update(['email_verified_at' => $timestamp]);
        }

        $this->clearSelected();

        $this->dispatch('toast', [
            'type' => $active ? 'success' : 'info',
            'title' => 'Status Diperbarui',
            'message' => $active
                ? "{$updated} pengguna berhasil diaktifkan di database."
                : "{$updated} pengguna berhasil dinonaktifkan di database.",
        ]);
    }
}
