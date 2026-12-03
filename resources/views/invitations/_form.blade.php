@php
  $v = fn ($k, $d = null) => old($k, $inv ? ($k === 'event_date' ? optional($inv->event_date)->format('Y-m-d') : $inv->$k) : $d);
@endphp
@csrf
<div class="card" style="margin-bottom:14px">
  <div class="ch">Mempelai &amp; acara</div>
  <div class="cb">
    <div class="f2">
      <label>Mempelai pria<input name="groom" value="{{ $v('groom') }}" required></label>
      <label>Mempelai wanita<input name="bride" value="{{ $v('bride') }}" required></label>
      <label>Tanggal<input type="date" name="event_date" value="{{ $v('event_date') }}"></label>
      <label>Waktu<input name="event_time" placeholder="mis. 10.00 - selesai" value="{{ $v('event_time') }}"></label>
      <label>Nama tempat<input name="venue" value="{{ $v('venue') }}"></label>
      <label>Tautan Google Maps<input name="maps_url" placeholder="https://maps.app.goo.gl/..." value="{{ $v('maps_url') }}"></label>
    </div>
    <label>Alamat lengkap<textarea name="address">{{ $v('address') }}</textarea></label>
    <label>Kalimat pembuka<textarea name="opening">{{ $v('opening', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i untuk hadir di hari bahagia kami.') }}</textarea></label>
    <label>Pesan penutup<textarea name="message">{{ $v('message', 'Merupakan kehormatan bagi kami apabila Anda berkenan hadir dan memberikan doa restu. Terima kasih.') }}</textarea></label>
  </div>
</div>
<div class="card" style="margin-bottom:14px">
  <div class="ch">Desain</div>
  <div class="cb">
    <label>Tema
      <select name="theme" id="themeSel">
        <option value="">Kustom</option>
        @foreach(config('invitation.themes') as $n => $t)
          <option value="{{ $n }}" data-p="{{ $t[0] }}" data-a="{{ $t[1] }}" data-f="{{ $t[2] }}" @selected($v('theme') === $n)>{{ $n }}</option>
        @endforeach
      </select>
    </label>
    <div class="f2">
      <label>Warna utama<input type="color" name="primary_color" value="{{ $v('primary_color', '#6b7c4b') }}"></label>
      <label>Warna aksen<input type="color" name="accent_color" value="{{ $v('accent_color', '#c0586f') }}"></label>
    </div>
    <label>Gaya huruf nama mempelai
      <select name="font">
        @foreach(['serif' => 'Klasik (Playfair Display)', 'script' => 'Tulisan tangan (Great Vibes)', 'sans' => 'Modern (Inter)'] as $k => $l)
          <option value="{{ $k }}" @selected($v('font', 'serif') === $k)>{{ $l }}</option>
        @endforeach
      </select>
    </label>
    <label>Foto sampul (JPG, PNG, atau WebP, maks. 2 MB)
      <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
    </label>
    @if($inv && $inv->coverUrl())<p class="muted">Foto sampul saat ini sudah ada. Pilih file baru untuk menggantinya.</p>@endif
  </div>
</div>
<div class="row"><button class="btn">Simpan</button> <a class="btn ghost" href="{{ $inv ? route('invitations.show', $inv) : route('invitations.index') }}">Batal</a></div>
<script>
document.getElementById('themeSel').addEventListener('change', function () {
  var o = this.options[this.selectedIndex];
  if (!o.dataset.p) return;
  document.querySelector('[name=primary_color]').value = o.dataset.p;
  document.querySelector('[name=accent_color]').value = o.dataset.a;
  document.querySelector('[name=font]').value = o.dataset.f;
});
</script>