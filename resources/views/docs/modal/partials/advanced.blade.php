{{-- Forms & Auto-Focus --}}
<x-docs.ui.section
    id="form-autofocus"
    :title="__('docs/modal.form_modal.title')"
    :description="__('docs/modal.form_modal.desc')"
    divider
>
    <vibe:preview :title="__('docs/modal.form_modal.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="primary" @click="$dispatch('open-modal', 'modal-create-user')">
    {{ __('docs/modal.form_modal.btn') }}
</\vibe:button>

<\vibe:modal id="modal-create-user" maxWidth="lg">
    <form @submit.prevent="close()">
        <\vibe:modal.header>
            <span>{{ __('docs/modal.form_modal.modal_title') }}</span>
            <p class="text-sm font-normal text-muted-foreground">{{ __('docs/modal.form_modal.modal_desc') }}</p>
        </\vibe:modal.header>
        <\vibe:modal.content class="space-y-4">
            <\vibe:input label="{{ __('docs/modal.form_modal.field_name') }}" placeholder="{{ __('docs/modal.form_modal.field_name_placeholder') }}" required />
            <\vibe:input type="email" label="{{ __('docs/modal.form_modal.field_email') }}" placeholder="{{ __('docs/modal.form_modal.field_email_placeholder') }}" required />
            <\vibe:select label="{{ __('docs/modal.form_modal.field_role') }}" placeholder="{{ __('docs/modal.form_modal.field_role_placeholder') }}">
                <option value="admin">{{ __('docs/modal.form_modal.role_admin') }}</option>
                <option value="editor">{{ __('docs/modal.form_modal.role_editor') }}</option>
                <option value="viewer">{{ __('docs/modal.form_modal.role_viewer') }}</option>
            </\vibe:select>
        </\vibe:modal.content>
        <\vibe:modal.footer>
            <\vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.form_modal.btn_cancel') }}</\vibe:button>
            <\vibe:button type="submit" variant="primary">{{ __('docs/modal.form_modal.btn_submit') }}</\vibe:button>
        </\vibe:modal.footer>
    </form>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button @click="$dispatch('open-modal', 'modal-create-user-live')" variant="primary">
                {{ __('docs/modal.form_modal.btn') }}
            </vibe:button>

            <vibe:modal id="modal-create-user-live" maxWidth="lg">
                <form @submit.prevent="close()">
                    <vibe:modal.header>
                        <span>{{ __('docs/modal.form_modal.modal_title') }}</span>
                        <p class="text-sm font-normal text-muted-foreground">{{ __('docs/modal.form_modal.modal_desc') }}</p>
                    </vibe:modal.header>
                    <vibe:modal.content class="space-y-4">
                        <vibe:input :label="__('docs/modal.form_modal.field_name')" :placeholder="__('docs/modal.form_modal.field_name_placeholder')" required />
                        <vibe:input type="email" :label="__('docs/modal.form_modal.field_email')" :placeholder="__('docs/modal.form_modal.field_email_placeholder')" required />
                        <vibe:select :label="__('docs/modal.form_modal.field_role')" :placeholder="__('docs/modal.form_modal.field_role_placeholder')">
                            <option value="admin">{{ __('docs/modal.form_modal.role_admin') }}</option>
                            <option value="editor">{{ __('docs/modal.form_modal.role_editor') }}</option>
                            <option value="viewer">{{ __('docs/modal.form_modal.role_viewer') }}</option>
                        </vibe:select>
                    </vibe:modal.content>
                    <vibe:modal.footer>
                        <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.form_modal.btn_cancel') }}</vibe:button>
                        <vibe:button type="submit" variant="primary">{{ __('docs/modal.form_modal.btn_submit') }}</vibe:button>
                    </vibe:modal.footer>
                </form>
            </vibe:modal>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Persistence --}}
<x-docs.ui.section
    id="persistence"
    :title="__('docs/modal.persist.title')"
    :description="__('docs/modal.persist.desc')"
    divider
>
    <div class="space-y-4">
        <vibe:preview :title="__('docs/modal.persist.preview_title')">
            <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-persist-demo')">
    Open Persistent Modal
</\vibe:button>
<\vibe:button
    variant="secondary"
    @click="localStorage.removeItem('vibe_modal_modal-persist-demo'); $vibe.toast.info('Saved state cleared.')"
>
    Reset Saved State
</\vibe:button>

