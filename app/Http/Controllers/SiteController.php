<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Recoverlane will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'intake-brief' => [
                'title' => 'Intake Brief',
                'summary' => 'Surgery, aftercare, and transfer band.',
                'body' => 'Recoverlane stores aftercare windows and the first lodging hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1529070538774-18480cc96f47?auto=format&fit=crop&w=1600&q=80',
            ],
            'aftercare-match-desk' => [
                'title' => 'Aftercare Match Desk',
                'summary' => 'Aftercare sequenced for the trip.',
                'body' => 'Match jobs publish consult times and aftercare notes.',
                'image' => 'https://images.unsplash.com/photo-1569629743817-70ad039b0d0a?auto=format&fit=crop&w=1600&q=80',
            ],
            'recovery-itinerary' => [
                'title' => 'Recovery Itinerary',
                'summary' => 'Days sequenced by healing pace.',
                'body' => 'Recovery jobs store discharge notes and schedule backups.',
                'image' => 'https://images.unsplash.com/photo-1537462715879-360eeb61a0ad?auto=format&fit=crop&w=1600&q=80',
            ],
            'companion-lodging' => [
                'title' => 'Companion Lodging',
                'summary' => 'Room and caregiver windows.',
                'body' => 'Lodging jobs attach maps and companion holds.',
                'image' => 'https://images.unsplash.com/photo-1518834107812-67b0b7c58434?auto=format&fit=crop&w=1600&q=80',
            ],
            'transfer-packet' => [
                'title' => 'Transfer Packet',
                'summary' => 'Docs, kits, and handoffs.',
                'body' => 'Transfer jobs publish delivery windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1600&q=80',
            ],
            'travel-week-support' => [
                'title' => 'Travel-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next specialist callback.',
                'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
