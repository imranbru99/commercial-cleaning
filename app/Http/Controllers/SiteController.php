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

        return back()->with('success', 'Thanks! Brightspan will follow up within one business day.');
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
            'night-janitorial' => [
                'title' => 'Night Janitorial',
                'summary' => 'After-hours cleaning with zone checklists for offices and common areas.',
                'body' => 'Brightspan staffs night routes with restroom, kitchen, and trash standards documented per site.',
                'image' => 'https://images.unsplash.com/photo-1497366811353-94c9e4c1e0c6?auto=format&fit=crop&w=1600&q=80',
            ],
            'day-porter' => [
                'title' => 'Day Porter',
                'summary' => 'Daytime coverage for lobbies, restrooms, and high-touch surfaces.',
                'body' => 'Porter shifts keep mid-day standards intact for busy Atlanta buildings.',
                'image' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80',
            ],
            'medical-suite-clean' => [
                'title' => 'Medical Suite Clean',
                'summary' => 'Clinical and waiting-area cleaning with heightened disinfection notes.',
                'body' => 'Medical jobs store suite-specific protocols on the site record.',
                'image' => 'https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1600&q=80',
            ],
            'floor-care' => [
                'title' => 'Floor Care',
                'summary' => 'Strip, wax, burnish, and carpet care on scheduled cycles.',
                'body' => 'Floor care calendars prevent surprise dulling in lobbies and corridors.',
                'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-construction' => [
                'title' => 'Post-Construction',
                'summary' => 'Dust and debris removal after renovations before occupancy.',
                'body' => 'Post-construction cleans include HEPA attention where scoped.',
                'image' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1600&q=80',
            ],
            'retail-floor-clean' => [
                'title' => 'Retail Floor Clean',
                'summary' => 'Retail and showroom cleaning timed around open hours.',
                'body' => 'Retail routes protect merchandise zones and entry soil paths.',
                'image' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
