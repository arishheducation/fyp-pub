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

        $activeStatuses = ['Approved', 'pending_return', 'Aktif'];
        $studentLoansBase = Loan::where('user_id', $user->id);

        $activeCount = (clone $studentLoansBase)->whereIn('status', $activeStatuses)->count();
        $dueSoonCount = (clone $studentLoansBase)
            ->whereIn('status', ['Approved', 'Aktif'])
            ->where('return_date', '<=', Carbon::now()->addDays(2))
            ->count();
        $pendingCount = (clone $studentLoansBase)->where('status', 'Pending')->count();
        $returnedCount = (clone $studentLoansBase)->where('status', 'Returned')->count();
        $overdueCount = (clone $studentLoansBase)->where('status', 'Overdue')->count();

        $activeLoansCount = $activeCount;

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
            'activeCount',
            'activeLoansCount',
            'dueSoonCount',
            'pendingCount',
            'returnedCount',
            'overdueCount',
            'tutorialsCount',
            'userLoans',
            'featuredEquipments',
            'categories',
            'officialLogos',
            'fsmLogoUrl',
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
}
