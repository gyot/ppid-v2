<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Http\Resources\PageResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\SettingResource;
use App\Models\Document;
use App\Models\Page;
use App\Repositories\PostRepository;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __construct(
        private readonly PostRepository $posts,
        private readonly SettingService $settings,
    ) {
    }

    public function __invoke(): JsonResponse
    {
        $payload = Cache::remember('public.home', 300, function () {
            return [
                'stats' => [
                    'informasi_publik' => Page::query()->count(),
                    'dokumen' => Document::query()->count(),
                    'pengunjung' => 12458,
                    'laporan' => Document::query()->whereHas('category', fn ($query) => $query->where('slug', 'laporan'))->count(),
                ],
                'latest_posts' => PostResource::collection($this->posts->latestPublished(6))->resolve(),
                'featured_pages' => PageResource::collection(
                    Page::query()->where('status', 'published')->where('is_highlighted', true)->take(3)->get()
                )->resolve(),
                'services' => [
                    ['title' => 'Permohonan Informasi', 'description' => 'Akses cepat untuk layanan permohonan informasi publik.', 'url' => '/halaman/standar-pelayanan'],
                    ['title' => 'Pengajuan Keberatan', 'description' => 'Ajukan keberatan atas layanan informasi secara tertib dan terdokumentasi.', 'url' => '/halaman/pos'],
                    ['title' => 'SOP Pelayanan', 'description' => 'Pelajari alur pelayanan PPID BPMP NTB yang transparan dan terstandar.', 'url' => '/halaman/standar-pelayanan'],
                    ['title' => 'Download Dokumen', 'description' => 'Telusuri dan unduh dokumen publik yang tersedia.', 'url' => '/dokumen'],
                ],
            ];
        });

        return response()->json([
            ...$payload,
            'settings' => SettingResource::collection($this->settings->grouped(true)->flatten(1)),
        ]);
    }
}
