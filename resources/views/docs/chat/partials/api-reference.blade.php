<x-docs.ui.section
    id="referensi-props"
    :title="__('docs/chat.props.title')"
    :description="__('docs/chat.props.desc')"
    :divider="false"
>
    <div class="space-y-8">
        <div class="space-y-2.5">
            <h3 id="api-chat" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.chat_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'auto', __('docs/chat.props.chat_items.id')],
                ['align', '\'split\' | \'left\' | \'right\'', '\'split\'', __('docs/chat.props.chat_items.align')],
                ['gap', '\'sm\' | \'md\' | \'lg\'', '\'md\'', __('docs/chat.props.chat_items.gap')],
                ['autoScroll', 'bool', 'false', __('docs/chat.props.chat_items.autoScroll')],
                ['fullHeight', 'bool', 'false', __('docs/chat.props.chat_items.fullHeight')],
                ['surface', 'bool | null', 'auto', __('docs/chat.props.chat_items.surface')],
                ['headerVariant', '\'default\' | \'transparent\' | \'glass\' | \'muted\'', '\'default\'', __('docs/chat.props.chat_items.headerVariant')],
                ['composerVariant', '\'default\' | \'transparent\' | \'floating\' | \'glass\' | \'muted\'', '\'default\'', __('docs/chat.props.chat_items.composerVariant')],
                ['footerVariant', '\'default\' | \'transparent\' | \'glass\' | \'muted\'', '\'default\'', __('docs/chat.props.chat_items.footerVariant')],
                ['label', 'string | null', 'null', __('docs/chat.props.chat_items.label')],
                ['emptyTitle', 'string | null', 'null', __('docs/chat.props.chat_items.emptyTitle')],
                ['emptyDescription', 'string | null', 'null', __('docs/chat.props.chat_items.emptyDescription')],
                ['locale', '\'en\' | \'id\' | null', 'null', __('docs/chat.props.chat_items.locale')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-bubble" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.bubble_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'null', __('docs/chat.props.bubble_items.id')],
                ['position', '\'start\' | \'end\' | \'left\' | \'right\' | \'incoming\' | \'outgoing\'', '\'start\'', __('docs/chat.props.bubble_items.position')],
                ['variant', '\'auto\' | \'default\' | \'primary\' | \'secondary\' | \'soft\' | \'bordered\' | \'minimal\' | \'info\' | \'success\' | \'warning\' | \'destructive\'', '\'auto\'', __('docs/chat.props.bubble_items.variant')],
                ['size', '\'sm\' | \'md\' | \'lg\'', '\'md\'', __('docs/chat.props.bubble_items.size')],
                ['tail', 'bool', 'true', __('docs/chat.props.bubble_items.tail')],
                ['grouped', 'bool', 'false', __('docs/chat.props.bubble_items.grouped')],
                ['avatar', 'string | array | null', 'null', __('docs/chat.props.bubble_items.avatar')],
                ['avatarSize', '\'xs\' | \'sm\' | \'md\'', '\'sm\'', __('docs/chat.props.bubble_items.avatarSize')],
                ['showAvatar', 'bool', 'true', __('docs/chat.props.bubble_items.showAvatar')],
                ['name', 'string | null', 'null', __('docs/chat.props.bubble_items.name')],
                ['role', 'string | null', 'null', __('docs/chat.props.bubble_items.role')],
                ['time', 'string | null', 'null', __('docs/chat.props.bubble_items.time')],
                ['edited', 'bool | string', 'false', __('docs/chat.props.bubble_items.edited')],
                ['status', '\'sending\' | \'sent\' | \'delivered\' | \'read\' | \'error\' | null', 'null', __('docs/chat.props.bubble_items.status')],
                ['errorMessage', 'string | null', 'null', __('docs/chat.props.bubble_items.errorMessage')],
                ['showStatusLabel', 'bool', 'true', __('docs/chat.props.bubble_items.showStatusLabel')],
                ['preserveWhitespace', 'bool', 'false', __('docs/chat.props.bubble_items.preserveWhitespace')],
                ['rich', 'bool', 'false', __('docs/chat.props.bubble_items.rich')],
                ['reply', 'array | null', 'null', __('docs/chat.props.bubble_items.reply')],
                ['replyStyle', '\'inset\' | \'above\' | \'minimal\'', '\'inset\'', __('docs/chat.props.bubble_items.replyStyle')],
                ['attachments', 'array', '[]', __('docs/chat.props.bubble_items.attachments')],
                ['lightbox', 'bool', 'true', __('docs/chat.props.bubble_items.lightbox')],
                ['reactions', 'array', '[]', __('docs/chat.props.bubble_items.reactions')],
                ['copyable', 'bool', 'false', __('docs/chat.props.bubble_items.copyable')],
                ['editable', 'bool', 'false', __('docs/chat.props.bubble_items.editable')],
                ['deletable', 'bool', 'false', __('docs/chat.props.bubble_items.deletable')],
                ['actionButtons', 'array', '[]', __('docs/chat.props.bubble_items.actionButtons')],
                ['actionsVisibility', '\'hover\' | \'always\'', '\'hover\'', __('docs/chat.props.bubble_items.actionsVisibility')],
                ['actionsLayout', '\'toolbar\' | \'dropdown\' | \'split\' | \'below\'', '\'toolbar\'', __('docs/chat.props.bubble_items.actionsLayout')],
                ['buttons', 'array | slot', '[]', __('docs/chat.props.bubble_items.buttons')],
                ['buttonsPlacement', '\'below\' | \'inside\'', '\'below\'', __('docs/chat.props.bubble_items.buttonsPlacement')],
                ['maxWidth', 'string', '\'max-w-[85%] sm:max-w-[75%]\'', __('docs/chat.props.bubble_items.maxWidth')],
                ['locale', '\'en\' | \'id\' | null', 'null', __('docs/chat.props.bubble_items.locale')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-confirm" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.confirm_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'auto', __('docs/chat.props.confirm_items.id')],
                ['type', '\'action\' | \'code\' | \'question\' | \'summary\'', '\'action\'', __('docs/chat.props.confirm_items.type')],
                ['status', '\'pending\' | \'submitting\' | \'approved\' | \'answered\' | \'rejected\' | \'skipped\' | \'expired\' | \'error\'', '\'pending\'', __('docs/chat.props.confirm_items.status')],
                ['risk', '\'info\' | \'warning\' | \'destructive\'', '\'info\'', __('docs/chat.props.confirm_items.risk')],
                ['title', 'string | null', 'null', __('docs/chat.props.confirm_items.title')],
                ['description', 'string | null', 'null', __('docs/chat.props.confirm_items.description')],
                ['tool', 'string | null', 'null', __('docs/chat.props.confirm_items.tool')],
                ['params', 'array | string | null', 'null', __('docs/chat.props.confirm_items.params')],
                ['editableParams', 'bool', 'false', __('docs/chat.props.confirm_items.editableParams')],
                ['allowSessionRemember', 'bool', 'false', __('docs/chat.props.confirm_items.allowSessionRemember')],
                ['code', 'string | null', 'null', __('docs/chat.props.confirm_items.code')],
                ['options', 'array', '[]', __('docs/chat.props.confirm_items.options')],
                ['multiple', 'bool', 'false', __('docs/chat.props.confirm_items.multiple')],
                ['optionsLayout', '\'list\' | \'chips\'', '\'list\'', __('docs/chat.props.confirm_items.optionsLayout')],
                ['allowOther', 'bool', 'false', __('docs/chat.props.confirm_items.allowOther')],
                ['allowSkip', 'bool', 'false', __('docs/chat.props.confirm_items.allowSkip')],
                ['summary', 'array', '[]', __('docs/chat.props.confirm_items.summary')],
                ['total', 'array | string | null', 'null', __('docs/chat.props.confirm_items.total')],
                ['expiresAt / ttl', 'string | int | null', 'null', __('docs/chat.props.confirm_items.expiresAt')],
                ['blocking', 'bool', 'false', __('docs/chat.props.confirm_items.blocking')],
                ['autoResolve', 'bool', 'false', __('docs/chat.props.confirm_items.autoResolve')],
                ['embedded', 'bool', 'false', __('docs/chat.props.confirm_items.embedded')],
                ['escapeToReject', 'bool', 'false', __('docs/chat.props.confirm_items.escapeToReject')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-helpers" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.helpers_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['position', '\'start\' | \'end\' | \'left\' | \'right\'', '\'start\'', __('docs/chat.props.helper_items.typing_position')],
                ['variant', '\'secondary\' | \'primary\' | \'soft\' | \'bordered\'', '\'secondary\'', __('docs/chat.props.helper_items.typing_variant')],
                ['avatar', 'string | array | null', 'null', __('docs/chat.props.helper_items.typing_avatar')],
                ['name', 'string | null', 'null', __('docs/chat.props.helper_items.typing_name')],
                ['label', 'string | null', 'null', __('docs/chat.props.helper_items.typing_label')],
                ['tail', 'bool', 'true', __('docs/chat.props.helper_items.typing_tail')],
                ['label (date)', 'string | null', 'null', __('docs/chat.props.helper_items.date_label')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-parts" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.parts_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['variant (header)', '\'default\' | \'transparent\' | \'glass\' | \'muted\'', '\'default\'', __('docs/chat.props.part_items.header_variant')],
                ['padding (content)', 'null | \'none\' | \'sm\' | \'md\' | \'lg\'', 'auto', __('docs/chat.props.part_items.content_padding')],
                ['align / gap (content)', '\'split\'|\'left\'|\'right\' / \'sm\'|\'md\'|\'lg\'', 'inherit', __('docs/chat.props.part_items.content_align')],
                ['label (content)', 'string | null', 'inherit', __('docs/chat.props.part_items.content_label')],
                ['emptyTitle / emptyDescription (content)', 'string | null', 'inherit', __('docs/chat.props.part_items.content_empty')],
                ['variant (footer)', '\'default\' | \'transparent\' | \'floating\' | \'glass\' | \'muted\'', '\'default\'', __('docs/chat.props.part_items.footer_variant')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="[
                ['header', 'slot', __('docs/chat.props.slots.header')],
                ['composer', 'slot', __('docs/chat.props.slots.composer')],
                ['footer', 'slot', __('docs/chat.props.slots.footer')],
                ['empty', 'slot', __('docs/chat.props.slots.empty')],
                ['avatarSlot', 'slot', __('docs/chat.props.slots.avatarSlot')],
                ['replySlot', 'slot', __('docs/chat.props.slots.replySlot')],
                ['attachmentsSlot', 'slot', __('docs/chat.props.slots.attachmentsSlot')],
                ['extras', 'slot', __('docs/chat.props.slots.extras')],
                ['actions', 'slot', __('docs/chat.props.slots.actions')],
                ['buttons', 'slot', __('docs/chat.props.slots.buttons')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :items="[
                ['vibe:chat-reaction', '{ emoji, active, count }', __('docs/chat.props.dom_events.reaction')],
                ['vibe:chat-reply-click', '{ targetId, reply }', __('docs/chat.props.dom_events.reply_click')],
                ['vibe:chat-retry', '{ id }', __('docs/chat.props.dom_events.retry')],
                ['vibe:chat-copy', '{ id?, text }', __('docs/chat.props.dom_events.copy')],
                ['vibe:chat-edit', '{ id, text }', __('docs/chat.props.dom_events.edit')],
                ['vibe:chat-delete', '{ id, text }', __('docs/chat.props.dom_events.delete')],
                ['vibe:chat-action', '{ id, action, item }', __('docs/chat.props.dom_events.action')],
                ['vibe:chat-scroll', '{ id?, instant?, force? }', __('docs/chat.props.dom_events.scroll')],
                ['vibe:chat-optimistic', '{ id?, text, name?, showTyping?, typingLabel? }', __('docs/chat.props.dom_events.optimistic')],
                ['vibe:chat-optimistic-clear', '{ id? }', __('docs/chat.props.dom_events.optimistic_clear')],
                ['vibe:chat-confirm', '{ id, type, tool, decision, payload, remember, edited }', __('docs/chat.props.dom_events.confirm')],
                ['vibe:chat-confirm-expired', '{ id, type, tool }', __('docs/chat.props.dom_events.confirm_expired')],
                ['vibe:chat-confirm-update', '{ id, status, errorMessage?, resolvedBy?, resolvedAt?, resolvedSummary? }', __('docs/chat.props.dom_events.confirm_update')],
            ]" />
        </div>
    </div>
</x-docs.ui.section>
