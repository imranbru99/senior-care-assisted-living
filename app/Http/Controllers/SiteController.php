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

        return back()->with('success', 'Thanks! Oakmere will follow up within one business day.');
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
            'community-tour' => [
                'title' => 'Community Tour',
                'summary' => 'Guided walkthrough with care-level overview and Q&A for families.',
                'body' => 'Oakmere tours include a clear explanation of assisted vs memory support so families leave with next steps — not confusion.',
                'image' => 'https://images.unsplash.com/photo-1581579438747-1dc8d17bbce4?auto=format&fit=crop&w=1600&q=80',
            ],
            'assisted-living' => [
                'title' => 'Assisted Living Residency',
                'summary' => 'Private or companion suites with ADL support and activity calendars.',
                'body' => 'Assisted living plans document care levels, preferred routines, and family contacts on one resident record.',
                'image' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'memory-support' => [
                'title' => 'Memory Support Suite',
                'summary' => 'Secure neighborhood with structured cues and trained engagement.',
                'body' => 'Memory support emphasizes familiar routines and calm transitions documented for the care team.',
                'image' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1600&q=80',
            ],
            'respite-stay' => [
                'title' => 'Respite Stay',
                'summary' => 'Short-term stays for recovery or caregiver relief.',
                'body' => 'Respite includes intake notes and return-home planning so the stay is purposeful — not open-ended drift.',
                'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80',
            ],
            'care-assessment' => [
                'title' => 'Care-Level Assessment',
                'summary' => 'Clinical and ADL review to recommend the right community track.',
                'body' => 'Assessments produce a written care recommendation families can share with physicians and siblings.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-conference' => [
                'title' => 'Family Care Conference',
                'summary' => 'Scheduled meeting with care leads to review goals and billing clarity.',
                'body' => 'Conferences align expectations on care changes before surprises show up on the monthly statement.',
                'image' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
