<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Tutorial;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // Standard welcome greeting on Dashboard
        $greeting = 'Selamat datang';

        // Metrics (supports both English 'Available'/'Approved' and legacy Malay status values)
        $totalEquipments = Equipment::count();
        $availableEquipments = Equipment::whereIn('status', ['Available', 'Ada Stok'])
            ->where('is_available', true)
            ->count();
        $availablePercentage = $totalEquipments > 0 ? round(($availableEquipments / $totalEquipments) * 100) : 0;

        $activeStatuses = ['Approved', 'Overdue', 'pending_return', 'Aktif'];
        $activeLoansQuery = Loan::whereIn('status', $activeStatuses);
        if ($user->isStudent()) {
            $activeLoansQuery->where('user_id', $user->id);
        }

        $activeLoansCount = (clone $activeLoansQuery)->count();
        $dueSoonCount = (clone $activeLoansQuery)
            ->where('return_date', '<=', Carbon::now()->addDays(2))
            ->count();

        $tutorialsCount = Tutorial::count();

        // Recent loans for current user or overall if admin
        $recentLoansQuery = Loan::with(['equipment.category', 'user'])
            ->latest('loan_date');

        if ($user->isStudent()) {
            $userLoans = (clone $recentLoansQuery)->where('user_id', $user->id)->take(4)->get();
        } else {
            $userLoans = (clone $recentLoansQuery)->take(4)->get();
        }

        // Featured equipments
        $featuredEquipments = Equipment::with('category')
            ->whereIn('status', ['Available', 'Ada Stok'])
            ->where('is_available', true)
            ->take(6)
            ->get();

        // Categories quick count
        $categories = Category::withCount('equipments')->get();

        // Official Header Logos (KPT, UPSI, 100 Tahun UPSI — FSM logo placed in greeting card below user name)
        $officialLogos = [
            [
                'key' => 'kpt',
                'alt' => 'Kementerian Pendidikan Tinggi (KPT)',
                'url' => $this->resolveLogoAsset('logo-kpt'),
            ],
            [
                'key' => 'upsi',
                'alt' => 'Universiti Pendidikan Sultan Idris (UPSI)',
                'url' => $this->resolveLogoAsset('logo-upsi', 'images/logo_upsi.png'),
            ],
            [
                'key' => 'upsi100',
                'alt' => '100 Tahun UPSI (1922–2022)',
                'url' => $this->resolveLogoAsset('logo-upsi-100'),
            ],
        ];

        $fsmLogoUrl = $this->resolveLogoAsset('logo-fsm');

        // Dynamic FSM Banner Auto-Slider list from public/images/banners/fsm-banner-*
        $facultyBanners = $this->resolveFacultyBanners();

        // Faculty corporate video file check (on Vercel, public/videos is served statically by Edge CDN)
        $facultyVideoUrl = asset('videos/faculty-intro.mp4');
        $hasFacultyVideo = (is_file(public_path('videos/faculty-intro.mp4'))
            && filesize(public_path('videos/faculty-intro.mp4')) > 0)
            || (bool) (getenv('VERCEL') ?: ($_ENV['VERCEL'] ?? false));

        return view('dashboard.index', compact(
            'user',
            'greeting',
            'totalEquipments',
            'availableEquipments',
            'availablePercentage',
            'activeLoansCount',
            'dueSoonCount',
            'tutorialsCount',
            'userLoans',
            'featuredEquipments',
            'categories',
            'officialLogos',
            'fsmLogoUrl',
            'facultyBanners',
            'facultyVideoUrl',
            'hasFacultyVideo'
        ));
    }

    /**
     * Resolve logo asset from public/images/logos/{baseName}.{png,jpg,jpeg,webp,svg}
     */
    private function resolveLogoAsset(string $baseName, ?string $fallbackRelative = null): ?string
    {
        foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
            $relPath = "images/logos/{$baseName}.{$ext}";
            if (is_file(public_path($relPath))) {
                return asset($relPath);
            }
        }

        return $fallbackRelative ? asset($fallbackRelative) : null;
    }

    /**
     * Discover FSM banner posters in public/images/banners/fsm-banner-*
     */
    private function resolveFacultyBanners(): array
    {
        $knownMeta = [
            'fsm-banner-1' => [
                'tag' => 'Portal Rasmi FSM UPSI',
                'title' => 'Faculty of Science and Mathematics — Nurturing Creative Minds',
                'subtitle' => 'Peneraju pendidikan dan penyelidikan kreatif dalam bidang Sains dan Matematik di UPSI.',
            ],
            'fsm-banner-2' => [
                'tag' => 'Hebahan & Aktiviti Fakulti',
                'title' => 'Santun JKPU 2026 — Warga Fakulti Sains & Matematik',
                'subtitle' => 'Program kebersamaan warga fakulti dan pengurusan universiti ke arah kecemerlangan akademik.',
            ],
        ];

        $bannerDir = public_path('images/banners');
        $matchedFiles = [];

        if (is_dir($bannerDir)) {
            foreach (scandir($bannerDir) as $file) {
                if (preg_match('/^fsm-banner-\d+\.(jpg|jpeg|png|webp)$/i', $file)) {
                    $matchedFiles[] = $file;
                }
            }
        }

        natsort($matchedFiles);
        $banners = [];

        foreach ($matchedFiles as $index => $file) {
            $base = pathinfo($file, PATHINFO_FILENAME);
            $meta = $knownMeta[$base] ?? [
                'tag' => 'Hebahan FSM UPSI',
                'title' => 'Aktiviti & Pengumuman Fakulti Sains dan Matematik',
                'subtitle' => 'Maklumat terkini program, bengkel, dan aktiviti makmal FSM UPSI.',
            ];

            $banners[] = [
                'image' => asset("images/banners/{$file}"),
                'filename' => $file,
                'tag' => $meta['tag'],
                'title' => $meta['title'],
                'subtitle' => $meta['subtitle'],
            ];
        }

        // Safe fallback to existing UPSI lab banners if folder is empty
        if (empty($banners)) {
            $banners = [
                [
                    'image' => asset('images/banners/upsi_lab_1.jpg'),
                    'filename' => 'upsi_lab_1.jpg',
                    'tag' => 'Makmal Fizik FSM UPSI',
                    'title' => 'Faculty of Science and Mathematics — Nurturing Creative Minds',
                    'subtitle' => 'Kemudahan makmal fizik dan penyelidikan moden UPSI.',
                ],
                [
                    'image' => asset('images/banners/upsi_lab_2.jpg'),
                    'filename' => 'upsi_lab_2.jpg',
                    'tag' => 'Aktiviti Fakulti',
                    'title' => 'Santun JKPU 2026',
                    'subtitle' => 'Hebahan aktiviti dan kolaborasi warga FSM UPSI.',
                ],
            ];
        }

        return $banners;
    }
}
