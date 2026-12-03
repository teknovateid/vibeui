<div class="w-full space-y-6">
    <div class="space-y-6">
        <vibe:card>
            <vibe:card.header>
                <div class="flex items-center justify-between gap-2">
                    <vibe:card.title class="w-full">
                        <vibe:editable
                            wire:model="projectTitle"
                            :value="$projectTitle"
                            label="Project Title (wire:model)"
                            variant="flush"
                            size="md"
                            block
                            saved-toast="true"
                        />
                    </vibe:card.title>
                </div>
            </vibe:card.header>
            <vibe:card.content class="space-y-3">
                <vibe:editable
                    wire:model="projectSummary"
                    :value="$projectSummary"
                    type="textarea"
                    :rows="2"
                    label="Summary (wire:model)"
                    variant="outline"
                    size="sm"
                    block
                />

                <div class="grid gap-3 sm:grid-cols-2 pt-1">
                    <div>
                        <span class="block text-xs font-semibold text-foreground mb-1">Status (&lt;vibe:select&gt; slot)</span>
                        <vibe:editable
                            wire:model="projectStatus"
                            :value="$projectStatus"
                            :display-value="ucfirst($projectStatus)"
                            size="sm"
                            variant="outline"
                            :save-on-change="true"
                        >
                            <x-slot:editor>
                                <vibe:select
                                    name="projectStatus"
                                    size="sm"
                                    :options="['active' => 'Active', 'review' => 'In Review', 'archived' => 'Archived']"
                                    :value="$projectStatus"
                                />
                            </x-slot:editor>
                        </vibe:editable>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-foreground mb-1">Due Date (&lt;vibe:date-time&gt; slot)</span>
                        <vibe:editable
                            wire:model="dueDate"
                            :value="$dueDate"
                            size="sm"
                            variant="outline"
                            :save-on-change="true"
                        >
                            <x-slot:editor>
                                <vibe:date-time name="dueDate" :value="$dueDate" size="sm" />
                            </x-slot:editor>
                        </vibe:editable>
                    </div>
                </div>
            </vibe:card.content>
            @if ($lastSavedNote)
                <vibe:card.footer class="text-xs text-muted-foreground">
                    Livewire Sync: <span class="font-medium text-foreground">{{ $lastSavedNote }}</span>
                </vibe:card.footer>
            @endif
        </vibe:card>

        <div class="space-y-2">
            <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Table Row Inline Edit (wireSave + :wireParams)</p>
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
</div>
