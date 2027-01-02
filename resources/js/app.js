import './bootstrap';
import Alpine from 'alpinejs';
import { Html5Qrcode } from 'html5-qrcode';

window.Alpine = Alpine;

/** Editor visual undangan. State dikirim dari server sebagai JSON. */
Alpine.data('editor', (state, urls) => ({
    ...state,
    view: 'form',
    dirty: false,
    saving: false,
    toast: '',
    toastError: false,
    active: 'hero',
    csrf: document.querySelector('meta[name="csrf-token"]').content,

    init() {
        // Array kosong dari server harus jadi objek agar judul bisa diisi.
        this.config.headings = { about: '', love_story: '', event: '', gallery: '', ...this.config.headings };
        this.$nextTick(() => ['invitation', 'config', 'events'].forEach((k) => this.$watch(k, () => (this.dirty = true))));
        window.addEventListener('beforeunload', (e) => { if (this.dirty) e.preventDefault(); });
    },

    go(key) {
        this.active = key;
        this.view = 'form';
        this.scrollPreview();
    },

    scrollPreview() {
        const win = this.$refs.preview?.contentWindow;
        if (!win || this.active === 'design') return;
        win.location.hash = this.active === 'countdown' ? 'countdown-section' : this.active;
    },

    flash(msg, error = false) {
        this.toast = msg;
        this.toastError = error;
        clearTimeout(this._t);
        this._t = setTimeout(() => (this.toast = ''), 3500);
    },

    reloadPreview() {
        const f = this.$refs.preview;
        if (f) f.contentWindow.location.reload();
    },

    async save() {
        this.saving = true;
        try {
            const res = await fetch(urls.update, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': this.csrf },
                body: JSON.stringify({ invitation: this.invitation, config: this.config, events: this.events }),
            });
            const body = await res.json();
            if (!res.ok) {
                const first = body.errors ? Object.values(body.errors)[0][0] : body.message;
                this.flash(first || 'Gagal menyimpan.', true);
                return false;
            }
            (body.events || []).forEach((e, i) => { if (this.events[i]) this.events[i].id = e.id; });
            this.$nextTick(() => (this.dirty = false));
            this.flash('Perubahan disimpan.');
            this.reloadPreview();
            return true;
        } catch (e) {
            this.flash('Koneksi bermasalah. Coba lagi.', true);
            return false;
        } finally {
            this.saving = false;
        }
    },

    async publish() {
        if (await this.save()) {
            this.dirty = false;
            document.getElementById('publish-form').submit();
        }
    },

    move(i, d) {
        const s = this.config.sections, j = i + d;
        if (j < 0 || j >= s.length) return;
        [s[i], s[j]] = [s[j], s[i]];
    },

    addStory() {
        if (this.config.love_story.items.length < 8) this.config.love_story.items.push({ date: '', title: '', text: '' });
    },

    addEvent() {
        if (this.events.length >= 4) return;
        this.events.push({ id: null, type: 'lainnya', name: 'Acara', event_date: this.invitation.wedding_date || '', start_time: '10:00', end_time: '', venue_name: '', address: '', maps_url: '' });
    },

    async upload(type, ev) {
        const file = ev.target.files[0];
        if (!file) return;
        const fd = new FormData();
        fd.append('type', type);
        fd.append('file', file);
        const res = await fetch(urls.media, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': this.csrf }, body: fd });
        const body = await res.json();
        ev.target.value = '';
        if (!res.ok) return this.flash(body.errors ? Object.values(body.errors)[0][0] : body.message || 'Unggahan gagal.', true);
        if (type === 'background') this.backgroundUrl = body.url;
        if (type === 'photo') this.photos.push({ id: body.id, url: body.url });
        if (type === 'music') this.music = { id: body.id, caption: body.caption };
        this.flash('Berkas diunggah.');
        this.reloadPreview();
    },

    async removeMedia(id, kind) {
        const res = await fetch(urls.mediaDelete.replace('__ID__', id), { method: 'DELETE', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': this.csrf } });
        if (!res.ok) return this.flash('Gagal menghapus.', true);
        if (kind === 'photo') this.photos = this.photos.filter((p) => p.id !== id);
        if (kind === 'music') this.music = null;
        this.reloadPreview();
    },
}));

/** Pemindai QR di halaman scanner. */
Alpine.data('scanner', (url, init) => ({
    present: init.present,
    total: init.total,
    manual: '',
    last: null,
    busy: false,
    camera: false,
    csrf: document.querySelector('meta[name="csrf-token"]').content,
    reader: null,

    async submit(value) {
        value = (value || '').trim();
        if (!value || this.busy) return;
        this.busy = true;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': this.csrf },
                body: JSON.stringify({ value }),
            });
            const body = await res.json();
            this.last = body;
            this.present = body.present ?? this.present;
            this.total = body.total ?? this.total;
            this.manual = '';
            if (navigator.vibrate) navigator.vibrate(body.result === 'success' ? 80 : [120, 60, 120]);
        } catch (e) {
            this.last = { result: 'invalid', message: 'Koneksi bermasalah.', guest: null };
        } finally {
            setTimeout(() => (this.busy = false), 1200);
        }
    },

    async startCamera() {
        try {
            this.camera = true;
            await this.$nextTick();
            this.reader = new Html5Qrcode(this.$refs.reader.id);
            await this.reader.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 230, height: 230 } },
                (text) => this.submit(text),
            );
        } catch (e) {
            this.camera = false;
            alert('Kamera tidak dapat diakses. Pastikan izin kamera aktif dan halaman dibuka lewat HTTPS atau localhost.');
        }
    },

    async stopCamera() {
        this.camera = false;
        if (this.reader?.isScanning) await this.reader.stop();
    },
}));

Alpine.start();

/** Unduh QR sebagai PNG dari elemen <svg>. */
window.downloadSvgAsPng = function (svgEl, filename) {
    const xml = new XMLSerializer().serializeToString(svgEl);
    const img = new Image();
    img.onload = () => {
        const c = document.createElement('canvas');
        c.width = c.height = 800;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, 800, 800);
        ctx.drawImage(img, 0, 0, 800, 800);
        const a = document.createElement('a');
        a.download = filename;
        a.href = c.toDataURL('image/png');
        a.click();
    };
    img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(xml);
};