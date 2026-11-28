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

        return back()->with('success', 'Thanks! RunwayLink will follow up within one business day.');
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
            'shared-ride-den' => [
                'title' => 'Shared-Ride to DEN',
                'summary' => 'Economical van seats with timed hotel pickups.',
                'body' => 'RunwayLink clusters hotel stops so shared rides stay on the flight clock.',
                'image' => 'https://images.unsplash.com/photo-1544620341-11c6b0c8b0b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-transfer' => [
                'title' => 'Private Transfer',
                'summary' => 'Direct curb-to-curb vans for families and executives.',
                'body' => 'Private trips include flight monitoring and meet points at DEN.',
                'image' => 'https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1600&q=80',
            ],
            'hotel-loop' => [
                'title' => 'Hotel Loop Service',
                'summary' => 'Scheduled loops for partner hotels near downtown and DTC.',
                'body' => 'Loops publish cut-off times so front desks can book confidently.',
                'image' => 'https://images.unsplash.com/photo-1474302770737-173ee21bab63?auto=format&fit=crop&w=1600&q=80',
            ],
            'group-meet-greet' => [
                'title' => 'Group Meet & Greet',
                'summary' => 'Named greeter and luggage staging for conferences.',
                'body' => 'Groups get a staging note and vehicle assignment before deplaning.',
                'image' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1600&q=80',
            ],
            'delay-hold' => [
                'title' => 'Delay Hold Coverage',
                'summary' => 'Hold windows when inbound flights slip.',
                'body' => 'We extend holds based on board updates instead of rigid no-shows.',
                'image' => 'https://images.unsplash.com/photo-1556388158-158ea5ccacbd?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-account' => [
                'title' => 'Corporate Account Trips',
                'summary' => 'Invoiced travel for teams with monthly statements.',
                'body' => 'Corporate accounts get trip reports next to invoices in the ERP.',
                'image' => 'https://images.unsplash.com/photo-1569154941061-e231b4725ef1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
