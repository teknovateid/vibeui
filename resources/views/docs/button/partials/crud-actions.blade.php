{{-- 7. Data Show Button (<vibe:button.show>) --}}
<x-docs.ui.section
    id="button-show"
    :title="__('docs/button.button_show.title')"
    :description="__('docs/button.button_show.desc')"
    divider
>
    <div class="space-y-6">
        <vibe:preview :title="__('docs/button.button_show.preview_title')">
            <vibe:preview.code>
{{-- Text & Icon Triggers targeting #user-detail-modal --}}
<\vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" variant="primary">
    {{ __('docs/button.button_show.trigger_btn') }}
</\vibe:button.show>
<\vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" variant="secondary">
    {{ __('docs/button.button_show.trigger_profile') }}
</\vibe:button.show>
<\vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" size="icon-xs" variant="ghost" aria-label="{{ __('docs/button.button_delete.table_view_title') }}" />
<\vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" size="icon-md" variant="secondary" aria-label="{{ __('docs/button.button_delete.table_view_title') }}" />

<\vibe:modal id="user-detail-modal" max-width="2xl">
    <div class="p-6 space-y-5">
        <div class="flex items-center gap-4">
            <\vibe:avatar vibe:show="avatar" size="xl" />
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-lg font-bold text-foreground" vibe:show="name"></h3>
                    <\vibe:badge variant="success" vibe:show="status" />
                </div>
                <p class="text-xs text-muted-foreground" vibe:show="email"></p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <\vibe:input name="name" label="{{ __('docs/button.button_show.field_name') }}" />
            <\vibe:input name="email" label="{{ __('docs/button.button_show.field_email') }}" />
            <\vibe:select name="role" label="{{ __('docs/button.button_show.field_role') }}" :options="['admin' => __('docs/button.button_show.role_admin'), 'user' => __('docs/button.button_show.role_user')]" />
            <div class="flex items-center pt-5">
                <\vibe:switch name="is_active" label="{{ __('docs/button.button_show.field_active') }}" />
            </div>
        </div>

        <\vibe:table dense>
            ...
            <tbody vibe:show:each="products">
                <template>
                    <tr>
                        <td vibe:show="$iteration"></td>
                        <td vibe:show="name"></td>
                        <td vibe:show="price"></td>
                    </tr>
                </template>
            </tbody>
        </\vibe:table>
    </div>
</\vibe:modal>
            </vibe:preview.code>
            <div class="w-full max-w-2xl space-y-5">
                <div class="space-y-2.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                        {{ __('docs/button.button_show.text_label') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" variant="primary">
                            {{ __('docs/button.button_show.trigger_btn') }}
                        </vibe:button.show>
                        <vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" variant="secondary">
                            {{ __('docs/button.button_show.trigger_profile') }}
                        </vibe:button.show>
                    </div>
                </div>

                <div class="border-t border-border/60 pt-4 space-y-2.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                        {{ __('docs/button.button_show.icon_label') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-2.5">
                        <vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" size="icon-xs" variant="ghost" :aria-label="__('docs/button.button_delete.table_view_title') . ' (icon-xs)'" />
                        <vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" size="icon-sm" variant="ghost" :aria-label="__('docs/button.button_delete.table_view_title') . ' (icon-sm)'" />
                        <vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" size="icon-md" variant="secondary" :aria-label="__('docs/button.button_delete.table_view_title') . ' (icon-md)'" />
                    </div>
                </div>
            </div>
        </vibe:preview>

        <div class="space-y-3">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/button.execution_modes_title') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_show.mode_1_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_show.mode_1_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.show
    :url="route('users.show', $user)"
    target="user-detail-modal"
    variant="primary"
>
    {{ __('docs/button.button_show.trigger_profile') }}
</\vibe:button.show>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_show.mode_2_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_show.mode_2_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.show
    url="/api/users/summary"
    target="#summary-detail-panel"
    variant="secondary"
/>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_show.mode_3_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_show.mode_3_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.show
    url="/api/reports/detail"
    method="POST"
    :body="['id' => $item->id]"
    target="report-sheet"
/>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_show.mode_4_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_show.mode_4_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.show
    :url="route('users.show', $user)"
    target="user-detail-modal"
    size="icon-xs"
    aria-label="{{ __('docs/button.button_delete.table_view_title') }}"
/>
                    </vibe:highlight>
                </vibe:card>
            </div>
        </div>
    </div>

    <vibe:modal id="user-detail-modal" max-width="2xl">
        <div class="p-6 space-y-6">
            <div class="flex items-center gap-4">
                <vibe:avatar vibe:show="avatar" size="xl" />
                <div>
                    <div class="flex items-center gap-2">
                        <h3 vibe:toc:ignore class="text-lg font-bold text-foreground" vibe:show="name"></h3>
                        <vibe:badge variant="success" vibe:show="status"></vibe:badge>
                    </div>
                    <p class="text-xs text-muted-foreground" vibe:show="email"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <vibe:input name="name" :label="__('docs/button.button_show.field_name')" />
                <vibe:input name="email" :label="__('docs/button.button_show.field_email')" />
                <vibe:textarea name="bio" :label="__('docs/button.button_show.field_bio')" class="sm:col-span-2" rows="2" />
                <vibe:select name="role" :label="__('docs/button.button_show.field_role')" :options="['admin' => __('docs/button.button_show.role_admin'), 'user' => __('docs/button.button_show.role_user')]" />
                <div class="flex items-center pt-5">
                    <vibe:switch name="is_active" :label="__('docs/button.button_show.field_active')" />
                </div>
            </div>

            <div class="space-y-2">
                <h4 vibe:toc:ignore class="text-xs font-semibold text-foreground uppercase tracking-wider">
                    {{ __('docs/button.button_show.products_heading') }}
                </h4>
                <vibe:table dense>
                    <vibe:table.header>
                        <vibe:table.column class="w-12 text-center">{{ __('docs/button.button_show.col_no') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/button.button_show.col_product') }}</vibe:table.column>
                        <vibe:table.column class="text-right">{{ __('docs/button.button_show.col_price') }}</vibe:table.column>
                    </vibe:table.header>
                    <tbody vibe:show:each="products" class="divide-y divide-border/60">
                        <template>
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="py-2.5 px-3 text-center text-xs text-muted-foreground" vibe:show="$iteration"></td>
                                <td class="py-2.5 px-3 font-medium text-foreground" vibe:show="name"></td>
                                <td class="py-2.5 px-3 text-right font-semibold text-primary" vibe:show="price"></td>
                            </tr>
                        </template>
                        <tr vibe:show:empty class="show-empty hidden">
                            <td colspan="3" class="py-4 text-center text-xs text-muted-foreground">
                                {{ __('docs/button.button_show.empty_products') }}
                            </td>
                        </tr>
                    </tbody>
                </vibe:table>
            </div>
        </div>
    </vibe:modal>
</x-docs.ui.section>

{{-- 8. Edit Button (<vibe:button.edit>) --}}
<x-docs.ui.section
    id="button-edit"
    :title="__('docs/button.button_edit.title')"
    :description="__('docs/button.button_edit.desc')"
    divider
>
    @php
        $sampleUser = [
            'name' => 'Fahril Royanza',
            'email' => 'fahril@teknovate.co.id',
            'role' => 'Administrator',
        ];
        $readyToastJs = '$vibe.toast.info(' . json_encode(__('docs/button.button_edit.ready_toast')) . ')';
        $savedToastJs = json_encode(__('docs/button.button_edit.saved_toast'));
    @endphp

    <div class="space-y-6">
        <vibe:preview :title="__('docs/button.button_edit.preview_instant_title')">
            <vibe:preview.code>
<\vibe:button.edit
    target="demo-edit-sheet"
    :data="$sampleUser"
    action="/dashboard/users/update/1"
    onSuccess="$vibe.toast.info('{{ __('docs/button.button_edit.ready_toast') }}')"
    variant="primary"
>
    {{ __('docs/button.button_edit.trigger_sheet') }}
</\vibe:button.edit>

<\vibe:button.edit
    target="demo-edit-modal"
    :data="$sampleUser"
    action="/dashboard/users/update/1"
    size="icon-md"
    variant="secondary"
    aria-label="{{ __('docs/button.button_edit.trigger_modal_icon') }}"
/>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button.edit
                    target="demo-edit-sheet"
                    :data="$sampleUser"
                    action="/dashboard/users/update/1"
                    :onSuccess="$readyToastJs"
                    variant="primary"
                >
                    {{ __('docs/button.button_edit.trigger_sheet') }}
                </vibe:button.edit>

                <vibe:button.edit
                    target="demo-edit-modal"
                    :data="$sampleUser"
                    action="/dashboard/users/update/1"
                    size="icon-md"
                    variant="secondary"
                    :aria-label="__('docs/button.button_edit.trigger_modal_icon')"
                />
            </div>
        </vibe:preview>

        <div class="space-y-3">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/button.execution_modes_title') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_edit.scenario_1_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_edit.scenario_1_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.edit
    target="user-sheet"
    :data="$user"
    :action="route('users.update', $user)"
/>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_edit.scenario_2_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_edit.scenario_2_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.edit
    target="user-modal"
    url="/api/users/1"
    action="/users/update/1"
/>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_edit.scenario_3_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_edit.scenario_3_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.edit
    wire:click="edit(@{{ $user->id }})"
    size="icon-md"
/>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_edit.scenario_4_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_edit.scenario_4_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.edit
    :href="route('users.edit', $user)"
    variant="secondary"
>
    Edit
</\vibe:button.edit>
                    </vibe:highlight>
                </vibe:card>
            </div>
        </div>
    </div>

    <vibe:sheet id="demo-edit-sheet" size="md">
        <div class="p-6 space-y-5">
            <div>
                <h3 vibe:toc:ignore class="text-base font-bold text-foreground">{{ __('docs/button.button_edit.sheet_title') }}</h3>
                <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/button.button_edit.sheet_desc') }}</p>
            </div>
            <form action="/dashboard/users/update/1" method="POST" class="space-y-4" @submit.prevent="$vibe.sheet('demo-edit-sheet').close(); $vibe.toast.success({{ $savedToastJs }});">
                @csrf
                <vibe:input name="name" :label="__('docs/button.button_edit.field_name')" :placeholder="__('docs/button.button_edit.field_name_placeholder')" />
                <vibe:input name="email" :label="__('docs/button.button_edit.field_email')" type="email" :placeholder="__('docs/button.button_edit.field_email_placeholder')" />
                <vibe:input name="role" :label="__('docs/button.button_edit.field_role')" :placeholder="__('docs/button.button_edit.field_role_placeholder')" />
                <div class="flex justify-end gap-2 pt-2">
                    <vibe:button type="button" variant="secondary" @click="$vibe.sheet('demo-edit-sheet').close()">{{ __('docs/button.button_edit.cancel_btn') }}</vibe:button>
                    <vibe:button type="submit" variant="primary">{{ __('docs/button.button_edit.save_btn') }}</vibe:button>
                </div>
            </form>
        </div>
    </vibe:sheet>

    <vibe:modal id="demo-edit-modal">
        <div class="p-6 space-y-5">
            <div>
                <h3 vibe:toc:ignore class="text-base font-bold text-foreground">{{ __('docs/button.button_edit.modal_title') }}</h3>
                <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/button.button_edit.modal_desc') }}</p>
            </div>
            <form action="/dashboard/users/update/1" method="POST" class="space-y-4" @submit.prevent="$vibe.modal('demo-edit-modal').close(); $vibe.toast.success({{ $savedToastJs }});">
                @csrf
                <vibe:input name="name" :label="__('docs/button.button_edit.field_name')" />
                <vibe:input name="email" :label="__('docs/button.button_edit.field_email')" type="email" />
                <div class="flex justify-end gap-2 pt-2">
                    <vibe:button type="button" variant="secondary" @click="$vibe.modal('demo-edit-modal').close()">{{ __('docs/button.button_edit.cancel_btn') }}</vibe:button>
                    <vibe:button type="submit" variant="primary">{{ __('docs/button.button_edit.save_btn') }}</vibe:button>
                </div>
            </form>
        </div>
    </vibe:modal>
</x-docs.ui.section>

{{-- 9. Delete Button (<vibe:button.delete>) --}}
<x-docs.ui.section
    id="button-delete"
    :title="__('docs/button.button_delete.title')"
    :description="__('docs/button.button_delete.desc')"
    divider
>
    <div class="space-y-6">
        @php
            $deleteSuccessAction = 'vibeAlert(' . json_encode([
                'type' => 'success',
                'title' => __('docs/button.button_delete.deleted_title'),
                'message' => __('docs/button.button_delete.deleted_item_msg'),
            ]) . ')';
            $customConfirmAction = 'vibeAlert(' . json_encode([
                'type' => 'info',
                'title' => __('docs/button.button_delete.custom_done_title'),
                'message' => __('docs/button.button_delete.custom_done_msg'),
            ]) . ')';
            $tableDeleteAction = 'vibeAlert(' . json_encode([
                'type' => 'success',
                'title' => __('docs/button.button_delete.deleted_toast_title'),
                'message' => __('docs/button.button_delete.deleted_toast_msg'),
            ]) . ')';
        @endphp

        <vibe:preview :title="__('docs/button.button_delete.preview_title')">
            <vibe:preview.code>
{{-- Icon, Text, Secondary & Pill Triggers --}}
<\vibe:button.delete action="vibeAlert({ type: 'success', title: '{{ __('docs/button.button_delete.deleted_title') }}' })" />
<\vibe:button.delete action="...">{{ __('docs/button.button_delete.trigger_btn') }}</\vibe:button.delete>
<\vibe:button.delete variant="secondary" action="...">{{ __('docs/button.button_delete.trigger_btn') }}</\vibe:button.delete>
<\vibe:button.delete class="rounded-full" action="...">{{ __('docs/button.button_delete.trigger_btn') }}</\vibe:button.delete>

{{-- Custom Confirmation Copy --}}
<\vibe:button.delete
    title="{{ __('docs/button.button_delete.custom_title') }}"
    message="{{ __('docs/button.button_delete.custom_message') }}"
    confirm-text="{{ __('docs/button.button_delete.custom_confirm_text') }}"
    cancel-text="{{ __('docs/button.button_delete.custom_cancel_text') }}"
    action="..."
>
    {{ __('docs/button.button_delete.trigger_account') }}
</\vibe:button.delete>
            </vibe:preview.code>
            <div class="w-full max-w-2xl space-y-5">
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <vibe:button.delete :action="$deleteSuccessAction" :aria-label="__('docs/button.button_delete.trigger_btn')" />
                    <vibe:button.delete :action="$deleteSuccessAction">{{ __('docs/button.button_delete.trigger_btn') }}</vibe:button.delete>
                    <vibe:button.delete variant="secondary" :action="$deleteSuccessAction">{{ __('docs/button.button_delete.trigger_btn') }}</vibe:button.delete>
                    <vibe:button.delete class="rounded-full" :action="$deleteSuccessAction">{{ __('docs/button.button_delete.trigger_btn') }}</vibe:button.delete>
                </div>

                <div class="border-t border-border/60 pt-4 flex justify-center">
                    <vibe:button.delete
                        :title="__('docs/button.button_delete.custom_title')"
                        :message="__('docs/button.button_delete.custom_message')"
                        :confirm-text="__('docs/button.button_delete.custom_confirm_text')"
                        :cancel-text="__('docs/button.button_delete.custom_cancel_text')"
                        :action="$customConfirmAction"
                    >
                        {{ __('docs/button.button_delete.trigger_account') }}
                    </vibe:button.delete>
                </div>
            </div>
        </vibe:preview>

        <vibe:preview :title="__('docs/button.button_delete.preview_table_title')">
            <vibe:preview.code>
<\vibe:table dense>
    <\vibe:table.rows>
        <\vibe:table.row>
            <\vibe:table.cell variant="strong">Masum Parvej</\vibe:table.cell>
            <\vibe:table.cell variant="muted">masum@hugeicons.com</\vibe:table.cell>
            <\vibe:table.cell><\vibe:badge variant="primary" size="xs">Admin</\vibe:badge></\vibe:table.cell>
            <\vibe:table.cell align="right">
                <div class="flex items-center justify-end gap-1">
                    <\vibe:button.show :url="route('docs.button.show-demo')" target="user-detail-modal" size="icon-xs" variant="ghost" />
                    <\vibe:button.delete size="icon-xs" variant="ghost" action="..." />
                </div>
            </\vibe:table.cell>
        </\vibe:table.row>
    </\vibe:table.rows>
</\vibe:table>
            </vibe:preview.code>
            <div class="w-full max-w-2xl">
                <vibe:table dense>
                    <vibe:table.header>
                        <vibe:table.column>{{ __('docs/button.button_delete.table_user') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/button.button_delete.table_email') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/button.button_delete.table_role') }}</vibe:table.column>
                        <vibe:table.column align="right">{{ __('docs/button.button_delete.table_action') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        @foreach ([
                            ['Masum Parvej', 'masum@hugeicons.com', 'Admin', 'primary'],
                            ['Jane Doe', 'jane@example.com', 'Member', 'outline'],
                        ] as [$userName, $userEmail, $roleLabel, $roleVariant])
                            <vibe:table.row>
                                <vibe:table.cell variant="strong">{{ $userName }}</vibe:table.cell>
                                <vibe:table.cell variant="muted" class="text-xs font-mono">{{ $userEmail }}</vibe:table.cell>
                                <vibe:table.cell>
                                    <vibe:badge :variant="$roleVariant" size="xs">{{ $roleLabel }}</vibe:badge>
                                </vibe:table.cell>
                                <vibe:table.cell align="right">
                                    <div class="flex items-center justify-end gap-1">
                                        <vibe:button.show
                                            :url="route('docs.button.show-demo')"
                                            target="user-detail-modal"
                                            size="icon-xs"
                                            variant="ghost"
                                            :aria-label="__('docs/button.button_delete.table_view_title') . ': ' . $userName"
                                        />
                                        <vibe:button.delete
                                            size="icon-xs"
                                            variant="ghost"
                                            :action="$tableDeleteAction"
                                            :aria-label="__('docs/button.button_delete.table_delete_title') . ': ' . $userName"
                                        />
                                    </div>
                                </vibe:table.cell>
                            </vibe:table.row>
                        @endforeach
                    </vibe:table.rows>
                </vibe:table>
            </div>
        </vibe:preview>

        <div class="space-y-3">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/button.execution_modes_title') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_delete.method_livewire_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_delete.method_livewire_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.delete
    wire:click="deleteRecord(@{{ $item->id }})"
    size="icon-md"
/>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_delete.method_url_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_delete.method_url_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.delete
    :url="route('users.destroy', $user)"
    variant="secondary"
/>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_delete.method_ajax_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_delete.method_ajax_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.delete
    :url="route('api.users.destroy', $user)"
    :ajax="true"
    onSuccess="$vibe.toast.success('{{ __('docs/button.button_delete.deleted_title') }}')"
/>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_delete.method_action_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_delete.method_action_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.delete
    action="handleDelete(item.id)"
    variant="destructive"
/>
                    </vibe:highlight>
                </vibe:card>
            </div>
        </div>
    </div>
</x-docs.ui.section>