<\vibe:modal id="modal-persist-demo" :persist="true" maxWidth="md">
    <\vibe:modal.header>
        <span>Release Announcement</span>
        <p class="text-sm font-normal text-muted-foreground">Remembers dismissal in localStorage.</p>
    </\vibe:modal.header>
    <\vibe:modal.content class="space-y-3 text-sm">
        <\vibe:card.alert variant="info" description="Reload the page after dismissing to confirm persistence." />
        <p class="font-medium text-foreground">Included features</p>
        <ul class="list-disc pl-5 space-y-1 text-muted-foreground text-xs">
            <li>Remembers open/dismissed state across reloads</li>
            <li>Scoped per modal id</li>
            <li>Clearable via localStorage.removeItem()</li>
        </ul>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">Dismiss</\vibe:button>
        <\vibe:button type="button" variant="primary" @click="close">Got It</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button @click="$dispatch('open-modal', 'modal-persist-demo-live')" variant="secondary">
                    {{ __('docs/modal.persist.btn') }}
                </vibe:button>
                <vibe:button
                    variant="secondary"
                    @click="localStorage.removeItem('vibe_modal_modal-persist-demo-live'); $vibe.toast.info(@js(__('docs/modal.persist.reset_toast')))"
                >
                    {{ __('docs/modal.persist.reset_btn') }}
                </vibe:button>

                <vibe:modal id="modal-persist-demo-live" :persist="true" maxWidth="md">
                    <vibe:modal.header>
                        <span>{{ __('docs/modal.persist.modal_title') }}</span>
                        <p class="text-sm font-normal text-muted-foreground">{{ __('docs/modal.persist.modal_desc') }}</p>
                    </vibe:modal.header>
                    <vibe:modal.content class="space-y-3 text-sm">
                        <vibe:card.alert variant="info" :description="__('docs/modal.persist.reload_tip')" />
                        <p class="font-medium text-foreground">{{ __('docs/modal.persist.feature_title') }}</p>
                        <ul class="list-disc pl-5 space-y-1 text-muted-foreground text-xs">
                            <li>{{ __('docs/modal.persist.feature_1') }}</li>
                            <li>{{ __('docs/modal.persist.feature_2') }}</li>
                            <li>{{ __('docs/modal.persist.feature_3') }}</li>
                        </ul>
                    </vibe:modal.content>
                    <vibe:modal.footer>
                        <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.persist.btn_dismiss') }}</vibe:button>
                        <vibe:button type="button" variant="primary" @click="close">{{ __('docs/modal.persist.btn_understand') }}</vibe:button>
                    </vibe:modal.footer>
                </vibe:modal>
            </div>
        </vibe:preview>

        <x-docs.ui.callout variant="info">
            {!! \App\Support\DocsText::inline(__('docs/modal.persist.announcement_note')) !!}
        </x-docs.ui.callout>
    </div>
</x-docs.ui.section>

{{-- Livewire Integration (1-column stack) --}}
<x-docs.ui.section
    id="livewire-integration"
    :title="__('docs/modal.livewire.title')"
    :description="__('docs/modal.livewire.desc')"
    divider
>
    <div class="space-y-5">
        <vibe:highlight language="php" :title="__('docs/modal.livewire.backend_title')">
namespace App\Livewire;

use Livewire\Component;

class UserManagement extends Component
{
    public function openCreateModal(): void
    {
        $this->dispatch('open-modal', 'create-user-modal');
    }

    public function saveUser(): void
    {
        $this->dispatch('close-modal', 'create-user-modal');
    }
}
        </vibe:highlight>

        <vibe:highlight language="blade" :title="__('docs/modal.livewire.frontend_title')">
<\vibe:button wire:click="openCreateModal" variant="primary">Add User</\vibe:button>

<\vibe:modal id="create-user-modal">
    <form wire:submit="saveUser">
        <\vibe:modal.header>New User</\vibe:modal.header>
        <\vibe:modal.content class="space-y-4">
            <\vibe:input wire:model="name" label="Name" required />
            <\vibe:input wire:model="email" type="email" label="Email" required />
        </\vibe:modal.content>
        <\vibe:modal.footer>
            <\vibe:button type="button" variant="secondary" @click="close">Cancel</\vibe:button>
            <\vibe:button type="submit" variant="primary">Save</\vibe:button>
        </\vibe:modal.footer>
    </form>
</\vibe:modal>
        </vibe:highlight>
    </div>
</x-docs.ui.section>

{{-- Programmatic Control --}}
<x-docs.ui.section
    id="programmatic-control"
    :title="__('docs/modal.programmatic.title')"
    :description="__('docs/modal.programmatic.desc')"
    divider
>
    <vibe:preview :title="__('docs/modal.programmatic.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.modal('demo-programmatic-modal').show()">Open Modal</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.modal('demo-programmatic-modal').toggle()">Toggle</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.modals.close()">Close All</\vibe:button>

<\vibe:modal id="demo-programmatic-modal" maxWidth="md">
    <\vibe:modal.header>Programmatic Modal</\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground">Controlled via the $vibe.modal(id) API.</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="$vibe.modal('demo-programmatic-modal').close()">Close</\vibe:button>
        <\vibe:button type="button" variant="primary" @click="$vibe.modals.close()">Close All</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-2.5">
            <vibe:button variant="primary" @click="$vibe.modal('demo-programmatic-modal').show()">
                {{ __('docs/modal.programmatic.open_btn') }}
            </vibe:button>
            <vibe:button variant="secondary" @click="$vibe.modal('demo-programmatic-modal').toggle()">
                {{ __('docs/modal.programmatic.toggle_btn') }}
            </vibe:button>
            <vibe:button variant="secondary" @click="$vibe.modals.close()">
                {{ __('docs/modal.programmatic.close_all_btn') }}
            </vibe:button>

            <vibe:modal id="demo-programmatic-modal" maxWidth="md">
                <vibe:modal.header>{{ __('docs/modal.programmatic.modal_title') }}</vibe:modal.header>
                <vibe:modal.content>
                    <p class="text-sm text-muted-foreground">{{ __('docs/modal.programmatic.modal_desc') }}</p>
                </vibe:modal.content>
                <vibe:modal.footer>
                    <vibe:button type="button" variant="secondary" @click="$vibe.modal('demo-programmatic-modal').close()">
                        {{ __('docs/modal.programmatic.close_btn') }}
                    </vibe:button>
                    <vibe:button type="button" variant="primary" @click="$vibe.modals.close()">
                        {{ __('docs/modal.programmatic.close_all_modal_btn') }}
                    </vibe:button>
                </vibe:modal.footer>
            </vibe:modal>
        </div>
    </vibe:preview>
</x-docs.ui.section>
