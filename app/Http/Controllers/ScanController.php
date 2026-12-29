<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function index(): View
    {
        $sampleEquipments = Equipment::with('category')->take(6)->get();

        return view('scan.index', compact('sampleEquipments'));
    }

    public function searchByCode(Request $request): RedirectResponse
    {
        $request->validate([
            'inventory_code' => ['required', 'string', 'max:255'],
        ]);

        $rawInput = trim($request->input('inventory_code'));

        // Handle URL format: extract the last path segment (ID, code, or slug)
        if (filter_var($rawInput, FILTER_VALIDATE_URL) || str_contains($rawInput, '/')) {
            $path = parse_url($rawInput, PHP_URL_PATH) ?? $rawInput;
            $segments = array_values(array_filter(explode('/', $path)));
            $identifier = end($segments) ?: $rawInput;
        } else {
            $identifier = $rawInput;
        }

        $identifier = trim($identifier);

        // Find equipment by ID, code, or image filename
        $equipment = Equipment::with('tutorial')
            ->where('id', $identifier)
            ->orWhere('code', strtoupper($identifier))
            ->orWhere('code', $identifier)
            ->orWhere('image', 'like', "%/{$identifier}.%")
            ->first();

        // Fallback: match by computed slug attribute or name
        if (!$equipment) {
            $equipment = Equipment::with('tutorial')->get()->first(function ($item) use ($identifier) {
                return strtolower($item->slug) === strtolower($identifier)
                    || strtolower($item->name_en) === strtolower($identifier)
                    || strtolower($item->name_ms) === strtolower($identifier);
            });
        }

        if (!$equipment) {
            return back()->with('error', "ID Inventori atau pautan '{$rawInput}' tidak dijumpai dalam sistem makmal.");
        }

        // Direct redirection to Sudut Ilmu as required
        return redirect()->route('tutorials.show', $equipment->id)
            ->with('success', "Kod QR alatan {$equipment->code} ({$equipment->name_ms}) berjaya dikesan!");
    }
}
