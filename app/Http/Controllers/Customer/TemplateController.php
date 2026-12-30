<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $category = (string) $request->query('kategori');
        $q = trim((string) $request->query('q'));

        $templates = Template::where('is_active', true)
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('tagline', 'like', "%$q%")))
            ->orderBy('id')->get();

        return view('customer.templates.index', compact('templates', 'category', 'q'));
    }

    public function show(Template $template)
    {
        abort_unless($template->is_active, 404);

        return view('customer.templates.show', compact('template'));
    }
}