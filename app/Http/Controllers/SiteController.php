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

        return back()->with('success', 'Thanks! Pulsegroove will follow up within one business day.');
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
            'cardio-dance' => [
                'title' => 'Cardio Dance',
                'summary' => 'Full-body choreography with layered coach cues.',
                'body' => 'Cardio dance builds routines in sections so every level stays with the music.',
                'image' => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=1600&q=80',
            ],
            'latin-groove' => [
                'title' => 'Latin Groove',
                'summary' => 'Salsa-inspired cardio with footwork focus.',
                'body' => 'Latin groove emphasizes timing, hip motion, and partner-optional patterns.',
                'image' => 'https://images.unsplash.com/photo-1547153760-18fc86324498?auto=format&fit=crop&w=1600&q=80',
            ],
            'rhythm-hiit' => [
                'title' => 'Rhythm HIIT',
                'summary' => 'Intervals locked to playlist peaks.',
                'body' => 'Rhythm HIIT pairs power moves with recovery that still stays musical.',
                'image' => 'https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'beginner-shine' => [
                'title' => 'Beginner Shine',
                'summary' => 'Low-pressure intro for first-timers.',
                'body' => 'Beginner shine slows cues and celebrates small wins without spotlight pressure.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'bridal-party-workshop' => [
                'title' => 'Bridal Party Workshop',
                'summary' => 'Private group sessions for wedding parties.',
                'body' => 'Workshops include playlist picks, easy choreo, and optional photos.',
                'image' => 'https://images.unsplash.com/photo-1511285560929-80b456fd646c?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-choreography' => [
                'title' => 'Private Choreography',
                'summary' => '1:1 or duo custom routines.',
                'body' => 'Privates craft routines for events or confidence between group weeks.',
                'image' => 'https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}