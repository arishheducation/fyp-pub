<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminInventoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $categoryId = $request->query('category_id');
        $status = $request->query('status');

        $query = Equipment::with(['category', 'loans']);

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

        if ($status && $status !== 'all') {
            if ($status === 'Available') {
                $query->where('status', 'Available')->where('is_available', true);
            } elseif ($status === 'Not Available') {
                $query->where(function ($q) {
                    $q->where('status', 'Not Available')->orWhere('is_available', false);
                });
            } else {
                $query->where('status', $status);
            }
        }

        $equipments = $query->orderBy('code', 'asc')->get();
        $categories = Category::withCount('equipments')->get();

        $totalCount = Equipment::count();
        $availableCount = Equipment::where('status', 'Available')->where('is_available', true)->count();
        $notAvailableCount = Equipment::where(function ($q) {
            $q->where('status', 'Not Available')->orWhere('is_available', false);
        })->count();

        return view('admin.inventory.index', compact(
            'equipments',
            'categories',
            'totalCount',
            'availableCount',
            'notAvailableCount',
            'search',
            'categoryId',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:equipments,code'],
            'name_en' => ['required', 'string', 'max:255'],
            'name_ms' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'total_quantity' => ['nullable', 'integer', 'min:1'],
            'stock_quantity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:Available,Not Available,Ada Stok,Penyelenggaraan'],
            'location' => ['required', 'string', 'max:255'],
            'spec' => ['nullable', 'string'],
            'usage_instructions' => ['nullable', 'string'],
            'tutorial_link' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $qty = $validated['total_quantity'] ?? $validated['stock_quantity'] ?? 10;
        $status = in_array($validated['status'], ['Available', 'Ada Stok']) ? 'Available' : 'Not Available';
        $isAvailable = ($status === 'Available');

        $imagePath = '/images/equipments/micrometer.jpg'; // default fallback

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/equipments'), $fileName);
            $imagePath = '/images/equipments/' . $fileName;
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }

        Equipment::create([
            'code' => strtoupper($validated['code']),
            'name_en' => $validated['name_en'],
            'name_ms' => $validated['name_ms'],
            'category_id' => $validated['category_id'],
            'total_quantity' => $qty,
            'stock_quantity' => $qty,
            'is_available' => $isAvailable,
            'status' => $status,
            'location' => $validated['location'],
            'spec' => $validated['spec'],
            'usage_instructions' => $validated['usage_instructions'],
            'tutorial_link' => $validated['tutorial_link'],
            'image' => $imagePath,
            'reading_time' => '2 min baca',
        ]);

        return back()->with('success', "Alatan makmal baharu ({$validated['name_en']}) berjaya didaftarkan ke inventori!");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);

        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'name_ms' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'total_quantity' => ['nullable', 'integer', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:Available,Not Available,Ada Stok,Penyelenggaraan'],
            'location' => ['required', 'string', 'max:255'],
            'spec' => ['nullable', 'string'],
            'usage_instructions' => ['nullable', 'string'],
            'tutorial_link' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $qty = $validated['total_quantity'] ?? $validated['stock_quantity'] ?? $equipment->total_quantity ?? 1;
        $status = in_array($validated['status'], ['Available', 'Ada Stok']) ? 'Available' : 'Not Available';
        $isAvailable = ($status === 'Available');

        $data = [
            'name_en' => $validated['name_en'],
            'name_ms' => $validated['name_ms'],
            'category_id' => $validated['category_id'],
            'total_quantity' => $qty,
            'stock_quantity' => $qty,
            'is_available' => $isAvailable,
            'status' => $status,
            'location' => $validated['location'],
            'spec' => $validated['spec'],
            'usage_instructions' => $validated['usage_instructions'],
            'tutorial_link' => $validated['tutorial_link'],
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/equipments'), $fileName);
            $data['image'] = '/images/equipments/' . $fileName;
        }

        $equipment->update($data);

        return back()->with('success', "Maklumat alatan {$equipment->code} telah berjaya dikemas kini.");
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);
        $newStatus = ($equipment->status === 'Available' && $equipment->is_available) ? 'Not Available' : 'Available';
        $equipment->status = $newStatus;
        $equipment->is_available = ($newStatus === 'Available');
        $equipment->save();

        $statusLabel = $newStatus === 'Available' ? 'Available (Sedia Dipinjam)' : 'Not Available (Disekat/Penyelenggaraan)';
        return back()->with('success', "Status alatan {$equipment->code} berjaya diubah kepada {$statusLabel}.");
    }

    public function setStatus(Request $request, int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);
        $status = $request->input('status') === 'Not Available' ? 'Not Available' : 'Available';
        $equipment->status = $status;
        $equipment->is_available = ($status === 'Available');
        $equipment->save();

        $statusLabel = $status === 'Available' ? 'Available (Sedia Dipinjam)' : 'Not Available (Disekat/Penyelenggaraan)';
        return back()->with('success', "Status alatan {$equipment->code} telah ditetapkan kepada {$statusLabel}.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);
        $name = $equipment->name_en;
        $code = $equipment->code;

        $equipment->delete();

        return back()->with('info', "Alatan makmal {$name} ({$code}) telah dipadamkan daripada inventori.");
    }
}
