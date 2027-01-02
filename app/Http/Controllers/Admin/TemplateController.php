<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TemplateController extends Controller
{
    public function index()
    {
        return view('admin.templates.index', ['templates' => Template::withCount('invitations')->orderBy('id')->get()]);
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

    private function payload(Request $request, Template $template): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('templates', 'slug')->ignore($template->id)],
            'category' => ['required', Rule::in(array_keys(config('mirae.categories')))],
            'tagline' => ['nullable', 'string', 'max:60'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $config = $template->default_config ?? [];
        // Pertahankan tata letak dan palet bawaan selama kategorinya tidak diganti.
        $keep = $template->category === $data['category'];
        $config['theme'] = array_merge($config['theme'] ?? [], [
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
            if ($template->thumbnail) {
                Storage::disk('public')->delete($template->thumbnail);
            }
            $out['thumbnail'] = $request->file('thumbnail')->store('templates', 'public');
        }

        return $out;
    }
}