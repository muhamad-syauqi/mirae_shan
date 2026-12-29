<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        return view('admin.faqs.index', ['faqs' => Faq::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        Faq::create($this->payload($request));

        return back()->with('success', 'FAQ ditambahkan.');
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->payload($request));

        return back()->with('success', 'FAQ diperbarui.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', 'FAQ dihapus.');
    }

    private function payload(Request $request): array
    {
        $d = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        return $d + ['sort_order' => $d['sort_order'] ?? 0, 'is_published' => $request->boolean('is_published')];
    }
}
