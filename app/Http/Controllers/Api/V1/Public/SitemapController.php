<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = collect([
            ['loc' => url('/'), 'lastmod' => now()->toDateString()],
            ['loc' => url('/berita'), 'lastmod' => now()->toDateString()],
            ['loc' => url('/dokumen'), 'lastmod' => now()->toDateString()],
        ])
            ->concat(Post::query()->where('status', 'published')->get()->map(fn ($post) => ['loc' => url("/berita/{$post->slug}"), 'lastmod' => optional($post->updated_at)->toDateString()]))
            ->concat(Page::query()->where('status', 'published')->get()->map(fn ($page) => ['loc' => url("/halaman/{$page->slug}"), 'lastmod' => optional($page->updated_at)->toDateString()]))
            ->concat(Document::query()->where('status', 'published')->get()->map(fn ($document) => ['loc' => url("/dokumen/{$document->slug}"), 'lastmod' => optional($document->updated_at)->toDateString()]));

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nSitemap: ".route('sitemap.xml')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
