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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Professional White Label',
                'category' => 'Professional services',
                'blurb' => 'Matter, Opened, Hours, Fee, Tax, Renewal',
                'body' => 'Keelgate records Professional White Label for Professional White Label in Singapore.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Professional White Label',
                'category' => 'Professional services',
                'blurb' => 'Account, Contact, Reference, Handler, Approved, Sequence',
                'body' => 'Keelgate records Accounts · Professional White Label for Professional White Label in Singapore.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Keelgate',
                'category' => 'Professional services',
                'blurb' => 'Payer, Issued, Due, Tax, Paid, Money note',
                'body' => 'Keelgate records Money · Keelgate for Professional White Label in Singapore.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Singapore',
                'category' => 'Professional services',
                'blurb' => 'Role title, Shift, Hourly rate, Skill, Badge, Crew note',
                'body' => 'Keelgate records Crew · Singapore for Professional White Label in Singapore.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Professional White Label',
                'category' => 'Professional services',
                'blurb' => 'Item, Supplier SKU, Last cost, Preferred, Ships from, Currency',
                'body' => 'Keelgate records Suppliers · Professional White Label for Professional White Label in Singapore.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Keelgate',
                'category' => 'Professional services',
                'blurb' => 'File reference, Cost impact, Happened, Time, Follow up, Severity',
                'body' => 'Keelgate records Diary · Keelgate for Professional White Label in Singapore.',
                'image' => '',
            ],
        ];
    }
}
