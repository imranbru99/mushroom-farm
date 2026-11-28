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

        return back()->with('success', 'Thanks! Sporehaven will follow up within one business day.');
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
            'oyster-cycle' => [
                'title' => 'Oyster Production Cycle',
                'summary' => 'Scheduled oyster flushes for restaurant and market demand.',
                'body' => 'Sporehaven inoculates and fruits oyster blocks on a calendar that matches standing kitchen orders.',
                'image' => 'https://images.unsplash.com/photo-1615485925612-833e2f6f18d2?auto=format&fit=crop&w=1600&q=80',
            ],
            'lions-mane-cycle' => [
                'title' => 'Lion\'s Mane Cycle',
                'summary' => 'Specialty lion\'s mane for chefs who plate texture-forward dishes.',
                'body' => 'Lion\'s mane cycles include grade notes so purchasing knows when crowns are plate-ready.',
                'image' => 'https://images.unsplash.com/photo-1606923829579-0cb981a83e2e?auto=format&fit=crop&w=1600&q=80',
            ],
            'shiitake-cycle' => [
                'title' => 'Shiitake Cycle',
                'summary' => 'Shiitake blocks timed for weekend markets and weekday wholesale.',
                'body' => 'We stagger fruiting so Saturday stands and Friday kitchen pickups do not cannibalize the same flush.',
                'image' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-cases' => [
                'title' => 'Wholesale Case Order',
                'summary' => 'Case packs with species mix and pickup windows.',
                'body' => 'Wholesale cases include lot codes and grade notes tied to the invoice.',
                'image' => 'https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?auto=format&fit=crop&w=1600&q=80',
            ],
            'market-stand' => [
                'title' => 'Market Stand Lot',
                'summary' => 'Retail pounds reserved for Northampton-area markets.',
                'body' => 'Market lots are held in ERP so wholesale accounts cannot oversell the stand.',
                'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80',
            ],
            'farm-tour' => [
                'title' => 'Farm Tour',
                'summary' => 'Small-group tours of fruiting rooms and packing flow.',
                'body' => 'Tours are scheduled around sterile work so guests see real cycles without disrupting inoculations.',
                'image' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
