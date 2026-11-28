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

        return back()->with('success', 'Thanks! Millbench Woodworks will follow up within one business day.');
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
            'custom-cabinetry' => [
                'title' => 'Custom Cabinetry',
                'summary' => 'Kitchen and bath cabinets with hardware schedules.',
                'body' => 'Millbench logs box construction, species, and finish recipes on every cabinet ticket.',
                'image' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80',
            ],
            'furniture-pieces' => [
                'title' => 'Furniture Pieces',
                'summary' => 'Tables, benches, and case pieces from solid stock.',
                'body' => 'Furniture jobs store joinery notes so repairs and reorders match the original.',
                'image' => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?auto=format&fit=crop&w=1600&q=80',
            ],
            'built-ins' => [
                'title' => 'Built-Ins',
                'summary' => 'Wall units and niches fitted to site measurements.',
                'body' => 'Built-in tickets include field dims before panels are cut.',
                'image' => 'https://images.unsplash.com/photo-1622147681246-984faef9c3b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'doors-millwork' => [
                'title' => 'Doors & Millwork',
                'summary' => 'Interior doors, trim, and architectural millwork.',
                'body' => 'Millwork jobs track profiles and stain samples before production.',
                'image' => 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?auto=format&fit=crop&w=1600&q=80',
            ],
            'finish-samples' => [
                'title' => 'Finish Samples',
                'summary' => 'Stain and oil boards for client approval.',
                'body' => 'Samples are logged so production finishes match the approved board.',
                'image' => 'https://images.unsplash.com/photo-1631679706909-1844bb25bf34?auto=format&fit=crop&w=1600&q=80',
            ],
            'install-packages' => [
                'title' => 'Install Packages',
                'summary' => 'Delivery and on-site install with punch-list tracking.',
                'body' => 'Install appointments store site access notes and crew size.',
                'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
