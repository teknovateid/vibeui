<?php

return [
    'badge' => 'Conversations & Messaging',
    'group' => 'Data, Overlays & Feedback',
    'title' => 'Chat Bubble',
    'description' => 'Composable conversation thread and chat bubble primitives (`<vibe:chat>`, `<vibe:chat.bubble>`, `<vibe:chat.typing>`, `<vibe:chat.date>`) supporting two-sided split, all-left, and all-right alignments, consecutive message grouping, delivery statuses, quoted replies, uniform `size-16` attachment tiles with Lightbox zoom, reactions, and live `<vibe:textarea>` / `<vibe:textarea.prompt>` composer integration.',

    'hero_preview' => [
        'title' => 'Interactive Conversation Thread (Replies, Attachments, Reactions & Typing)',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish the Blade Chat component templates, `chat.js` Alpine controller, shared CSS utilities, and EN/ID translations via the Vibe UI Artisan CLI.',
        'cli_title' => 'Artisan CLI',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Wrap `<vibe:chat.bubble>` messages inside `<vibe:chat>`. Pass `position="start"` for incoming messages and `position="end"` for outgoing messages (`variant="auto"` pairs incoming `secondary` and outgoing `primary` surfaces automatically).',
        'blade_title' => 'Basic Two-Sided Thread',
    ],

    'alignments' => [
        'title' => 'Alignment Modes (Split, Left & Right)',
        'desc' => 'Switch thread flow globally via `<vibe:chat align="...">` without rewriting child `position` attributes. Choose `align="split"` (two-sided left & right, default), `align="left"` (all messages aligned left like activity/channel feeds), or `align="right"` (all messages aligned right).',
        'interactive_title' => 'Interactive Alignment Switcher (`split` / `left` / `right`)',
        'split_label' => 'Two Sides (`split`)',
        'left_label' => 'All Left (`left`)',
        'right_label' => 'All Right (`right`)',
        'split_title' => '1. Two Sides: Left & Right (`align="split"`)',
        'left_title' => '2. All Messages on Left (`align="left"`)',
        'right_title' => '3. All Messages on Right (`align="right"`)',
    ],

    'variants' => [
        'title' => 'Variants, Grouping, Tails & Status',
        'desc' => 'Pick from `auto`, `default`, `primary`, `secondary`, `soft`, `bordered`, `minimal`, `info`, `success`, `warning`, and `destructive` surfaces, adjust `size` (`sm` | `md` | `lg`), disable tails with `:tail="false"`, collapse rapid bursts using `:grouped="true"`, and display `sending`, `sent`, `delivered`, `read`, or `error` indicators.',
        'variants_title' => 'Bubble Variants, Tail Toggle & Sizes',
        'grouping_title' => 'Consecutive Grouping & Delivery Status Lifecycle',
    ],

    'rich' => [
        'title' => 'Replies, `size-16` Attachments, Reactions & Typing',
        'desc' => 'Separate days with `<vibe:chat.date>`, quote prior messages via `:reply`, attach screenshots and documents rendered as uniform `size-16 rounded-xl` tiles (images zoom cleanly inside ImageLightbox), toggle `reactions`, and indicate live activity via `<vibe:chat.typing>`.',
        'preview_title' => 'Rich Metadata, File Tiles, Lightbox & Typing Dots',
    ],

    'composer_textarea' => [
        'title' => 'Interactive Chat with Standard `<vibe:textarea>`',
        'desc' => 'Embed `<vibe:textarea>` inside `<vibe:chat>` `x-slot:composer` for clean human-to-human messaging with `autoResize`, Enter-to-send (`Shift+Enter` for newline), simulated delivery progression (`sending` -> `sent` -> `read`), and typing feedback.',
        'preview_title' => 'Live Support Thread + `<vibe:textarea>` Composer',
        'placeholder' => 'Write a message (Enter to send, Shift+Enter for new line)...',
        'send_label' => 'Send Message',
        'reset_label' => 'Reset',
        'header_title' => 'Product Support Channel',
        'header_subtitle' => 'Live composer backed by `<vibe:textarea>`',
    ],

    'composer_prompt' => [
        'title' => 'Interactive AI Chat with `<vibe:textarea.prompt>`',
        'desc' => 'Pair `<vibe:chat>` with `<vibe:textarea.prompt>` for multimodal prompts supporting clipboard screenshot paste (`Ctrl/Cmd+V`), drag & drop across the page, `size-16` attachment bubbles with Lightbox preview, and simulated streaming Stop control.',
        'preview_title' => 'Live AI Assistant Thread + `<vibe:textarea.prompt>` Composer',
        'placeholder' => 'Ask anything, paste a screenshot (Ctrl/Cmd+V), or drag files...',
        'info' => 'Supports image & document attachments; sent images open in ImageLightbox.',
        'header_title' => 'Vibe AI Copilot',
        'header_subtitle' => 'Multimodal attachments + Stop streaming',
        'reset_label' => 'Reset Thread',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification for `<vibe:chat>`, `<vibe:chat.bubble>`, `<vibe:chat.typing>`, `<vibe:chat.date>`, named slots, and dispatched DOM events.',
        'chat_title' => '<vibe:chat> Props',
        'bubble_title' => '<vibe:chat.bubble> Props',
        'helpers_title' => '<vibe:chat.typing> & <vibe:chat.date> Props',
        'slots_title' => 'Named Slots',
        'events_title' => 'DOM Events & Payloads',
        'chat_items' => [
            'id' => 'Unique container ID used to scope Alpine chat state and auto-scroll observer.',
            'align' => 'Global alignment mode: `\'split\'` (two sides left/right), `\'left\'` (all start), or `\'right\'` (all end).',
            'gap' => 'Vertical spacing scale between conversation rows (`\'sm\' | \'md\' | \'lg\'`).',
            'autoScroll' => 'Automatically scrolls log to newest message unless user scrolled up over 120px.',
            'surface' => 'Wraps the thread in a bordered card container with subtle header/composer dividers.',
            'label' => 'Accessible `aria-label` assigned to the `role="log"` container.',
            'emptyTitle' => 'Fallback heading rendered inside `<vibe:empty>` when thread has no messages.',
            'emptyDescription' => 'Fallback helper copy rendered when thread has no messages.',
            'locale' => 'Explicit translation locale override (`\'en\' | \'id\' | null`).',
        ],
        'bubble_items' => [
            'id' => 'Optional DOM ID included inside `vibe:chat-retry` event payloads.',
            'position' => 'Logical sender side (`\'start\' | \'left\' | \'incoming\'` or `\'end\' | \'right\' | \'outgoing\'`).',
            'variant' => 'Surface style (`\'auto\'` resolves incoming to `secondary` and outgoing to `primary`, plus `default`, `soft`, `bordered`, `minimal`, `info`, `success`, `warning`, `destructive`).',
            'size' => 'Bubble spacing and typography scale (`\'sm\' | \'md\' | \'lg\'`).',
            'tail' => 'Applies directional crisp corner on the sender edge unless disabled (`:tail="false"`).',
            'grouped' => 'Collapses avatar & sender header for consecutive same-author bubbles while reserving avatar indent width.',
            'avatar' => 'Avatar URL string or config array (`src`, `name`, `initials`, `indicator`, `color`).',
            'avatarSize' => 'Avatar dimension (`\'xs\' | \'sm\' | \'md\'`).',
            'showAvatar' => 'Toggles avatar display and grouped indentation reservation.',
            'name' => 'Sender display name rendered above non-grouped bubbles.',
            'role' => 'Optional short role badge rendered beside sender name.',
            'time' => 'Formatted timestamp label rendered in header (or footer when `grouped`).',
            'edited' => 'Boolean or custom string displaying an `Edited` indicator beside status.',
            'status' => 'Delivery status indicator (`\'sending\' | \'sent\' | \'delivered\' | \'read\' | \'error\'`).',
            'reply' => 'Quoted reply array (`author`, `text`) rendered cleanly above bubble body.',
            'attachments' => 'List of attachment arrays (`name`, `type`/`mime`, `src`/`url`, `size`) rendered as uniform `size-16` tiles.',
            'lightbox' => 'Opens image attachment tiles in ImageLightbox on click when `true`.',
            'reactions' => 'Interactive reaction pills (`emoji`, `count`, `active`).',
            'maxWidth' => 'Tailwind max-width utility bounding bubble column growth.',
            'locale' => 'Override locale for status, edited, and ARIA labels.',
        ],
        'helper_items' => [
            'typing_position' => '(`typing`) Direction side (`\'start\' | \'end\'`).',
            'typing_variant' => '(`typing`) Surface variant (`\'secondary\' | \'primary\' | \'soft\' | \'bordered\'`).',
            'typing_avatar' => '(`typing`) Avatar image URL or config array.',
            'typing_name' => '(`typing`) Optional sender name label above dots.',
            'typing_label' => '(`typing`) Optional visible helper label and accessible status announcement.',
            'typing_tail' => '(`typing`) Directional corner tail visibility.',
            'date_label' => '(`date`) Centered pill text (or provide inside default slot).',
        ],
        'slots' => [
            'header' => '(`<vibe:chat>`) Sticky top bar rendered above the message log.',
            'composer' => '(`<vibe:chat>`) Bottom docked area ideal for `<vibe:textarea>` or `<vibe:textarea.prompt>`.',
            'footer' => '(`<vibe:chat>`) Subtle informational strip beneath composer.',
            'empty' => '(`<vibe:chat>`) Custom empty state replacing default `<vibe:empty>`.',
            'avatarSlot' => '(`<vibe:chat.bubble>`) Custom avatar markup replacing `<vibe:avatar>`.',
            'replySlot' => '(`<vibe:chat.bubble>`) Custom quoted reply markup inside the bubble.',
            'attachmentsSlot' => '(`<vibe:chat.bubble>`) Custom attachment strip markup inside the bubble.',
            'actions' => '(`<vibe:chat.bubble>`) Hover/focus-visible action toolbar placed beside the bubble.',
        ],
        'dom_events' => [
            'reaction' => 'Fired when clicking a reaction pill (`{ emoji, active, count }`).',
            'retry' => 'Fired when clicking Retry sending on an `error` status bubble (`{ id }`).',
            'copy' => 'Helper event emitted when calling `$vibeChat.copyMessage(text)` (`{ text }`).',
        ],
    ],
];
