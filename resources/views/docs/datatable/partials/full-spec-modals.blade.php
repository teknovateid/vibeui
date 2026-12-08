<div
    wire:ignore
    x-data="{
        detail: null,
        edit: { id: null, name: '', email: '', role: 'viewer', is_active: true },
        errors: {},
        saving: false,

        resolveRecord(payload) {
            if (!payload) return null;
            const rowEl = payload.id
                ? document.querySelector(`#full_spec_table-row-${payload.id} [data-row-record]`)
                : null;
            if (rowEl?.dataset?.rowRecord) {
                try {
                    return JSON.parse(rowEl.dataset.rowRecord);
                } catch {}
            }
            return { ...payload };
        },

        openDetail(payload) {
            const record = this.resolveRecord(payload);
            if (!record) return;
            this.detail = record;
            this.$dispatch('open-modal', 'full-spec-detail-modal');
        },

        openEdit(payload) {
            const record = this.resolveRecord(payload);
            if (!record) return;
            this.errors = {};
            this.saving = false;
            this.edit = {
                id: record.id ?? null,
                name: record.name ?? '',
                email: record.email ?? '',
                role: record.role ?? 'viewer',
                is_active: Boolean(record.is_active),
            };
            this.$dispatch('close-modal', 'full-spec-detail-modal');
            this.$dispatch('open-modal', 'full-spec-edit-modal');
        },

        focusFirstInvalid() {
            const order = [
                ['name', 'full-spec-edit-name'],
                ['email', 'full-spec-edit-email'],
                ['role', 'full-spec-edit-role-admin'],
            ];
            for (const [key, id] of order) {
                if (this.errors[key]) {
                    this.$nextTick(() => document.getElementById(id)?.focus());
                    return;
                }
            }
        },

        async submitEdit() {
            if (this.saving || !this.edit.id) return;

            this.errors = {};
            this.saving = true;

            try {
                const wire = this.$wire || window.Livewire?.find(this.$el.closest('[wire\\:id]')?.getAttribute('wire:id'));
                if (!wire) return;

                const result = await wire.saveEditPayload({
                    id: this.edit.id,
                    name: this.edit.name,
                    email: this.edit.email,
                    role: this.edit.role,
                    is_active: Boolean(this.edit.is_active),
                });

                if (!result?.ok) {
                    this.errors = result?.errors || { name: 'Gagal menyimpan perubahan.' };
                    this.focusFirstInvalid();
                    return;
                }

                if (result.record) {
                    this.detail = result.record;
                }
                this.$dispatch('close-modal', 'full-spec-edit-modal');
            } catch (err) {
                this.errors = { name: err?.message || 'Terjadi kesalahan saat menyimpan data.' };
                this.focusFirstInvalid();
            } finally {
                this.saving = false;
            }
        }
    }"
    @full-spec-detail.window="openDetail($event.detail)"
    @full-spec-edit.window="openEdit($event.detail)"
