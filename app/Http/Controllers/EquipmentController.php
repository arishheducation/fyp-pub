<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $categorySlug = $request->query('category', 'semua');
        $status = $request->query('status');
        $sort = $request->query('sort', 'relevan');

        $query = Equipment::with(['category', 'tutorial', 'loans']);

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_ms', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($categorySlug && $categorySlug !== 'semua') {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Status filter
        if ($status && $status !== 'all') {
            if ($status === 'Available') {
                $query->where('status', 'Available')->where('is_available', true);
            } elseif ($status === 'Not Available') {
                $query->where(function ($q) {
                    $q->where('status', 'Not Available')->orWhere('is_available', false);
                });
            }
        }

        // Sorting
        switch ($sort) {
            case 'name_asc':
                $query->orderBy('name_en', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name_en', 'desc');
                break;
            case 'code_asc':
                $query->orderBy('code', 'asc');
                break;
            case 'relevan':
            default:
                $realImageIds = Equipment::realImageIds();
                if (!empty($realImageIds)) {
                    $idList = implode(',', array_map('intval', $realImageIds));
                    $query->orderByRaw("CASE WHEN id IN ({$idList}) THEN 1 ELSE 2 END");
                }
                if (empty($search)) {
                    $query->orderByRaw("CASE
                        WHEN LOWER(name_en) = 'ammeter' THEN 1
                        WHEN LOWER(name_en) = 'voltmeter' THEN 2
                        WHEN LOWER(name_en) = 'function generator' THEN 3
                        ELSE 4
                    END");
                }
                $query->orderByRaw("CASE WHEN status = 'Available' AND is_available = 1 THEN 1 ELSE 2 END")
                      ->orderBy('id', 'asc');
                break;
        }

        // Hadkan kepada 9 alatan per halaman supaya skrol penuh kemas di telefon (1 lajur) & desktop (3x3)
        $equipments = $query->paginate(9)->withQueryString();
        $categories = Category::withCount('equipments')->get();
        $totalCount = Equipment::count();

        return view('equipments.index', compact(
            'equipments',
            'categories',
            'categorySlug',
            'search',
            'status',
            'sort',
            'totalCount'
        ));
    }

    public function show(string $id): View
    {
        // Allow querying by ID or by code (e.g. PHY-1001)
        $equipment = Equipment::with(['category', 'tutorial', 'loans.user'])
            ->where('id', $id)
            ->orWhere('code', $id)
            ->firstOrFail();

        return view('equipments.show', compact('equipment'));
    }
}
