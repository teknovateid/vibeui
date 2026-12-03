<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Validator;
use Livewire\Component;

class DemoEditable extends Component
{
    public string $projectTitle = 'Vibe UI Inline Workspace';

    public string $projectSummary = 'Zero-idle-DOM inline editing engineered for tables, DataTables, cards, Livewire, and REST APIs.';

    public string $projectStatus = 'active';

    public string $dueDate = '2026-12-15';

    /** @var array<int, array<string, mixed>> */
    public array $teamMembers = [
        ['id' => 1, 'name' => 'Raka Pratama', 'role' => 'admin', 'budget' => 2500000],
        ['id' => 2, 'name' => 'Sinta Dewi', 'role' => 'editor', 'budget' => 1850000],
        ['id' => 3, 'name' => 'Bagus Santoso', 'role' => 'viewer', 'budget' => 950000],
    ];

    public ?string $lastSavedNote = null;

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'projectTitle' => ['required', 'string', 'min:3', 'max:80'],
            'projectSummary' => ['required', 'string', 'min:5'],
            'projectStatus' => ['required', 'in:active,review,archived'],
            'dueDate' => ['required', 'date'],
        ];
    }

    public function updatedProjectTitle(): void
    {
        $this->validateOnly('projectTitle');
        $this->lastSavedNote = __('docs/editable.demo_saved_field', ['field' => 'Title', 'value' => $this->projectTitle]);
    }

    public function updatedProjectSummary(): void
    {
        $this->validateOnly('projectSummary');
        $this->lastSavedNote = __('docs/editable.demo_saved_field', ['field' => 'Summary', 'value' => str($this->projectSummary)->limit(40)]);
    }

    public function updatedProjectStatus(): void
    {
        $this->validateOnly('projectStatus');
        $this->lastSavedNote = __('docs/editable.demo_saved_field', ['field' => 'Status', 'value' => $this->projectStatus]);
    }

    public function updatedDueDate(): void
    {
        $this->validateOnly('dueDate');
        $this->lastSavedNote = __('docs/editable.demo_saved_field', ['field' => 'Due Date', 'value' => $this->dueDate]);
    }

    public function updateMember(int $id, string $field, mixed $value): void
    {
        if ($field === 'name') {
            Validator::make(['name' => $value], ['name' => ['required', 'string', 'min:3', 'max:60']])->validate();
        } elseif ($field === 'role') {
            Validator::make(['role' => $value], ['role' => ['required', 'in:admin,editor,viewer']])->validate();
        } elseif ($field === 'budget') {
            Validator::make(['budget' => $value], ['budget' => ['required', 'numeric', 'min:10000']])->validate();
            $value = (int) $value;
        }

        foreach ($this->teamMembers as &$member) {
            if ((int) $member['id'] === $id) {
                $member[$field] = $value;
                break;
            }
        }
        unset($member);

        $this->lastSavedNote = "Member #{$id} ({$field}) -> {$value}";
    }

    public function render()
    {
        return view('livewire.demo-editable');
    }
}
