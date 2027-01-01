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

        // Booking demand trend across learning weeks W1–W14 (gentle upward wavy placeholder data, ready for MySQL Railway query replacement)
        $rawWeeklyCounts = [1.2, 1.8, 1.6, 2.5, 2.3, 3.2, 3.0, 4.1, 3.8, 4.6, 4.4, 5.2, 5.6, 5.9];
        $bookingDemandChart = $this->buildBookingDemandSplineChart($rawWeeklyCounts, 640, 240, 26, 14, 14, 28);
        $bookingDemandChartMobile = $this->buildBookingDemandSplineChart($rawWeeklyCounts, 360, 215, 22, 10, 10, 26);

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
            'bookingDemandChart',
            'bookingDemandChartMobile',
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

    /**
     * Build smooth monotone cubic spline SVG paths & coordinates for W1–W14 booking demand chart.
     *
     * @param  array<int, int|float>  $weeklyValues
     * @return array<string, mixed>
     */
    private function buildBookingDemandSplineChart(
        array $weeklyValues,
        int $width = 560,
        int $height = 192,
        int $padLeft = 26,
        int $padRight = 14,
        int $padTop = 14,
        int $padBottom = 28
    ): array
    {
        $values = array_values($weeklyValues);
        $count = count($values);
        $maxY = 6;

        $plotWidth = $width - $padLeft - $padRight;
        $plotHeight = $height - $padTop - $padBottom;
        $baseY = $padTop + $plotHeight;

        $points = [];
        for ($i = 0; $i < $count; $i++) {
            $val = max(0, min($maxY, (float) $values[$i]));
            $x = $count > 1 ? $padLeft + ($i / ($count - 1)) * $plotWidth : $padLeft;
            $y = $baseY - ($val / $maxY) * $plotHeight;
            $points[] = [
                'week' => 'W' . ($i + 1),
                'value' => $values[$i],
                'x' => round($x, 2),
                'y' => round($y, 2),
            ];
        }

        // Fritsch–Carlson monotone cubic spline tangents (smooth without overshoot)
        $dx = [];
        $slopes = [];
        for ($i = 0; $i < $count - 1; $i++) {
            $dx[$i] = $points[$i + 1]['x'] - $points[$i]['x'];
            $slopes[$i] = ($points[$i + 1]['y'] - $points[$i]['y']) / ($dx[$i] ?: 1);
        }

        $tangents = array_fill(0, $count, 0.0);
        if ($count >= 2) {
            $tangents[0] = $slopes[0];
            $tangents[$count - 1] = $slopes[$count - 2];
            for ($i = 1; $i < $count - 1; $i++) {
                if ($slopes[$i - 1] * $slopes[$i] <= 0) {
                    $tangents[$i] = 0.0;
                } else {
                    $tangents[$i] = ($slopes[$i - 1] + $slopes[$i]) / 2.0;
                }
            }
            for ($i = 0; $i < $count - 1; $i++) {
                if (abs($slopes[$i]) < 1e-6) {
                    $tangents[$i] = 0.0;
                    $tangents[$i + 1] = 0.0;
                } else {
                    $alpha = $tangents[$i] / $slopes[$i];
                    $beta = $tangents[$i + 1] / $slopes[$i];
                    $hypot = hypot($alpha, $beta);
                    if ($hypot > 3.0) {
                        $scale = 3.0 / $hypot;
                        $tangents[$i] = $scale * $alpha * $slopes[$i];
                        $tangents[$i + 1] = $scale * $beta * $slopes[$i];
                    }
                }
            }
        }

        $linePath = '';
        if ($count > 0) {
            $linePath = sprintf('M %.2f %.2f', $points[0]['x'], $points[0]['y']);
            for ($i = 0; $i < $count - 1; $i++) {
                $h = $dx[$i];
                $cp1x = $points[$i]['x'] + $h / 3.0;
                $cp1y = $points[$i]['y'] + $tangents[$i] * $h / 3.0;
                $cp2x = $points[$i + 1]['x'] - $h / 3.0;
                $cp2y = $points[$i + 1]['y'] - $tangents[$i + 1] * $h / 3.0;
                $linePath .= sprintf(
                    ' C %.2f %.2f, %.2f %.2f, %.2f %.2f',
                    $cp1x,
                    $cp1y,
                    $cp2x,
                    $cp2y,
                    $points[$i + 1]['x'],
                    $points[$i + 1]['y']
                );
            }
        }

        $firstX = $points[0]['x'] ?? $padLeft;
        $lastX = $points[$count - 1]['x'] ?? ($padLeft + $plotWidth);
        $areaPath = $linePath !== ''
            ? sprintf('%s L %.2f %.2f L %.2f %.2f Z', $linePath, $lastX, $baseY, $firstX, $baseY)
            : '';

        $yTicks = [];
        for ($tick = 1; $tick <= $maxY; $tick++) {
            $yTicks[] = [
                'value' => $tick,
                'y' => round($baseY - ($tick / $maxY) * $plotHeight, 2),
            ];
        }

        $minVal = !empty($values) ? min($values) : 0;
        $lowestWeeks = [];
        foreach ($points as $pt) {
            if ($pt['value'] == $minVal) {
                $lowestWeeks[] = $pt['week'];
            }
        }
        $lowestSummary = count($lowestWeeks) > 1
            ? $lowestWeeks[0] . ' – ' . end($lowestWeeks)
            : ($lowestWeeks[0] ?? 'W1');

        return [
            'width' => $width,
            'height' => $height,
            'padLeft' => $padLeft,
            'padRight' => $padRight,
            'baseY' => $baseY,
            'points' => $points,
            'yTicks' => $yTicks,
            'linePath' => $linePath,
            'areaPath' => $areaPath,
            'minValue' => $minVal,
            'lowestSummary' => $lowestSummary,
        ];
    }
}
