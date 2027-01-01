<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Tutorial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TutorialController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        $realImageIds = Equipment::realImageIds();

        $completeQuery = Equipment::query()
            ->where('is_available', true)
            ->whereNotNull('location')
            ->where('location', '!=', '')
            ->whereHas('tutorial', function ($q) {
                $q->whereNotNull('content_main_function')
                  ->whereNotNull('content_specifications')
                  ->whereNotNull('content_usage');
            });

        $selected = null;
        if (!empty($realImageIds)) {
            $selected = (clone $completeQuery)
                ->whereIn('id', $realImageIds)
                ->inRandomOrder()
                ->first();
        }

        // Fallback 1: mana-mana peralatan aktif yang mempunyai tutorial lengkap
        if (!$selected) {
            $selected = (clone $completeQuery)->inRandomOrder()->first();
        }

        // Fallback 2: peralatan aktif pertama atau rekod pertama dalam katalog
        if (!$selected) {
            $selected = Equipment::where('is_available', true)->orderBy('id')->first()
                ?? Equipment::orderBy('id')->first();
        }

        // Fallback selamat jika tiada sebarang rekod peralatan
        if (!$selected) {
            return redirect()->route('equipments.index')
                ->with('info', 'Tiada peralatan aktif ditemui buat masa ini.');
        }

        return redirect()->route('tutorials.show', $selected->id);
    }

    public function show(string $id): View
    {
        $id = trim($id);

        // 1. Resolve equipment directly by primary key ID, inventory code, or image path
        $equipment = Equipment::with(['category', 'tutorial', 'loans.user'])
            ->where('id', $id)
            ->orWhere('code', strtoupper($id))
            ->orWhere('code', $id)
            ->orWhere('image', 'like', "%/{$id}.%")
            ->first();

        // Fallback: match by computed slug attribute or equipment name
        if (!$equipment) {
            $equipment = Equipment::with(['category', 'tutorial', 'loans.user'])->get()->first(function ($item) use ($id) {
                return strtolower($item->slug) === strtolower($id)
                    || strtolower($item->name_en) === strtolower($id)
                    || strtolower($item->name_ms) === strtolower($id);
            });
        }

        if ($equipment) {
            $tutorial = $equipment->tutorial;

            // If tutorial record doesn't exist yet, generate default tutorial for this equipment
            if (!$tutorial) {
                $tutorial = Tutorial::firstOrCreate(
                    ['equipment_id' => $equipment->id],
                    [
                        'id' => $equipment->id,
                        'title' => 'Kenali fungsi ' . $equipment->name_ms,
                        'subtitle' => $equipment->name_en . ' (' . $equipment->code . ')',
                        'description' => $equipment->description ?? ($equipment->name_en . ' (' . $equipment->name_ms . ') disediakan di makmal fizik bagi tujuan eksperimen dan amali pelajar.'),
                        'content_main_function' => [
                            ['title' => 'Fungsi Utama Instrumen', 'desc' => 'Digunakan dalam amali dan penyelidikan makmal fizik berkejituan tinggi.'],
                            ['title' => 'Ketepatan & Penentukuran', 'desc' => $equipment->spec ?? 'Peralatan makmal standard sukatan FSM UPSI.'],
                            ['title' => 'Aplikasi Eksperimen Fizik', 'desc' => 'Menyokong penyelidikan dalam sukatan fizik, pemalar asas dan verifikasi hukum saintifik.'],
                        ],
                        'content_specifications' => [
                            ['label' => 'Kejituan / Ketepatan', 'value' => $equipment->spec ? 'Rujuk spesifikasi teknikal radas' : '±0.01 unit piawai amali'],
                            ['label' => 'Julat Pengukuran', 'value' => 'Skala amali piawai sukatan FSM UPSI'],
                            ['label' => 'Bahan Binaan', 'value' => 'Gred makmal tahan lasak & antistatik'],
                            ['label' => 'Piawaian Makmal', 'value' => 'Piawaian Makmal Fizik FSM UPSI'],
                        ],
                        'content_usage' => [
                            ['step' => 'Langkah 1: Semakan Kondisi & Kalibrasi Sifar', 'detail' => 'Periksa instrumen sebelum memulakan eksperimen bagi memastikan tiada kerosakan, bateri/kuasa stabil dan tiada ralat sifar.'],
                            ['step' => 'Langkah 2: Pengendalian Eksperimen & Sukatan', 'detail' => $equipment->usage_instructions ?? 'Kendalikan radas dengan cermat mengikut panduan pensyarah dan pastikan kedudukan mata berserenjang dengan skala.'],
                            ['step' => 'Langkah 3: Pembersihan, Penutupan & Pemulangan', 'detail' => 'Bersihkan radas selepas penggunaan, simpan aksesori dalam bekas asal dan pulangkan ke lokasi rak simpanan tepat pada waktunya.'],
                        ],
                        'image' => $equipment->image,
                        'read_duration' => '3 min baca',
                        'difficulty_level' => 'Sederhana',
                    ]
                );
            }
        } else {
            // 2. Fallback: Search directly by tutorial primary key
            $tutorial = Tutorial::with(['equipment.category'])->find($id);
            if (!$tutorial) {
                abort(404, 'Alatan atau panduan tidak dijumpai.');
            }
            $equipment = $tutorial->equipment ?? Equipment::with('category')->findOrFail($tutorial->equipment_id);
        }

        // 2 rekod pinjaman aktif bagi alatan semasa mengikut tarikh jangka hantar paling awal
        $upcomingReturns = $equipment->loans()
            ->whereIn('status', ['Approved', 'Overdue', 'Dipinjam', 'borrowed', 'active'])
            ->orderBy('return_date', 'asc')
            ->take(2)
            ->get();

        // Other related tutorials
        $relatedTutorials = Tutorial::with('equipment.category')
            ->where('id', '!=', $tutorial->id)
            ->take(3)
            ->get();

        return view('tutorials.show', compact('tutorial', 'equipment', 'relatedTutorials', 'upcomingReturns'));
    }
}
