<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminQrCodeController extends Controller
{
    /**
     * Paparan utama Pusat Kod QR (QR Code Generator & Management)
     */
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $categoryId = $request->query('category_id');

        $query = Equipment::with(['category', 'tutorial']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_ms', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }

        $equipments = $query->orderBy('code', 'asc')->get();
        $categories = Category::withCount('equipments')->get();
        $totalCount = Equipment::count();

        return view('admin.qrcode.index', compact(
            'equipments',
            'categories',
            'totalCount',
            'search',
            'categoryId'
        ));
    }

    /**
     * Paparan susunan cetakan A4 (Sticker Grid Layout) untuk semua atau alatan yang dipilih
     */
    public function printAll(Request $request): View
    {
        $search = $request->query('q');
        $categoryId = $request->query('category_id');
        $singleId = $request->query('id');

        $query = Equipment::with(['category', 'tutorial']);

        if ($singleId) {
            $query->where('id', $singleId);
        } else {
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name_en', 'like', "%{$search}%")
                      ->orWhere('name_ms', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            }

            if ($categoryId && $categoryId !== 'all') {
                $query->where('category_id', $categoryId);
            }
        }

        $equipments = $query->orderBy('code', 'asc')->get();

        return view('admin.qrcode.print', compact('equipments', 'singleId'));
    }
}

