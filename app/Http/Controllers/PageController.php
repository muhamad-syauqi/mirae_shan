<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Template;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'templates' => Template::where('is_active', true)->orderBy('id')->take(4)->get(),
        ]);
    }

    public function templates(Request $request)
    {
        $category = $request->query('kategori');
        $q = trim((string) $request->query('q'));

        $templates = Template::where('is_active', true)
            ->when($category && $category !== 'semua', fn ($query) => $query->where('category', $category))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('tagline', 'like', "%$q%")))
            ->orderBy('id')->get();

        return view('pages.templates', compact('templates', 'category', 'q'));
    }

    public function templateShow(Template $template)
    {
        abort_unless($template->is_active, 404);

        return view('pages.template-show', compact('template'));
    }

    public function features()
    {
        return view('pages.features');
    }

    /** Demo template dengan data contoh. Tidak ada yang disimpan ke database. */
    public function templateDemo(Template $template)
    {
        // Template nonaktif hanya boleh dilihat admin.
        abort_unless($template->is_active || auth()->user()?->isAdmin(), 404);

        $invitation = new \App\Models\Invitation(['groom_name' => 'Andi', 'bride_name' => 'Sarah', 'wedding_date' => '2027-05-20']);
        $invitation->setRelation('template', $template)->setRelation('content', null);

        $events = collect([['Akad Nikah', '08:00'], ['Resepsi', '11:00']])->map(fn ($e) => new \App\Models\InvitationEvent([
            'name' => $e[0], 'event_date' => '2027-05-20', 'start_time' => $e[1], 'venue_name' => 'Gedung Serbaguna',
        ]));

        return view('invitation.show', [
            'invitation' => $invitation,
            'config' => $invitation->config,
            'events' => $events,
            'photos' => collect(range(1, 4))->map(fn () => (object) ['url' => asset('images/cover.jpg')]),
            'music' => null,
            'wishes' => collect(),
            'guest' => null,
            'token' => null,
            'preview' => true,
        ]);
    }

    public function pricing()
    {
        return view('pages.pricing', ['packages' => Package::where('is_active', true)->orderBy('price')->get()]);
    }

    public function about()
    {
        return view('pages.about', ['faqs' => Faq::where('is_published', true)->orderBy('sort_order')->get()]);
    }
}
