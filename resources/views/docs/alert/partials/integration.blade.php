{{-- 9. Invocation Methods (1-Column Highlight Blocks) --}}
<x-docs.ui.section
    id="metode-pemanggilan"
    :title="__('docs/alert.integration.title')"
    :description="__('docs/alert.integration.desc')"
    divider
>
    <div class="space-y-5">
        <div class="space-y-2">
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/alert.integration.js_desc')) !!}</p>
            <vibe:highlight language="javascript" :title="__('docs/alert.integration.js_title')">
// Global JS call with configuration options
vibeAlert({
    type: 'success',
    title: 'Saved',
    message: 'Profile details updated successfully.',
    sound: false
});

// Text-only shorthand
vibeAlert('Background export started.');
            </vibe:highlight>
        </div>

        <div class="space-y-2">
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/alert.integration.blade_desc')) !!}</p>
            <vibe:highlight language="blade" :title="__('docs/alert.integration.blade_title')">
{{-- Show on initial load --}}
@@vibeAlert([
    'type' => 'info',
    'title' => 'Welcome Back',
    'message' => 'Your workspace has been restored.',
])

@@if ($errors->any())
    @@vibeAlert([
        'type' => 'error',
        'animation' => 'shake',
        'title' => 'Validation Failed',
        'message' => $errors->first(),
    ])
@@endif
            </vibe:highlight>
        </div>

        <div class="space-y-2">
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/alert.integration.livewire_desc')) !!}</p>
            <vibe:highlight language="php" :title="__('docs/alert.integration.livewire_title')">
use Livewire\Component;

class UserManager extends Component
{
    public function save()
    {
        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Saved!',
            'message' => 'User record updated successfully.',
            'blur' => false,
        ]);
    }
}
            </vibe:highlight>
        </div>

        <div class="space-y-2">
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/alert.integration.alpine_desc')) !!}</p>
            <vibe:highlight language="blade" :title="__('docs/alert.integration.alpine_title')">
<\vibe:button @click="$vibe.alert.success('Changes synced cleanly!')">
    Save Changes
</\vibe:button>

<\vibe:button variant="secondary" @click="$vibe.alerts.close()">
    Close All
</\vibe:button>
            </vibe:highlight>
        </div>

        <div class="space-y-2">
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/alert.integration.laravel_desc')) !!}</p>
            <vibe:highlight language="php" :title="__('docs/alert.integration.laravel_title')">
return redirect()->back()->with('alert_success', 'Operation completed successfully.');
// Also supports: 'alert_error', 'alert_warning', 'alert_info', 'success', 'error', 'warning', 'info'
            </vibe:highlight>
        </div>
    </div>
</x-docs.ui.section>

{{-- 10. Programmatic Control ($vibe.alert & $vibe.alerts) --}}
<x-docs.ui.section
    id="kontrol-programatik"
    :title="__('docs/alert.programmatic.title')"
    :description="__('docs/alert.programmatic.desc')"
    divider
>
    <vibe:preview :title="__('docs/alert.programmatic.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="success" @click="$vibe.alert.success('{{ __('docs/alert.programmatic.success_msg') }}', '{{ __('docs/alert.programmatic.success_title') }}')">
    {{ __('docs/alert.programmatic.success_btn') }}
</\vibe:button>

<\vibe:button variant="destructive" @click="$vibe.alert.error('{{ __('docs/alert.programmatic.error_msg') }}', '{{ __('docs/alert.programmatic.error_title') }}')">
    {{ __('docs/alert.programmatic.error_btn') }}
</\vibe:button>

<\vibe:button variant="warning" @click="$vibe.alert.warning('{{ __('docs/alert.programmatic.warning_msg') }}', '{{ __('docs/alert.programmatic.warning_title') }}')">
    {{ __('docs/alert.programmatic.warning_btn') }}
</\vibe:button>

<\vibe:button variant="info" @click="$vibe.alert.info('{{ __('docs/alert.programmatic.info_msg') }}', '{{ __('docs/alert.programmatic.info_title') }}')">
    {{ __('docs/alert.programmatic.info_btn') }}
</\vibe:button>

<\vibe:button variant="secondary" @click="$vibe.alert.confirm({
    title: '{{ __('docs/alert.programmatic.confirm_title') }}',
    message: '{{ __('docs/alert.programmatic.confirm_msg') }}',
    confirmButton: {
        text: '{{ __('docs/alert.programmatic.confirm_yes') }}',
        action: () => $vibe.toast.success('{{ __('docs/alert.programmatic.confirm_toast') }}')
    }
})">
    {{ __('docs/alert.programmatic.confirm_btn') }}
</\vibe:button>

<\vibe:button variant="secondary" @click="$vibe.alerts.close()">
    {{ __('docs/alert.programmatic.close_all_btn') }}
</\vibe:button>
        </vibe:preview.code>
        @php
            $programmaticConfig = [
                'successMsg' => __('docs/alert.programmatic.success_msg'),
                'successTitle' => __('docs/alert.programmatic.success_title'),
                'errorMsg' => __('docs/alert.programmatic.error_msg'),
                'errorTitle' => __('docs/alert.programmatic.error_title'),
                'warningMsg' => __('docs/alert.programmatic.warning_msg'),
                'warningTitle' => __('docs/alert.programmatic.warning_title'),
                'infoMsg' => __('docs/alert.programmatic.info_msg'),
                'infoTitle' => __('docs/alert.programmatic.info_title'),
                'confirmTitle' => __('docs/alert.programmatic.confirm_title'),
                'confirmMsg' => __('docs/alert.programmatic.confirm_msg'),
                'confirmYes' => __('docs/alert.programmatic.confirm_yes'),
                'confirmToast' => __('docs/alert.programmatic.confirm_toast'),
            ];
        @endphp
        <div x-data="{
            cfg: {{ \Illuminate\Support\Js::from($programmaticConfig) }},
            openConfirm() {
                $vibe.alert.confirm({
                    title: this.cfg.confirmTitle,
                    message: this.cfg.confirmMsg,
                    confirmButton: {
                        text: this.cfg.confirmYes,
                        action: () => $vibe.toast.success(this.cfg.confirmToast),
                    },
                });
            },
        }" class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button :x-data="false" variant="success" @click="$vibe.alert.success(cfg.successMsg, cfg.successTitle)">
                {{ __('docs/alert.programmatic.success_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="destructive" @click="$vibe.alert.error(cfg.errorMsg, cfg.errorTitle)">
                {{ __('docs/alert.programmatic.error_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="warning" @click="$vibe.alert.warning(cfg.warningMsg, cfg.warningTitle)">
                {{ __('docs/alert.programmatic.warning_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="info" @click="$vibe.alert.info(cfg.infoMsg, cfg.infoTitle)">
                {{ __('docs/alert.programmatic.info_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="openConfirm()">
                {{ __('docs/alert.programmatic.confirm_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="$vibe.alerts.close()">
                {{ __('docs/alert.programmatic.close_all_btn') }}
            </vibe:button>
        </div>
    </vibe:preview>
</x-docs.ui.section>
