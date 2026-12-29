<form method="POST" action="{{ route('admin.templates.import') }}" enctype="multipart/form-data" class="card mt-6 space-y-4 p-6">@csrf
    <div><h2 class="font-semibold">Upload template</h2>
        <p class="text-sm text-slate-500">Unggah file pengaturan (.json). CSS dan gambar sampul boleh dikosongkan. <a href="{{ route('admin.templates.sample') }}" class="font-semibold text-gold-700 underline">Unduh contoh file</a></p></div>
    <div class="grid gap-4 md:grid-cols-3">
        <div><label class="label" for="definition">File template (.json)</label><input id="definition" type="file" name="definition" accept=".json" required class="input"></div>
        <div><label class="label" for="style">Gaya tambahan (.css)</label><input id="style" type="file" name="style" accept=".css" class="input"></div>
        <div><label class="label" for="thumbnail">Gambar sampul</label><input id="thumbnail" type="file" name="thumbnail" accept="image/*" class="input"></div>
    </div>
    @if ($errors->any())<p class="text-sm text-red-600">{{ $errors->first() }}</p>@endif
    <button class="btn-gold">Upload template</button>
</form>