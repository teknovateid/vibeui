<?php

namespace App\Support\ReactDocs;

final class ChatComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.chat.index',
            'groupKey' => 'data_nav',
            'secondaryBadge' => '<Chat>',
            'installSlug' => 'chat',
            'heroPreview' => [
                'titleKey' => 'components.chat.hero_preview_title',
                'center' => true,
                'demo' => 'chat-overview',
                'code' => <<<'TSX'
import { Chat, ChatBubble, ChatDate, ChatTyping } from 'vibeui';

export function ThreadOverview() {
  return (
    <Chat surface autoScroll>
      <ChatDate label="Today" />
      <ChatBubble
        position="start"
        name="Sarah"
        role="Design"
        time="09:40"
        attachments={[
          { name: 'header-tokens-preview.jpg', type: 'image/jpeg', src: '/preview.jpg', size: '420 KB' },
          { name: 'vibe-tokens-v4.pdf', type: 'application/pdf', size: '1.4 MB' },
        ]}
        reactions={[{ emoji: '🔥', count: 3, active: true }]}
      >
        Uploaded the revised header tokens and spec PDF — click the thumbnail to zoom.
      </ChatBubble>
      <ChatBubble
        position="end"
        name="You"
        time="09:42"
        status="read"
        reply={{ author: 'Sarah', text: 'Uploaded the revised header tokens and spec PDF...' }}
      >
        Mobile spacing looks razor-sharp!
      </ChatBubble>
      <ChatTyping position="start" name="Alex" />
    </Chat>
  );
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.chat.usage.desc',
                'code' => <<<'TSX'
import { Chat, ChatBubble } from 'vibeui';

export function BasicChat() {
  return (
    <Chat surface align="split">
      <ChatBubble position="start" name="Sarah" time="09:40">
        Hey! Ready for the v1.9 launch review?
      </ChatBubble>
      <ChatBubble position="end" name="You" time="09:41" status="read">
        Yes, all documentation checks are green.
      </ChatBubble>
    </Chat>
  );
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'alignments',
                    'titleKey' => 'components.chat.sections.alignments.title',
                    'descKey' => 'components.chat.sections.alignments.desc',
                    'center' => true,
                    'previews' => [
                        [
                            'titleKey' => 'components.chat.sections.alignments.preview_interactive',
                            'center' => true,
                            'demo' => 'chat-alignment-interactive',
                            'code' => <<<'TSX'
const [align, setAlign] = useState<'split' | 'left' | 'right'>('split');

<Chat surface align={align}>
  <ChatBubble position="start" name="Sarah" time="09:40">Incoming bubble</ChatBubble>
  <ChatBubble position="end" name="You" time="09:41" status="read">Outgoing bubble</ChatBubble>
</Chat>
TSX,
                        ],
                        [
                            'titleKey' => 'components.chat.sections.alignments.preview_split',
                            'center' => true,
                            'demo' => 'chat-alignment-split',
                            'code' => <<<'TSX'
<Chat surface align="split">
  <ChatBubble position="start" name="Sarah" time="09:40">Left side</ChatBubble>
  <ChatBubble position="end" name="You" time="09:41">Right side</ChatBubble>
</Chat>
TSX,
                        ],
                        [
                            'titleKey' => 'components.chat.sections.alignments.preview_left',
                            'center' => true,
                            'demo' => 'chat-alignment-left',
                            'code' => <<<'TSX'
<Chat surface align="left">
  <ChatBubble position="start" name="Sarah" time="09:40">Aligned left</ChatBubble>
  <ChatBubble position="end" name="You" time="09:41">Also aligned left</ChatBubble>
</Chat>
TSX,
                        ],
                        [
                            'titleKey' => 'components.chat.sections.alignments.preview_right',
                            'center' => true,
                            'demo' => 'chat-alignment-right',
                            'code' => <<<'TSX'
<Chat surface align="right">
  <ChatBubble position="start" name="Sarah" time="09:40">Aligned right</ChatBubble>
  <ChatBubble position="end" name="You" time="09:41">Also aligned right</ChatBubble>
</Chat>
TSX,
                        ],
                    ],
                ],
                [
                    'id' => 'variants',
                    'titleKey' => 'components.chat.sections.variants.title',
                    'descKey' => 'components.chat.sections.variants.desc',
                    'center' => true,
                    'previews' => [
                        [
                            'titleKey' => 'components.chat.sections.variants.preview_variants',
                            'center' => true,
                            'demo' => 'chat-variants',
                            'code' => <<<'TSX'
<Chat surface tail={true} size="md">
  <ChatBubble position="start" variant="default">Default</ChatBubble>
  <ChatBubble position="end" variant="primary">Primary</ChatBubble>
  <ChatBubble position="end" variant="soft">Soft</ChatBubble>
  <ChatBubble position="start" variant="minimal">Minimal</ChatBubble>
  <ChatBubble position="start" variant="success" showAvatar={false}>Success</ChatBubble>
</Chat>
TSX,
                        ],
                        [
                            'titleKey' => 'components.chat.sections.variants.preview_grouping',
                            'center' => true,
                            'demo' => 'chat-grouping',
                            'code' => <<<'TSX'
<Chat surface>
  <ChatBubble position="start" name="Alex" time="10:12">First message</ChatBubble>
  <ChatBubble position="start" grouped time="10:12">Grouped follow-up</ChatBubble>
  <ChatBubble position="end" name="You" status="read" edited>Updated tag</ChatBubble>
  <ChatBubble position="end" grouped status="error" onRetry={retrySend}>Failed item</ChatBubble>
</Chat>
TSX,
                        ],
                    ],
                ],
                [
                    'id' => 'rich',
                    'titleKey' => 'components.chat.sections.rich.title',
                    'descKey' => 'components.chat.sections.rich.desc',
                    'previewTitleKey' => 'components.chat.sections.rich.preview_title',
                    'center' => true,
                    'demo' => 'chat-rich',
                    'code' => <<<'TSX'
<Chat surface>
  <ChatDate label="Today" />
  <ChatBubble
    position="end"
    name="You"
    status="read"
    reply={{ author: 'Nina', text: 'Can you share the screenshot and PDF?' }}
    attachments={[
      { name: 'dashboard-capture.jpg', type: 'image/jpeg', src: '/shot.jpg', size: '384 KB' },
      { name: 'ui-audit-summary.pdf', type: 'application/pdf', size: '2.1 MB' },
    ]}
    reactions={[{ emoji: '👍', count: 4, active: true }]}
  >
    Attached both below — click the thumbnail to open ImageLightbox.
  </ChatBubble>
  <ChatTyping position="start" name="Nina" label="reviewing attachments" />
</Chat>
TSX,
                ],
                [
                    'id' => 'composer-textarea',
                    'titleKey' => 'components.chat.sections.composer_textarea.title',
                    'descKey' => 'components.chat.sections.composer_textarea.desc',
                    'previewTitleKey' => 'components.chat.sections.composer_textarea.preview_title',
                    'center' => true,
                    'demo' => 'chat-composer-textarea',
                    'code' => <<<'TSX'
import { Button, Chat, ChatBubble, ChatTyping, Textarea } from 'vibeui';

export function SupportThread() {
  const [draft, setDraft] = useState('');
  const [messages, setMessages] = useState(initialMessages);

  return (
    <Chat
      surface
      autoScroll
      composer={
        <div className="space-y-2">
          <Textarea
            rows={2}
            autoResize
            value={draft}
            onChange={(e) => setDraft(e.currentTarget.value)}
            onKeyDown={(e) => {
              if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
              }
            }}
          />
          <Button size="sm" variant="primary" onClick={sendMessage}>Send</Button>
        </div>
      }
    >
      {messages.map((m) => <ChatBubble key={m.id} {...m}>{m.text}</ChatBubble>)}
    </Chat>
  );
}
TSX,
                ],
                [
                    'id' => 'composer-prompt',
                    'titleKey' => 'components.chat.sections.composer_prompt.title',
                    'descKey' => 'components.chat.sections.composer_prompt.desc',
                    'previewTitleKey' => 'components.chat.sections.composer_prompt.preview_title',
                    'center' => true,
                    'demo' => 'chat-composer-prompt',
                    'code' => <<<'TSX'
import { Chat, ChatBubble, ChatTyping, TextareaPrompt } from 'vibeui';

export function AiCopilotThread() {
  const [prompt, setPrompt] = useState('');
  const [files, setFiles] = useState<File[]>([]);
  const [streaming, setStreaming] = useState(false);

  return (
    <Chat
      surface
      autoScroll
      composer={
        <TextareaPrompt
          accept="image/*,.pdf,.md,.txt"
          clearOnSubmit
          lightbox
          loading={streaming}
          value={prompt}
          onValueChange={setPrompt}
          files={files}
          onFilesChange={setFiles}
          onSubmitPrompt={({ value, files }) => sendPrompt(value, files)}
          onStop={() => stopGeneration()}
        />
      }
    >
      {messages.map((m) => <ChatBubble key={m.id} {...m}>{m.text}</ChatBubble>)}
      {streaming && <ChatTyping name="Vibe AI" variant="soft" label="thinking..." />}
    </Chat>
  );
}
TSX,
                ],
            ],
            'propGroups' => [
                [
                    'id' => 'chat-props',
                    'titleKey' => 'components.chat.propGroups.chat.title',
                    'descKey' => 'components.chat.propGroups.chat.desc',
                    'items' => [
                        ['align', "'split' | 'left' | 'right'", "'split'", 'components.chat.propGroups.chat.items.align'],
                        ['gap', "'sm' | 'md' | 'lg'", "'md'", 'components.chat.propGroups.chat.items.gap'],
                        ['autoScroll', 'boolean', 'false', 'components.chat.propGroups.chat.items.autoScroll'],
                        ['variant', 'ChatBubbleVariant', '—', 'components.chat.propGroups.chat.items.variant'],
                        ['size', "'sm' | 'md' | 'lg'", '—', 'components.chat.propGroups.chat.items.size'],
                        ['tail', 'boolean', '—', 'components.chat.propGroups.chat.items.tail'],
                        ['surface', 'boolean', 'false', 'components.chat.propGroups.chat.items.surface'],
                        ['locale', "'en' | 'id'", 'auto', 'components.chat.propGroups.chat.items.locale'],
                        ['label', 'string', "'Conversation messages'", 'components.chat.propGroups.chat.items.label'],
                        ['emptyTitle', 'string', '—', 'components.chat.propGroups.chat.items.emptyTitle'],
                        ['emptyDescription', 'string', '—', 'components.chat.propGroups.chat.items.emptyDescription'],
                        ['emptyState', 'ReactNode', '—', 'components.chat.propGroups.chat.items.emptyState'],
                        ['header', 'ReactNode', '—', 'components.chat.propGroups.chat.items.header'],
                        ['composer', 'ReactNode', '—', 'components.chat.propGroups.chat.items.composer'],
                        ['footer', 'ReactNode', '—', 'components.chat.propGroups.chat.items.footer'],
                        ['logClassName', 'string', '—', 'components.chat.propGroups.chat.items.logClassName'],
                    ],
                ],
                [
                    'id' => 'bubble-props',
                    'titleKey' => 'components.chat.propGroups.bubble.title',
                    'descKey' => 'components.chat.propGroups.bubble.desc',
                    'items' => [
                        ['position', "'start' | 'end' | 'left' | 'right' | 'incoming' | 'outgoing'", "'start'", 'components.chat.propGroups.bubble.items.position'],
                        ['variant', "'auto' | 'default' | 'primary' | 'secondary' | 'soft' | 'bordered' | 'minimal' | 'info' | 'success' | 'warning' | 'destructive'", "'auto'", 'components.chat.propGroups.bubble.items.variant'],
                        ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.chat.propGroups.bubble.items.size'],
                        ['tail', 'boolean', 'true', 'components.chat.propGroups.bubble.items.tail'],
                        ['grouped', 'boolean', 'false', 'components.chat.propGroups.bubble.items.grouped'],
                        ['avatar', 'string | ChatAvatarConfig | null', '—', 'components.chat.propGroups.bubble.items.avatar'],
                        ['avatarSize', "'xs' | 'sm' | 'md'", "'sm'", 'components.chat.propGroups.bubble.items.avatarSize'],
                        ['showAvatar', 'boolean', 'true', 'components.chat.propGroups.bubble.items.showAvatar'],
                        ['avatarSlot', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.avatarSlot'],
                        ['name', 'string', '—', 'components.chat.propGroups.bubble.items.name'],
                        ['role', 'string', '—', 'components.chat.propGroups.bubble.items.role'],
                        ['time', 'string', '—', 'components.chat.propGroups.bubble.items.time'],
                        ['edited', 'boolean | string', 'false', 'components.chat.propGroups.bubble.items.edited'],
                        ['status', "'sending' | 'sent' | 'delivered' | 'read' | 'error' | null", 'null', 'components.chat.propGroups.bubble.items.status'],
                        ['reply', 'ChatReply | null', 'null', 'components.chat.propGroups.bubble.items.reply'],
                        ['replySlot', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.replySlot'],
                        ['attachments', 'ChatAttachment[]', '[]', 'components.chat.propGroups.bubble.items.attachments'],
                        ['lightbox', 'boolean', 'true', 'components.chat.propGroups.bubble.items.lightbox'],
                        ['attachmentsSlot', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.attachmentsSlot'],
                        ['reactions', 'ChatReaction[]', '[]', 'components.chat.propGroups.bubble.items.reactions'],
                        ['onReactionClick', '(emoji: string, nextActive: boolean, nextCount: number) => void', '—', 'components.chat.propGroups.bubble.items.onReactionClick'],
                        ['onRetry', '() => void', '—', 'components.chat.propGroups.bubble.items.onRetry'],
                        ['header', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.header'],
                        ['footer', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.footer'],
                        ['actions', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.actions'],
                        ['maxWidth', 'string', "'max-w-[85%] sm:max-w-[75%]'", 'components.chat.propGroups.bubble.items.maxWidth'],
                        ['locale', "'en' | 'id'", 'auto', 'components.chat.propGroups.bubble.items.locale'],
                        ['bubbleClassName', 'string', '—', 'components.chat.propGroups.bubble.items.bubbleClassName'],
                    ],
                ],
                [
                    'id' => 'helper-props',
                    'titleKey' => 'components.chat.propGroups.helpers.title',
                    'descKey' => 'components.chat.propGroups.helpers.desc',
                    'items' => [
                        ['position', "'start' | 'end' | 'left' | 'right'", "'start'", 'components.chat.propGroups.helpers.items.position'],
                        ['variant', "'secondary' | 'primary' | 'soft' | 'bordered'", "'secondary'", 'components.chat.propGroups.helpers.items.variant'],
                        ['avatar', 'string | ChatAvatarConfig | null', '—', 'components.chat.propGroups.helpers.items.avatar'],
                        ['avatarSize', "'xs' | 'sm' | 'md'", "'sm'", 'components.chat.propGroups.helpers.items.avatarSize'],
                        ['showAvatar', 'boolean', 'true', 'components.chat.propGroups.helpers.items.showAvatar'],
                        ['name', 'string', '—', 'components.chat.propGroups.helpers.items.name'],
                        ['label', 'string', '—', 'components.chat.propGroups.helpers.items.label'],
                        ['tail', 'boolean', 'true', 'components.chat.propGroups.helpers.items.tail'],
                        ['label (ChatDate)', 'ReactNode', '—', 'components.chat.propGroups.helpers.items.dateLabel'],
                    ],
                ],
            ],
        ];
    }
}
