<div class="w-full max-w-2xl space-y-5">
    <vibe:card>
        <vibe:card.header>
            <vibe:card.title class="w-full">
                <vibe:editable
                    wire:model="projectTitle"
                    :value="$projectTitle"
                    :label="__('docs/editable.livewire.card_title')"
                    variant="flush"
                    block
                    saved-toast
                />
            </vibe:card.title>
        </vibe:card.header>
        <vibe:card.content class="space-y-4">
            <vibe:editable
                wire:model="projectSummary"
                :value="$projectSummary"
                type="textarea"
                :rows="2"
                :label="__('docs/editable.livewire.card_summary')"
                variant="outline"
                block
            />

            <div class="grid gap-4 sm:grid-cols-2">
                <vibe:editable
                    wire:model="projectStatus"
                    :value="$projectStatus"
                    :display-value="ucfirst($projectStatus)"
                    :label="__('docs/editable.livewire.card_status')"
                    variant="outline"
                    :save-on-change="true"
                    block
                >
                    <x-slot:editor>
                        <vibe:select
                            name="projectStatus"
                            :options="['active' => 'Active', 'review' => 'In Review', 'archived' => 'Archived']"
                            :value="$projectStatus"
                        />
                    </x-slot:editor>
                </vibe:editable>

                <vibe:editable
                    wire:model="dueDate"
                    :value="$dueDate"
                    :label="__('docs/editable.livewire.card_due_date')"
                    variant="outline"
                    :save-on-change="true"
                    block
                >
                    <x-slot:editor>
                        <vibe:date-time name="dueDate" :value="$dueDate" />
                    </x-slot:editor>
                </vibe:editable>
            </div>
        </vibe:card.content>
        @if ($lastSavedNote)
            <vibe:card.footer class="text-xs text-muted-foreground">
                Livewire Sync: <span class="font-medium text-foreground">{{ $lastSavedNote }}</span>
            </vibe:card.footer>
        @endif
    </vibe:card>

    <div class="space-y-2.5">
        <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
            {{ __('docs/editable.livewire.table_heading') }}
        </p>
        <vibe:table>
            <vibe:table.header>
                <vibe:table.column>Name</vibe:table.column>
                <vibe:table.column>Role</vibe:table.column>
                <vibe:table.column align="right">Budget</vibe:table.column>
            </vibe:table.header>
            <vibe:table.rows>
                @foreach ($teamMembers as $member)
                    <vibe:table.row wire:key="editable-row-{{ $member['id'] }}">
                        <vibe:table.cell>
                            <vibe:editable
                                id="lw-member-name-{{ $member['id'] }}"
                                name="name"
                                :value="$member['name']"
                                wire-save="updateMember"
                                :wire-params="[$member['id'], 'name']"
                                variant="flush"
                                size="sm"
                                block
                            />
                        </vibe:table.cell>
                        <vibe:table.cell>
                            <vibe:editable
                                id="lw-member-role-{{ $member['id'] }}"
                                name="role"
                                type="select"
                                :options="['admin' => 'Admin', 'editor' => 'Editor', 'viewer' => 'Viewer']"
                                :value="$member['role']"
                                wire-save="updateMember"
                                :wire-params="[$member['id'], 'role']"
                                variant="flush"
                                size="sm"
                                :save-on-change="true"
                            />
                        </vibe:table.cell>
                        <vibe:table.cell align="right">
                            <vibe:editable
                                id="lw-member-budget-{{ $member['id'] }}"
                                name="budget"
                                :value="$member['budget']"
                                :display-value="'Rp ' . number_format($member['budget'], 0, ',', '.')"
                                wire-save="updateMember"
                                :wire-params="[$member['id'], 'budget']"
                                variant="flush"
                                size="sm"
                            >
                                <x-slot:editor>
                                    <vibe:input.currency name="budget" :value="$member['budget']" currency="IDR" size="sm" />
                                </x-slot:editor>
                            </vibe:editable>
                        </vibe:table.cell>
                    </vibe:table.row>
                @endforeach
            </vibe:table.rows>
        </vibe:table>
    </div>
</div>