>
    {{-- Detail Modal (0ms client-side open) --}}
    <vibe:modal id="full-spec-detail-modal" maxWidth="lg" :teleport="false">
        <vibe:modal.header>
            <h1
                id="full-spec-detail-modal-title"
                class="text-base font-semibold text-foreground pr-8"
                x-text="detail ? ('Detail Pengguna #' + detail.id) : 'Detail Pengguna'"
            ></h1>
            <p class="text-xs font-normal text-muted-foreground">
                Informasi lengkap pengguna yang diambil langsung dari baris tabel.
            </p>
        </vibe:modal.header>

        <vibe:modal.content>
            <div x-show="detail" x-cloak class="rounded-xl border border-border/80 bg-muted/20 p-4 space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-border/70">
                    <div class="min-w-0">
                        <div class="text-base font-semibold text-foreground truncate" x-text="detail?.name || ''"></div>
                        <div class="text-xs text-muted-foreground break-all" x-text="detail?.email || ''"></div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <vibe:badge variant="outline" size="sm" class="rounded-full">
                            <span x-text="detail?.role_label || ''"></span>
                        </vibe:badge>
                        <span x-show="detail?.is_active">
                            <vibe:badge variant="success" size="sm" dot class="rounded-full">Aktif</vibe:badge>
                        </span>
                        <span x-show="detail && !detail.is_active">
                            <vibe:badge variant="secondary" size="sm" dot class="rounded-full">Pending</vibe:badge>
                        </span>
                    </div>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-xs">
                    <div>
                        <dt class="text-muted-foreground">ID Pengguna</dt>
                        <dd class="mt-0.5 font-mono font-semibold text-foreground" x-text="detail ? ('#' + detail.id) : '-'"></dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Peran (Role)</dt>
                        <dd class="mt-0.5 font-medium text-foreground" x-text="detail?.role_label || '-'"></dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Verifikasi Email</dt>
                        <dd class="mt-0.5 font-medium text-foreground" x-text="detail?.verified_at || '-'"></dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Dibuat Pada</dt>
                        <dd class="mt-0.5 font-medium text-foreground" x-text="detail?.created_at || '-'"></dd>
                    </div>
                </dl>
            </div>

            <p x-show="!detail" class="text-xs text-muted-foreground">
                Pilih salah satu baris di tabel untuk melihat detail pengguna.
            </p>
        </vibe:modal.content>

        <vibe:modal.footer class="justify-between">
            <div>
                <vibe:button
                    x-show="detail"
                    x-cloak
                    type="button"
                    variant="secondary"
                    size="sm"
                    @click="$vibe.copy?.(detail?.email, { toast: true })"
                >
                    Salin Email
                </vibe:button>
            </div>
            <div class="flex items-center gap-2">
                <vibe:button
                    x-show="detail"
                    x-cloak
                    type="button"
                    variant="primary"
                    size="sm"
                    @click="openEdit(detail)"
                >
                    Edit Data
                </vibe:button>
                <vibe:button
                    type="button"
                    variant="ghost"
                    size="sm"
                    @click="$vibe.modal('full-spec-detail-modal').close()"
                >
                    Tutup
                </vibe:button>
            </div>
        </vibe:modal.footer>
    </vibe:modal>

    {{-- Edit Modal (0ms client-side open, Livewire DB persistence on Save) --}}
    <vibe:modal id="full-spec-edit-modal" maxWidth="lg" :teleport="false">
        <form @submit.prevent="submitEdit()">
            <vibe:modal.header>
                <h1
                    id="full-spec-edit-modal-title"
                    class="text-base font-semibold text-foreground pr-8"
                    x-text="edit.id ? ('Edit Pengguna #' + edit.id) : 'Edit Pengguna'"
                ></h1>
                <p class="text-xs font-normal text-muted-foreground">
                    Perubahan nama, email, peran, dan status verifikasi disimpan langsung ke database.
                </p>
            </vibe:modal.header>

            <vibe:modal.content>
                <div class="space-y-4">
                    <div :class="errors.name ? '[&_.vibe-input-control]:border-destructive! [&_.vibe-input-control]:ring-destructive/20!' : ''">
                        <vibe:input
                            id="full-spec-edit-name"
                            x-model="edit.name"
                            x-bind:aria-invalid="errors.name ? 'true' : 'false'"
                            x-bind:aria-describedby="errors.name ? 'full-spec-edit-name-error' : null"
                            @input="delete errors.name"
                            label="Nama Lengkap"
                            placeholder="Masukkan nama pengguna"
                            autocomplete="name"
                            required
                            autofocus
                        />
                        <p
                            id="full-spec-edit-name-error"
                            x-show="Boolean(errors.name)"
                            x-cloak
                            role="alert"
                            class="mt-1.5 text-xs text-destructive"
                            x-text="errors.name"
                        ></p>
                    </div>

                    <div :class="errors.email ? '[&_.vibe-input-control]:border-destructive! [&_.vibe-input-control]:ring-destructive/20!' : ''">
                        <vibe:input
                            id="full-spec-edit-email"
                            type="email"
                            x-model="edit.email"
                            x-bind:aria-invalid="errors.email ? 'true' : 'false'"
                            x-bind:aria-describedby="errors.email ? 'full-spec-edit-email-error' : null"
                            @input="delete errors.email"
                            label="Alamat Email"
                            placeholder="nama@contoh.com"
                            autocomplete="email"
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                        />
                        <p
                            id="full-spec-edit-email-error"
                            x-show="Boolean(errors.email)"
                            x-cloak
                            role="alert"
                            class="mt-1.5 text-xs text-destructive"
                            x-text="errors.email"
                        ></p>
                    </div>

                    <div>
                        <vibe:radio.group label="Peran (Role)" orientation="grid" columns="3">
                            <vibe:radio
                                card
                                size="sm"
                                id="full-spec-edit-role-admin"
                                x-model="edit.role"
                                @change="delete errors.role"
                                name="full_spec_edit_role"
                                value="admin"
                                label="Admin"
                            />
                            <vibe:radio
                                card
                                size="sm"
                                id="full-spec-edit-role-editor"
                                x-model="edit.role"
                                @change="delete errors.role"
                                name="full_spec_edit_role"
                                value="editor"
                                label="Editor"
                            />
                            <vibe:radio
                                card
                                size="sm"
                                id="full-spec-edit-role-viewer"
                                x-model="edit.role"
                                @change="delete errors.role"
                                name="full_spec_edit_role"
                                value="viewer"
                                label="Viewer"
                            />
                        </vibe:radio.group>
                        <p
                            id="full-spec-edit-role-error"
                            x-show="Boolean(errors.role)"
                            x-cloak
                            role="alert"
                            class="mt-1.5 text-xs text-destructive"
                            x-text="errors.role"
                        ></p>
                    </div>

                    <div class="rounded-xl border border-border/80 bg-muted/20 px-4 py-3">
                        <vibe:switch
                            id="full-spec-edit-active"
                            x-model="edit.is_active"
                            variant="success"
                            label="Status Pengguna Aktif"
                            description="Mengatur kolom email_verified_at untuk menentukan status Aktif / Pending."
                        />
                    </div>
                </div>
            </vibe:modal.content>

            <vibe:modal.footer>
                <vibe:button
                    type="button"
                    variant="secondary"
                    size="sm"
                    @click="$vibe.modal('full-spec-edit-modal').close()"
                >
                    Batal
                </vibe:button>
                <vibe:button
                    type="submit"
                    variant="primary"
                    size="sm"
                    x-bind:disabled="saving"
                >
                    <span x-show="!saving">Simpan Perubahan</span>
                    <span x-show="saving" x-cloak>Menyimpan...</span>
                </vibe:button>
            </vibe:modal.footer>
        </form>
    </vibe:modal>
</div>
