<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use App\Services\InvitationConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TemplateController extends Controller
{
    public function index()
    {
        return view('admin.templates.index', ['templates' => Template::withCount('invitations')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.templates.form', ['template' => new Template(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $template = Template::create($this->payload($request));

        return redirect()->route('admin.templates.index')->with('success', 'Template '.$template->name.' ditambahkan.');
    }

    public function edit(Template $template)
    {
        return view('admin.templates.form', compact('template'));
    }

    public function update(Request $request, Template $template)
    {
        $template->update($this->payload($request, $template));

        return redirect()->route('admin.templates.index')->with('success', 'Template diperbarui.');
    }

    public function destroy(Template $template)
    {
        if ($template->invitations()->exists()) {
            return back()->with('error', 'Template sedang dipakai undangan. Nonaktifkan saja agar tidak tampil di katalog.');
        }
        if ($template->thumbnail) {
            Storage::disk('public')->delete($template->thumbnail);
        }
        $template->delete();

        return back()->with('success', 'Template dihapus.');
    }

        private const LAYOUTS = ['blue', 'bohemian', 'modern', 'rustic', 'luxury', 'classic', 'floral', 'minimalist'];

    public function sample()
    {
        $sample = [
            'name' => 'Sage Garden', 'category' => 'floral', 'tagline' => 'Sejuk', 'layout' => 'bohemian',
            'color' => '#6B8F71', 'font' => config('mirae.fonts')[0], 'is_premium' => false,
            'palette' => ['background' => '#F1F5EE', 'surface' => '#FFFFFF', 'text' => '#2F3D31', 'muted' => '#6B756C'],
        ];

        return response()->streamDownload(fn () => print(json_encode($sample, JSON_PRETTY_PRINT)), 'template.json');
    }

    public function import(Request $request)
    {
        $request->validate([
            'definition' => ['required', 'file', 'extensions:json', 'max:64'],
            'style' => ['nullable', 'file', 'extensions:css', 'max:64'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $json = json_decode($request->file('definition')->get(), true);
        if (! is_array($json)) {
            return back()->with('error', 'File JSON tidak bisa dibaca. Periksa koma dan tanda kutipnya.');
        }

        $hex = ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        $check = Validator::make($json, [
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(array_keys(config('mirae.categories')))],
            'tagline' => ['nullable', 'string', 'max:60'],
            'layout' => ['required', Rule::in(self::LAYOUTS)],
            'color' => $hex,
            'font' => ['required', Rule::in(config('mirae.fonts'))],
            'is_premium' => ['nullable', 'boolean'],
            'palette' => ['required', 'array'],
            'palette.background' => $hex, 'palette.surface' => $hex, 'palette.text' => $hex, 'palette.muted' => $hex,
        ]);
        if ($check->fails()) {
            return back()->with('error', 'Template ditolak: '.$check->errors()->first());
        }
        $data = $check->validated();

        $slug = Str::slug($data['name']);
        if ($slug === '' || Template::where('slug', $slug)->exists()) {
            return back()->with('error', 'Nama template sudah dipakai atau tidak valid. Gunakan nama lain.');
        }

        $css = $request->file('style')?->get();
        // CSS disisipkan ke halaman undangan, jadi tag dan sumber luar ditolak.
        if ($css && preg_match('/<|@import|url\s*\(|expression\s*\(|\\\\/i', $css)) {
            return back()->with('error', 'CSS tidak boleh berisi "<", "\\", @import, url(), atau expression().');
        }

        $p = $data['palette'];
        Template::create([
            'name' => $data['name'], 'slug' => $slug, 'category' => $data['category'],
            'tagline' => $data['tagline'] ?? null, 'is_premium' => (bool) ($data['is_premium'] ?? false),
            // Nonaktif dulu supaya admin sempat memeriksa sebelum tampil di katalog.
            'is_active' => false,
            'thumbnail' => $request->file('thumbnail')?->store('templates', 'public'),
            'default_config' => [
                'theme' => [
                    'color' => $data['color'], 'font' => $data['font'], 'variant' => $data['layout'], 'background' => null,
                    'palette' => [$p['background'], $p['surface'], $p['text'], $p['muted']],
                ],
                'css' => $css,
                'sections' => InvitationConfig::normalizeSections([]),
            ],
        ]);

        return redirect()->route('admin.templates.index')->with('success', 'Template diunggah. Aktifkan lewat tombol Edit.');
    }

    private function payload(Request $request, ?Template $template = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('templates', 'slug')->ignore($template?->id)],
            'category' => ['required', Rule::in(array_keys(config('mirae.categories')))],
            'tagline' => ['nullable', 'string', 'max:60'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'font' => ['required', Rule::in(config('mirae.fonts'))],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $config = $template?->default_config ?? [];
        // Pertahankan tata letak dan palet bawaan selama kategorinya tidak diganti.
        $keep = $template && $template->category === $data['category'];
        $config['theme'] = array_merge($config['theme'] ?? [], [
            'color' => $data['color'], 'font' => $data['font'],
            'variant' => $keep ? ($config['theme']['variant'] ?? $data['category']) : $data['category'],
        ]);
        $out = [
            'name' => $data['name'],
            'slug' => Str::slug($data['slug'] ?? $data['name']),
            'category' => $data['category'],
            'tagline' => $data['tagline'] ?? null,
            'is_premium' => $request->boolean('is_premium'),
            'is_active' => $request->boolean('is_active'),
            'default_config' => $config,
        ];

        if ($request->hasFile('thumbnail')) {
            if ($template?->thumbnail) {
                Storage::disk('public')->delete($template->thumbnail);
            }
            $out['thumbnail'] = $request->file('thumbnail')->store('templates', 'public');
        }

        return $out;
    }
}
