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

        return back()->with('success', 'Thanks! Cadethigh will follow up within one business day.');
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
            'cadet-admissions-tour' => [
                'title' => 'Cadet Admissions Tour',
                'summary' => 'Cadet Admissions Tour desk with pathway and eligibility Q&A.',
                'body' => 'Cadethigh cadet admissions tour logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80',
            ],
            'military-pathways' => [
                'title' => 'Military Pathways',
                'summary' => 'Military Pathways desk with pathway and eligibility Q&A.',
                'body' => 'Cadethigh military pathways logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80',
            ],
            'drill-leadership-block' => [
                'title' => 'Drill & Leadership Block',
                'summary' => 'Drill desk with pathway and eligibility Q&A.',
                'body' => 'Cadethigh drill & leadership block logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80',
            ],
            'honor-jrotc-desk' => [
                'title' => 'Honor & JROTC Desk',
                'summary' => 'Honor desk with pathway and eligibility Q&A.',
                'body' => 'Cadethigh honor & jrotc desk logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80',
            ],
            'service-academy-counseling' => [
                'title' => 'Service Academy Counseling',
                'summary' => 'Service Academy Counseling desk with pathway and eligibility Q&A.',
                'body' => 'Cadethigh service academy counseling logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1579093763862-4a40a7082247?auto=format&fit=crop&w=1600&q=80',
            ],
            'transcript-service-log' => [
                'title' => 'Transcript & Service Log',
                'summary' => 'Transcript desk with pathway and eligibility Q&A.',
                'body' => 'Cadethigh transcript & service log logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
