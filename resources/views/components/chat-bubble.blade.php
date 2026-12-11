<div x-data="orrikaChat()" x-init="init()" @open-chat.window="openWith($event.detail.userId)" class="fixed bottom-5 right-5 z-50">
    <div class="o-chat" x-show="open" x-cloak x-transition>
        <div class="o-chat-h">
            <button type="button" x-show="active" @click="back()" class="text-lg" aria-label="Kembali">←</button>
            <span x-text="active ? active.with : 'Pesan'"></span>
            <button type="button" class="ml-auto text-lg" @click="open = false" aria-label="Tutup"><x-icon name="x" /></button>
        </div>

        <div class="flex-1 overflow-y-auto" x-show="!active">
            <template x-for="c in convs" :key="c.id">
                <button type="button" @click="pick(c)" class="o-chat-row w-full text-left px-4 py-3 flex items-center gap-3">
                    <span class="o-avatar w-9 h-9" x-text="c.with.charAt(0)"></span>
                    <span class="min-w-0 flex-1">
                        <b class="block text-sm" x-text="c.with"></b>
                        <span class="block text-xs text-gray-500 truncate" x-text="c.last || 'Belum ada pesan'"></span>
                    </span>
                    <span x-show="c.unread > 0" class="o-dot !static" x-text="c.unread"></span>
                </button>
            </template>
            <p x-show="!convs.length" class="p-6 text-sm text-center text-gray-500">Belum ada percakapan. Buka halaman artist lalu klik “Chat artist”.</p>
        </div>

        <div x-ref="box" class="flex-1 overflow-y-auto p-3 flex flex-col gap-2 o-chat-body" x-show="active">
            <template x-for="m in msgs" :key="m.id">
                <div class="o-msg" :class="m.mine ? 'me' : 'them'">
                    <a x-show="m.image" :href="m.image" target="_blank"><img :src="m.image" alt="Gambar" class="rounded-lg mb-1 max-h-48 border border-black"></a>
                    <span x-show="m.body" x-text="m.body"></span>
                    <small x-text="m.time"></small>
                </div>
            </template>
        </div>
        <form x-show="active" @submit.prevent="send()" class="p-2 border-t border-black space-y-1">
            <div x-show="file" class="text-xs flex items-center gap-2 px-2">
                <x-icon name="image" /><span class="truncate" x-text="file ? file.name : ''"></span>
                <button type="button" @click="clearFile()" class="underline shrink-0">hapus</button>
            </div>
            <p x-show="err" class="text-xs text-red-600 px-2" x-text="err"></p>
            <div class="flex gap-2">
                <input type="file" x-ref="pick" accept="image/*" class="hidden" @change="file = $event.target.files[0]">
                <button type="button" class="o-iconbtn shrink-0" @click="$refs.pick.click()" aria-label="Lampirkan gambar"><x-icon name="paperclip" /></button>
                <input x-model="text" class="o-in !py-2" placeholder="Tulis pesan…" maxlength="2000" autocomplete="off">
                <button class="o-btn !px-4">Kirim</button>
            </div>
        </form>
    </div>

    <button type="button" class="o-chat-btn" @click="toggle()" aria-label="Pesan">
        <x-icon name="message-circle" /> <span x-show="unread > 0" class="o-dot" x-text="unread"></span>
    </button>
</div>

<script>
function orrikaChat() {
    return {
        open: false, convs: [], active: null, msgs: [], text: '', unread: 0, lastId: 0, file: null, err: '',
        csrf: document.querySelector('meta[name=csrf-token]').content,

        async api(url, opt = {}) {
            const r = await fetch(url, { ...opt, headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrf } });
            return r.json();
        },
        async init() {
            try { await this.load(); } catch (e) {}
            this.loop();
            document.addEventListener('visibilitychange', () => { if (!document.hidden) this.refresh(); });
        },
        // Request berikutnya baru dijadwalkan setelah yang sebelumnya selesai (tidak menumpuk),
        // dan dilewati saat tab tidak aktif.
        loop() {
            setTimeout(async () => {
                if (!document.hidden) await this.refresh();
                this.loop();
            }, this.active ? 4000 : 20000);
        },
        async refresh() {
            try { this.active ? await this.poll() : await this.load(); } catch (e) {}
        },
        async load() {
            this.convs = await this.api('{{ route('chat.index') }}');
            this.unread = this.convs.reduce((a, c) => a + c.unread, 0);
        },
        toggle() { this.open = !this.open; if (this.open && !this.active) this.load(); },
        back() { this.active = null; this.load(); },
        async pick(c) { this.active = c; this.msgs = []; this.lastId = 0; await this.poll(); },
        async poll() {
            if (!this.active) return;
            const d = await this.api('/chat/' + this.active.id + '/messages?after=' + this.lastId);
            if (d.length) {
                this.msgs.push(...d);
                this.lastId = d[d.length - 1].id;
                this.$nextTick(() => { this.$refs.box.scrollTop = this.$refs.box.scrollHeight; });
            }
        },
        clearFile() { this.file = null; if (this.$refs.pick) this.$refs.pick.value = ''; },
        async send() {
            const body = this.text.trim();
            if ((!body && !this.file) || !this.active) return;
            this.err = '';
            const fd = new FormData();
            if (body) fd.append('body', body);
            if (this.file) fd.append('image', this.file);
            const r = await fetch('/chat/' + this.active.id + '/messages', {
                method: 'POST', body: fd,
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
            });
            if (!r.ok) {
                const d = await r.json().catch(() => ({}));
                this.err = d.message || 'Gagal mengirim.';
                return;
            }
            this.text = '';
            this.clearFile();
            await this.poll();
        },
        async openWith(userId) {
            this.open = true;
            const d = await this.api('/chat/start/' + userId, { method: 'POST' });
            if (!d.id) return;
            await this.load();
            const c = this.convs.find(x => x.id === d.id);
            if (c) this.pick(c);
        },
    };
}
</script>
