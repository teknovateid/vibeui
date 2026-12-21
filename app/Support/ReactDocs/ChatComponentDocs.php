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
  <ChatBubble position="start" variant="auto">Auto Incoming (secondary)</ChatBubble>
  <ChatBubble position="end" variant="auto">Auto Outgoing (primary)</ChatBubble>
  <ChatBubble position="start" variant="default">Default</ChatBubble>
  <ChatBubble position="end" variant="primary">Primary</ChatBubble>
  <ChatBubble position="start" variant="secondary">Secondary</ChatBubble>
  <ChatBubble position="end" variant="soft">Soft</ChatBubble>
  <ChatBubble position="start" variant="bordered">Bordered</ChatBubble>
  <ChatBubble position="start" variant="minimal">Minimal</ChatBubble>
  <ChatBubble position="start" variant="info" showAvatar={false}>Info</ChatBubble>
  <ChatBubble position="start" variant="success" showAvatar={false}>Success</ChatBubble>
  <ChatBubble position="start" variant="warning" showAvatar={false}>Warning</ChatBubble>
  <ChatBubble position="start" variant="destructive" showAvatar={false}>Destructive</ChatBubble>
</Chat>
TSX,
                        ],
                        [
                            'titleKey' => 'components.chat.sections.variants.preview_sizes',
                            'center' => true,
                            'demo' => 'chat-sizes',
                            'code' => <<<'TSX'
<Chat surface>
  <ChatBubble position="start" size="sm">Small bubble</ChatBubble>
  <ChatBubble position="start" size="md">Medium bubble</ChatBubble>
  <ChatBubble position="end" size="lg" tail={false}>Large bubble without tail</ChatBubble>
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
                    'id' => 'replies',
                    'titleKey' => 'components.chat.sections.replies.title',
                    'descKey' => 'components.chat.sections.replies.desc',
                    'previewTitleKey' => 'components.chat.sections.replies.preview_title',
                    'center' => true,
                    'demo' => 'chat-replies',
                    'code' => <<<'TSX'
<Chat surface>
  <ChatBubble id="msg-1" position="start" name="Nina" time="10:02">Uploaded audit PDF.</ChatBubble>
  <ChatBubble
    position="end"
    replyStyle="inset"
    reply={{ id: 'msg-1', author: 'Nina', time: '10:02', text: 'Uploaded audit PDF.', attachment: 'ui-audit.pdf', image: '/thumb.jpg' }}
  >
    Click quote to jump & highlight!
  </ChatBubble>
  <ChatBubble position="start" replyStyle="above" reply={{ id: 'msg-1', author: 'Nina', text: 'Uploaded audit PDF.' }}>
    Floating quote above bubble
  </ChatBubble>
  <ChatBubble position="end" variant="soft" replyStyle="minimal" reply={{ id: 'msg-1', author: 'Nina', text: 'Uploaded audit PDF.' }}>
    Compact single-line quote
  </ChatBubble>
</Chat>
TSX,
                ],
                [
                    'id' => 'bubble-actions',
                    'titleKey' => 'components.chat.sections.bubble_actions.title',
                    'descKey' => 'components.chat.sections.bubble_actions.desc',
                    'previewTitleKey' => 'components.chat.sections.bubble_actions.preview_title',
                    'center' => true,
                    'demo' => 'chat-actions-buttons',
                    'code' => <<<'TSX'
<ChatBubble
  position="start"
  name="Vibe AI"
  copyable
  actionsLayout="below"
  buttonsPlacement="inside"
  buttons={[
    { label: 'Approve', action: 'approve', variant: 'primary', icon: 'check' },
    { label: 'Options', type: 'dropdown', items: [{ label: 'Dry Run', action: 'dry' }, { separator: true }, { label: 'Reject', action: 'reject', variant: 'destructive' }] },
    { type: 'pill', label: 'Details', action: 'details', variant: 'secondary' },
  ]}
  onAction={(action, payload) => console.log(action, payload)}
>
  Apply stock update now?
</ChatBubble>
TSX,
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
                [
                    'id' => 'composer-styles',
                    'titleKey' => 'components.chat.sections.composer_styles.title',
                    'descKey' => 'components.chat.sections.composer_styles.desc',
                    'previewTitleKey' => 'components.chat.sections.composer_styles.preview_title',
                    'center' => true,
                    'demo' => 'chat-composer-styles',
                    'code' => <<<'TSX'
<Chat surface fullHeight className="h-150">
  <ChatHeader variant="transparent">
    <span className="text-sm font-semibold">AI Workspace</span>
  </ChatHeader>

  <ChatContent>
    <ChatBubble position="start" variant="minimal">
      Modular Header, Content & Footer surfaces (`transparent`, `floating`, `glass`, `muted`).
    </ChatBubble>
  </ChatContent>

  <ChatFooter variant="transparent">
    <TextareaPrompt variant="transparent" />
    <span className="text-[11px] text-muted-foreground">Shift+Enter for new line</span>
  </ChatFooter>
</Chat>
TSX,
                ],
                [
                    'id' => 'fullheight-assistant',
                    'titleKey' => 'components.chat.sections.fullheight.title',
                    'descKey' => 'components.chat.sections.fullheight.desc',
                    'previewTitleKey' => 'components.chat.sections.fullheight.preview_title',
                    'center' => true,
                    'demo' => 'chat-fullheight-assistant',
                    'code' => <<<'TSX'
const catalogItems: TextareaPromptMentionItem[] = [
  {
    id: 'matcha',
    label: 'Matcha Latte',
    subtitle: 'Beverage',
    category: 'Menu',
    trigger: '@',
    // avatar: 'https://example.com/matcha.jpg', // optional thumbnail
    children: [
      { id: 'matcha-oat', label: 'Matcha Latte — Oat Milk', subtitle: 'Rp 36.000' },
      { id: 'matcha-almond', label: 'Matcha Latte — Almond Milk', subtitle: 'Rp 38.000' },
    ],
  },
  { id: 'croissant', label: 'Butter Croissant', subtitle: 'Bakery', category: 'Menu', trigger: '@' },
  { id: 'cmd-stock', label: 'stock-report', subtitle: 'Check low stock', category: 'Command', trigger: '/' },
  { id: 'tag-seasonal', label: 'menu-musiman', subtitle: 'Seasonal menu items', category: 'Tag', trigger: '#' },
];

<div className="h-160">
  <Chat
    surface
    fullHeight
    autoScroll
    composer={
      <TextareaPrompt
        loadingMode="spinner"
        mentionTriggers={['@', '/', '#']}
        mentions={catalogItems}
        suggestions={['Cek stok hari ini', 'Ringkas penjualan']}
      />
    }
  >
    <ChatBubble
      rich
      copyable
      actionsLayout="below"
      buttonsPlacement="inside"
      buttons={[
        { label: 'Setujui & Tambah', action: 'approve-order', variant: 'primary', icon: 'check' },
        { label: 'Ubah Varian', type: 'dropdown', items: [{ label: 'Oat Milk', action: 'set-variant' }] },
      ]}
      extras={<ProductCard />}
      footer={<span>Tool: catalog_lookup</span>}
    >
      {'Rekomendasi **Matcha Latte**:\n- Gunakan susu oat'}
    </ChatBubble>
  </Chat>
</div>
TSX,
                ],
                [
                    'id' => 'confirm',
                    'titleKey' => 'components.chat.sections.confirm.title',
                    'descKey' => 'components.chat.sections.confirm.desc',
                    'center' => true,
                    'previews' => [
                        [
                            'titleKey' => 'components.chat.sections.confirm.preview_title',
                            'center' => true,
                            'demo' => 'chat-confirm',
                            'code' => <<<'TSX'
import { Chat, ChatContent, ChatFooter, ChatConfirm, TextareaPrompt } from 'vibeui';

export function AgentApprovalThread() {
  return (
    <Chat surface fullHeight autoScroll className="h-160">
      <ChatContent>
        <ChatConfirm
          id="call_discount_01"
          type="action"
          risk="warning"
          tool="mcp.pos.apply_discount"
          title="Apply 25% discount to #INV-2041"
          params={{ invoice_id: 'INV-2041', discount_percent: 25 }}
          editableParams
          allowSessionRemember
          blocking
          onDecision={async (detail) => {
            await fetch('/api/ai/approvals', { method: 'POST', body: JSON.stringify(detail) });
          }}
        />
        <ChatConfirm
          id="q_milk_radio"
          type="question"
          title="Pilih jenis susu"
          optionsLayout="list"
          allowOther
          options={[
            { value: 'oat', label: 'Oat Milk', badge: '+Rp 6.000' },
            { value: 'fresh', label: 'Fresh Milk' },
          ]}
        />
        <ChatConfirm
          id="q_toppings_checkbox"
          type="question"
          title="Pilih topping tambahan"
          multiple
          optionsLayout="list"
          options={[
            { value: 'espresso', label: 'Extra Shot', badge: '+Rp 8.000' },
            { value: 'cheese_foam', label: 'Cheese Foam', badge: '+Rp 7.000' },
          ]}
        />
      </ChatContent>
      <ChatFooter>
        <TextareaPrompt name="prompt" />
      </ChatFooter>
    </Chat>
  );
}
TSX,
                        ],
                    ],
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
                        ['fullHeight', 'boolean', 'false', 'components.chat.propGroups.chat.items.fullHeight'],
                        ['variant', 'ChatBubbleVariant', '—', 'components.chat.propGroups.chat.items.variant'],
                        ['size', "'sm' | 'md' | 'lg'", '—', 'components.chat.propGroups.chat.items.size'],
                        ['tail', 'boolean', '—', 'components.chat.propGroups.chat.items.tail'],
                        ['surface', 'boolean | null', 'auto', 'components.chat.propGroups.chat.items.surface'],
                        ['headerVariant', "'default' | 'transparent' | 'glass' | 'muted'", "'default'", 'components.chat.propGroups.chat.items.headerVariant'],
                        ['composerVariant', "'default' | 'transparent' | 'floating' | 'glass' | 'muted'", "'default'", 'components.chat.propGroups.chat.items.composerVariant'],
                        ['footerVariant', "'default' | 'transparent' | 'glass' | 'muted'", "'default'", 'components.chat.propGroups.chat.items.footerVariant'],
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
                        ['errorMessage', 'string', '—', 'components.chat.propGroups.bubble.items.errorMessage'],
                        ['showStatusLabel', 'boolean', 'true', 'components.chat.propGroups.bubble.items.showStatusLabel'],
                        ['rich', 'boolean', 'false', 'components.chat.propGroups.bubble.items.rich'],
                        ['preserveWhitespace', 'boolean', 'false', 'components.chat.propGroups.bubble.items.preserveWhitespace'],
                        ['reply', 'ChatReply | null', 'null', 'components.chat.propGroups.bubble.items.reply'],
                        ['replyStyle', "'inset' | 'above' | 'minimal'", "'inset'", 'components.chat.propGroups.bubble.items.replyStyle'],
                        ['replySlot', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.replySlot'],
                        ['onReplyClick', '(targetId: string, reply: ChatReply) => void', '—', 'components.chat.propGroups.bubble.items.onReplyClick'],
                        ['attachments', 'ChatAttachment[]', '[]', 'components.chat.propGroups.bubble.items.attachments'],
                        ['lightbox', 'boolean', 'true', 'components.chat.propGroups.bubble.items.lightbox'],
                        ['attachmentsSlot', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.attachmentsSlot'],
                        ['extras', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.extras'],
                        ['reactions', 'ChatReaction[]', '[]', 'components.chat.propGroups.bubble.items.reactions'],
                        ['copyable', 'boolean', 'false', 'components.chat.propGroups.bubble.items.copyable'],
                        ['editable', 'boolean', 'false', 'components.chat.propGroups.bubble.items.editable'],
                        ['deletable', 'boolean', 'false', 'components.chat.propGroups.bubble.items.deletable'],
                        ['actionButtons', 'ChatActionItem[]', '[]', 'components.chat.propGroups.bubble.items.actionButtons'],
                        ['actionsLayout', "'toolbar' | 'dropdown' | 'split' | 'below'", "'toolbar'", 'components.chat.propGroups.bubble.items.actionsLayout'],
                        ['actionsVisibility', "'hover' | 'always'", "'hover'", 'components.chat.propGroups.bubble.items.actionsVisibility'],
                        ['buttons', 'ChatActionItem[]', '[]', 'components.chat.propGroups.bubble.items.buttons'],
                        ['buttonsSlot', 'ReactNode', '—', 'components.chat.propGroups.bubble.items.buttonsSlot'],
                        ['buttonsPlacement', "'below' | 'inside'", "'below'", 'components.chat.propGroups.bubble.items.buttonsPlacement'],
                        ['onAction', '(action: string, payload: unknown, item: ChatActionItem) => void', '—', 'components.chat.propGroups.bubble.items.onAction'],
                        ['onEdit', '(id: string | undefined, text: string) => void', '—', 'components.chat.propGroups.bubble.items.onEdit'],
                        ['onDelete', '(id: string | undefined, text: string) => void', '—', 'components.chat.propGroups.bubble.items.onDelete'],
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
                [
                    'id' => 'part-props',
                    'titleKey' => 'components.chat.propGroups.parts.title',
                    'descKey' => 'components.chat.propGroups.parts.desc',
                    'items' => [
                        ['variant (ChatHeader)', "'default' | 'transparent' | 'glass' | 'muted'", "'default'", 'components.chat.propGroups.parts.items.headerVariant'],
                        ['padding (ChatContent)', "'none' | 'sm' | 'md' | 'lg'", 'auto', 'components.chat.propGroups.parts.items.contentPadding'],
                        ['align / gap (ChatContent)', "'split'|'left'|'right' / 'sm'|'md'|'lg'", 'inherit', 'components.chat.propGroups.parts.items.contentAlign'],
                        ['emptyState / emptyTitle (ChatContent)', 'ReactNode / string', 'inherit', 'components.chat.propGroups.parts.items.contentEmpty'],
                        ['variant (ChatFooter)', "'default' | 'transparent' | 'floating' | 'glass' | 'muted'", "'default'", 'components.chat.propGroups.parts.items.footerVariant'],
                    ],
                ],
                [
                    'id' => 'confirm-props',
                    'titleKey' => 'components.chat.propGroups.confirm.title',
                    'descKey' => 'components.chat.propGroups.confirm.desc',
                    'items' => [
                        ['type', "'action' | 'code' | 'question' | 'summary'", "'action'", 'components.chat.propGroups.confirm.items.type'],
                        ['status', "'pending' | 'submitting' | 'approved' | 'answered' | 'rejected' | 'skipped' | 'expired' | 'error'", "'pending'", 'components.chat.propGroups.confirm.items.status'],
                        ['risk', "'info' | 'warning' | 'destructive'", "'info'", 'components.chat.propGroups.confirm.items.risk'],
                        ['tool', 'string | null', 'null', 'components.chat.propGroups.confirm.items.tool'],
                        ['params', 'Record<string, unknown> | string | null', 'null', 'components.chat.propGroups.confirm.items.params'],
                        ['editableParams', 'boolean', 'false', 'components.chat.propGroups.confirm.items.editableParams'],
                        ['allowSessionRemember', 'boolean', 'false', 'components.chat.propGroups.confirm.items.allowSessionRemember'],
                        ['code', 'string | null', 'null', 'components.chat.propGroups.confirm.items.code'],
                        ['options', 'Array<string | ChatConfirmOption>', '[]', 'components.chat.propGroups.confirm.items.options'],
                        ['multiple', 'boolean', 'false', 'components.chat.propGroups.confirm.items.multiple'],
                        ['optionsLayout', "'list' | 'chips'", "'list'", 'components.chat.propGroups.confirm.items.optionsLayout'],
                        ['allowOther', 'boolean', 'false', 'components.chat.propGroups.confirm.items.allowOther'],
                        ['summary', 'ChatConfirmSummaryItem[]', '[]', 'components.chat.propGroups.confirm.items.summary'],
                        ['total', '{ label?: string; value: string } | string | null', 'null', 'components.chat.propGroups.confirm.items.total'],
                        ['expiresAt / ttl', 'string | number | null', 'null', 'components.chat.propGroups.confirm.items.expiresAt'],
                        ['blocking', 'boolean', 'false', 'components.chat.propGroups.confirm.items.blocking'],
                        ['autoResolve', 'boolean', 'false', 'components.chat.propGroups.confirm.items.autoResolve'],
                        ['onDecision', '(detail: ChatConfirmEventDetail) => void | Promise<void>', '—', 'components.chat.propGroups.confirm.items.onDecision'],
                    ],
                ],
            ],
        ];
    }
}
