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
                ['surface', 'bool', 'false', __('docs/chat.props.chat_items.surface')],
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
                ['reply', 'array | null', 'null', __('docs/chat.props.bubble_items.reply')],
                ['attachments', 'array', '[]', __('docs/chat.props.bubble_items.attachments')],
                ['lightbox', 'bool', 'true', __('docs/chat.props.bubble_items.lightbox')],
                ['reactions', 'array', '[]', __('docs/chat.props.bubble_items.reactions')],
                ['maxWidth', 'string', '\'max-w-[85%] sm:max-w-[75%]\'', __('docs/chat.props.bubble_items.maxWidth')],
                ['locale', '\'en\' | \'id\' | null', 'null', __('docs/chat.props.bubble_items.locale')],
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
            <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="[
                ['header', 'slot', __('docs/chat.props.slots.header')],
                ['composer', 'slot', __('docs/chat.props.slots.composer')],
                ['footer', 'slot', __('docs/chat.props.slots.footer')],
                ['empty', 'slot', __('docs/chat.props.slots.empty')],
                ['avatarSlot', 'slot', __('docs/chat.props.slots.avatarSlot')],
                ['replySlot', 'slot', __('docs/chat.props.slots.replySlot')],
                ['attachmentsSlot', 'slot', __('docs/chat.props.slots.attachmentsSlot')],
                ['actions', 'slot', __('docs/chat.props.slots.actions')],
            ]" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/chat.props.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :items="[
                ['vibe:chat-reaction', '{ emoji, active, count }', __('docs/chat.props.dom_events.reaction')],
                ['vibe:chat-retry', '{ id }', __('docs/chat.props.dom_events.retry')],
                ['vibe:chat-copy', '{ text }', __('docs/chat.props.dom_events.copy')],
            ]" />
        </div>
    </div>
</x-docs.ui.section>
