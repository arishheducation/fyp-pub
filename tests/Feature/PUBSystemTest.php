<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Tests\TestCase;

class PUBSystemTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;

    public function test_login_page_renders_with_demo_cards(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sistem Pengurusan');
        $response->assertSee('Makmal Fizik');
        $response->assertSee('logo_upsi.png');
        $response->assertSee('MAKMAL FIZIK FSM UPSI');
        $response->assertSee('BELAJAR');
        $response->assertSee('PINJAM');
        $response->assertSee('TEROKA');
        $response->assertSee('upsi_lab_1.jpg');
        $response->assertSee('upsi_lab_2.jpg');
        $response->assertSee('upsi_lab_3.jpg');
        $response->assertSee('Nombor Matrik');
        $student = User::where('role', 'student')->first();
        $response->assertSee('D20231106469');
        $response->assertSee('Kata Laluan');
        $response->assertSee('AKAUN DEMO');
        $response->assertSee(trim($student->username));
        $response->assertSee('admin / 1');
        $response->assertSee('D20231008721 / 1');
        $response->assertSee('D20241003662 / 1');
        $response->assertSee('D20241012345 / 1');
        $response->assertSee('Dr. Haslinda');
        $response->assertSee('Muhammad Adam');
        $response->assertSee('Siti Hajar');
        $response->assertSee('Muhammad Arif');
        $response->assertSee('Skor 85');
        $response->assertSee('Skor 65');
        $response->assertSee('Skor 100');
    }

    public function test_student_login_redirects_to_student_dashboard(): void
    {
        $student = User::where('role', 'student')->first();
        $response = $this->post('/login', [
            'username' => trim($student->username),
            'password' => '1',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => '1',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
    }

    public function test_student_cannot_access_admin_console(): void
    {
        $student = User::where('role', 'student')->first();
        $response = $this->actingAs($student)->get('/admin/dashboard');
        $response->assertRedirect('/dashboard');
    }

    public function test_admin_can_access_all_admin_routes(): void
    {
        $admin = User::where('username', 'admin')->first();

        // 1. Admin Dashboard
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Pentadbir');
        $response->assertSee('Perlu perhatian anda');
        $response->assertSee('text-4xl font-black text-slate-900', false);
        $response->assertSee('Aliran makmal');

        // 2. Pengesahan Pinjaman
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::first();
        Loan::firstOrCreate(
            ['user_id' => $student->id, 'status' => 'Pending'],
            [
                'equipment_id' => $equipment->id,
                'quantity' => 1,
                'loan_date' => now()->format('Y-m-d'),
                'return_date' => now()->addDays(3)->format('Y-m-d'),
                'purpose' => 'Amali Fizik',
            ]
        );

        $response = $this->actingAs($admin)->get('/admin/pengesahan');
        $response->assertStatus(200);
        $response->assertSee('Pengesahan Pinjaman');
        $response->assertSee('Luluskan');
        $response->assertSee('Tolak');

        // 3. Rekod Pelajar
        $response = $this->actingAs($admin)->get('/admin/rekod-pelajar');
        $response->assertStatus(200);
        $response->assertSee('Rekod Pelajar');
        $response->assertSee('Kredit Skor');

        // 4. Inventori
        $response = $this->actingAs($admin)->get('/admin/inventori');
        $response->assertStatus(200);
        $response->assertSee('Pengurusan Inventori & Stok', false);
        $response->assertSee('Tambah Alatan Baharu');
        $response->assertSee('Available');
    }

    public function test_inventory_displays_ratio_and_availability_badges(): void
    {
        $admin = User::where('username', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/inventori');
        
        $response->assertStatus(200);
        $response->assertSee('Available');
        $response->assertSee('Not Available');
        $response->assertSee('unit');
    }

    public function test_admin_can_toggle_equipment_availability(): void
    {
        $admin = User::where('username', 'admin')->first();
        $equipment = Equipment::where('code', 'PHY-1001')->first();
        $this->assertEquals('Available', $equipment->status);

        // Toggle to Not Available
        $response = $this->actingAs($admin)
            ->from('/admin/inventori')
            ->post("/admin/inventori/{$equipment->id}/toggle-status");
        $response->assertRedirect('/admin/inventori');
        $response->assertSessionHas('success');

        $equipment->refresh();
        $this->assertEquals('Not Available', $equipment->status);
        $this->assertFalse((bool)$equipment->is_available);

        // Toggle back to Available
        $response = $this->actingAs($admin)
            ->from('/admin/inventori')
            ->post("/admin/inventori/{$equipment->id}/toggle-status");
        $response->assertRedirect('/admin/inventori');
        $response->assertSessionHas('success');

        $equipment->refresh();
        $this->assertEquals('Available', $equipment->status);
        $this->assertTrue((bool)$equipment->is_available);
    }

    public function test_student_cannot_borrow_not_available_equipment(): void
    {
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Not Available')->first();
        $this->assertNotNull($equipment);

        $response = $this->actingAs($student)
            ->from("/equipments/{$equipment->id}")
            ->post('/pinjaman', [
                'equipment_id' => $equipment->id,
                'quantity' => 1,
                'loan_date' => now()->format('Y-m-d'),
                'return_date' => now()->addDays(2)->format('Y-m-d'),
                'purpose' => 'Ujian Amali',
            ]);

        $response->assertRedirect("/equipments/{$equipment->id}");
        $response->assertSessionHas('error');
    }

    public function test_sudut_ilmu_shows_unified_details_and_pinjam_sekarang_button(): void
    {
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Available')->first();
        $response = $this->actingAs($student)->get('/sudut-ilmu/' . $equipment->id);
        
        $response->assertStatus(200);
        $content = $response->getContent();

        // 1. Exactly 1 "Pinjam Sekarang" button on the page
        $this->assertEquals(1, substr_count($content, 'Pinjam Sekarang'), "Halaman sepatutnya hanya mempunyai 1 butang 'Pinjam Sekarang'.");
        
        // 2. Horizontal Tab Names
        $response->assertSee('FUNGSI');
        $response->assertSee('SPESIFIKASI');
        $response->assertSee('PROSEDUR PENGGUNAAN & LANGKAH KESELAMATAN', false);

        // 3. Removed 'Semua Panduan'
        $response->assertDontSee('Semua Panduan');
    }

    public function test_admin_can_approve_loan_without_database_error_and_decreases_available_quantity(): void
    {
        $admin = User::where('username', 'admin')->first();
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Available')->first();
        
        $initialAvailable = $equipment->available_quantity;

        // Create a pending loan
        $loan = Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'loan_date' => now()->format('Y-m-d'),
            'return_date' => now()->addDays(3)->format('Y-m-d'),
            'status' => 'Pending',
            'purpose' => 'Ujian Kelulusan Pinjaman',
        ]);

        // Admin approves via PATCH
        $response = $this->actingAs($admin)
            ->from('/admin/pengesahan')
            ->patch("/admin/pengesahan/{$loan->id}/lulus");

        $response->assertRedirect('/admin/pengesahan');
        $response->assertSessionHas('success');

        $loan->refresh();
        $this->assertEquals('Approved', $loan->status);
        $this->assertEquals($admin->id, $loan->approved_by);

        $equipment->refresh();
        $this->assertEquals($initialAvailable - 1, $equipment->available_quantity);
    }

    public function test_admin_inventory_status_segmented_toggle(): void
    {
        $admin = User::where('username', 'admin')->first();
        $equipment = Equipment::first();

        // Set to Not Available
        $response = $this->actingAs($admin)
            ->from('/admin/inventori')
            ->post("/admin/inventori/{$equipment->id}/status", [
                'status' => 'Not Available'
            ]);
        $response->assertRedirect('/admin/inventori');
        $equipment->refresh();
        $this->assertEquals('Not Available', $equipment->status);

        // Set back to Available
        $response = $this->actingAs($admin)
            ->from('/admin/inventori')
            ->post("/admin/inventori/{$equipment->id}/status", [
                'status' => 'Available'
            ]);
        $response->assertRedirect('/admin/inventori');
        $equipment->refresh();
        $this->assertEquals('Available', $equipment->status);

        // Check index view has 'STATUS' column title in table header
        $view = $this->actingAs($admin)->get('/admin/inventori');
        $view->assertStatus(200);
        $view->assertSee('>STATUS<', false);
    }

    public function test_student_dashboard_has_no_overlapping_action_buttons(): void
    {
        $student = User::where('role', 'student')->first();
        $response = $this->actingAs($student)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertSee($student->name);
        // Check greeting header does not have "+ Mohon Pinjaman"
        $response->assertDontSee('+ Mohon Pinjaman');
    }

    public function test_cari_alat_cards_have_belajar_button_linking_to_sudut_ilmu(): void
    {
        $student = User::where('role', 'student')->first();
        $response = $this->actingAs($student)->get('/cari-alat');
        
        $response->assertStatus(200);
        $response->assertSee('Belajar &gt;', false);
        $response->assertDontSee('Pinjam / Butiran');

        // Verify 6 items per page limit (3 cols x 2 rows on desktop), mobile full-card layout, horizontal category pills, and safe overlays
        $this->assertCount(6, $response->viewData('equipments'));
        $response->assertDontSee('Gelongsor:');
        $response->assertDontSee('type="range"', false);
        $response->assertSee('Navigasi Halaman');
        $response->assertSee('grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5', false);
        $response->assertSee('lg:h-52 xl:h-56', false);
        $response->assertSee('lg:object-contain', false);
        $response->assertSee('flex-nowrap', false);
        $response->assertSee('whitespace-nowrap', false);
        $response->assertSee('hidden pointer-events-none', false);
        $response->assertDontSee('Akaun Demo Cepat');
        $response->assertDontSee('Pentadbir (admin / 1)');
        $response->assertDontSee('Terokai dan semak ketersediaan peralatan makmal fizik.');
        $response->assertDontSee('<h1', false);

        // Check page 2 navigation
        $responsePage2 = $this->actingAs($student)->get('/cari-alat?page=2');
        $responsePage2->assertStatus(200);
        $this->assertCount(6, $responsePage2->viewData('equipments'));
    }

    public function test_cari_alat_default_relevan_prioritizes_ammeter_voltmeter_function_generator_first(): void
    {
        $student = User::where('role', 'student')->first();

        // 1. Default "Paling relevan" order puts Ammeter, Voltmeter, Function Generator in positions 1, 2, 3
        $response = $this->actingAs($student)->get('/cari-alat');
        $response->assertStatus(200);

        $equipments = $response->viewData('equipments');
        $names = $equipments->pluck('name_en')->values()->all();

        $this->assertEquals('Ammeter', $names[0]);
        $this->assertEquals('Voltmeter', $names[1]);
        $this->assertEquals('Function Generator', $names[2]);
        $this->assertEquals('Micrometer Screw Gauge', $names[3]);

        // 2. Other sort modes remain unaffected
        $resNameAsc = $this->actingAs($student)->get('/cari-alat?sort=name_asc');
        $resNameAsc->assertStatus(200);
        $ascNames = $resNameAsc->viewData('equipments')->pluck('name_en')->values()->all();
        $sortedAsc = $ascNames;
        sort($sortedAsc, SORT_STRING | SORT_FLAG_CASE);
        $this->assertEquals($sortedAsc, $ascNames);

        $resCodeAsc = $this->actingAs($student)->get('/cari-alat?sort=code_asc');
        $resCodeAsc->assertStatus(200);
        $codeNames = $resCodeAsc->viewData('equipments')->pluck('code')->values()->all();
        $this->assertEquals('PHY-1001', $codeNames[0]);
    }

    public function test_cari_alat_prioritizes_real_images_on_front_pages_and_placeholders_on_back_pages(): void
    {
        $student = User::where('role', 'student')->first();

        // Pages 1..4 (24 items with paginate(6)) must ALL have real equipment photos
        for ($page = 1; $page <= 4; $page++) {
            $res = $this->actingAs($student)->get("/cari-alat?page={$page}");
            $res->assertStatus(200);
            foreach ($res->viewData('equipments') as $item) {
                $this->assertTrue($item->hasRealImage(), "Expected real image on page {$page} for {$item->name_en} ({$item->image})");
            }
        }

        // Last page (page 7 with 41 items at 6/page) must contain only placeholder-template items
        $resLast = $this->actingAs($student)->get('/cari-alat?page=7');
        $resLast->assertStatus(200);
        foreach ($resLast->viewData('equipments') as $item) {
            $this->assertFalse($item->hasRealImage(), "Expected placeholder item on last page, got real image {$item->name_en}");
        }

        // Direct search still finds placeholder items cleanly
        $searchRes = $this->actingAs($student)->get('/cari-alat?q=Calorimeter');
        $searchRes->assertStatus(200);
        $searchRes->assertSee('Calorimeter');
    }

    public function test_sejarah_pinjam_renders_circular_credit_score_badge(): void
    {
        $student = User::where('role', 'student')->first();
        $response = $this->actingAs($student)->get('/sejarah-pinjam');
        
        $response->assertStatus(200);
        $response->assertSee('Status Kedisiplinan Pelajar');
        $response->assertSee('circle');
    }

    public function test_fifty_equipments_seeded(): void
    {
        $count = Equipment::count();
        $this->assertGreaterThanOrEqual(41, $count);

        // Verify bilingual names format
        $micrometer = Equipment::where('code', 'PHY-1001')->first();
        $this->assertNotNull($micrometer);
        $this->assertEquals('Micrometer Screw Gauge', $micrometer->name_en);
        $this->assertEquals('Tolok Skru Mikrometer', $micrometer->name_ms);
    }

    public function test_login_page_renders_officer_help_modal_and_trigger(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Hubungi penyelaras makmal');
        $response->assertSee('Encik Noor Mazlan Bin Mohamed');
        $response->assertSee('Penolong Pegawai Sains C5');
        $response->assertSee('Fakulti Sains Dan Matematik');
        $response->assertSee('noormazlan@upsi.edu.my');
        $response->assertSee('015 - 4879 7311');
    }

    public function test_authenticated_layout_renders_updated_officer_support_modal(): void
    {
        $student = User::where('role', 'student')->first();
        $response = $this->actingAs($student)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Pusat Sokongan Makmal Fizik');
        $response->assertSee('Pegawai Makmal Bertugas:');
        $response->assertSee('Encik Noor Mazlan Bin Mohamed');
        $response->assertSee('Penolong Pegawai Sains C5');
        $response->assertSee('Fakulti Sains Dan Matematik');
        $response->assertSee('noormazlan@upsi.edu.my');
        $response->assertSee('015-4879 7311');
        $response->assertSee('Waktu Operasi Makmal:');
    }

    public function test_loan_modal_renders_purpose_dropdown_with_upsi_physics_courses_and_submits_successfully(): void
    {
        $student = User::where('role', 'student')->first();
        $student->update(['credit_score' => 100]);
        $equipment = Equipment::where('status', 'Available')->where('stock_quantity', '>', 0)->first();
        $this->assertNotNull($equipment);

        // Check dropdown renders on equipments show
        $response = $this->actingAs($student)->get("/alat/{$equipment->id}");
        $response->assertStatus(200);
        $response->assertSee('Tujuan Pinjaman');
        $response->assertSee('name="purpose"', false);
        $response->assertSee('-- Pilih Tujuan Pinjaman --');
        $response->assertSee('Eksperimen dalam makmal');
        $response->assertSee('Eksperimen diluar makmal (Nyatakan tempat di Catatan Tambahan)');
        $response->assertSee('Projek Tahun Akhir (FYP)');
        $response->assertSee('Penyelidikan Pascasiswazah / Pensyarah');
        $response->assertSee('Latihan Mengajar / Demonstrasi Pengajaran');
        $response->assertSee('Lain-lain (Nyatakan di Catatan Tambahan)');

        // Check dropdown renders on sudut-ilmu show
        $responseTutorial = $this->actingAs($student)->get("/sudut-ilmu/{$equipment->id}");
        $responseTutorial->assertStatus(200);
        $responseTutorial->assertSee('Tujuan Pinjaman');
        $responseTutorial->assertSee('name="purpose"', false);
        $responseTutorial->assertSee('-- Pilih Tujuan Pinjaman --');

        // Test form submission with one of the purpose options
        $chosenPurpose = 'Eksperimen dalam makmal';
        $submitResponse = $this->actingAs($student)->post('/pinjaman', [
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'loan_date' => now()->format('Y-m-d'),
            'return_date' => now()->addDays(2)->format('Y-m-d'),
            'purpose' => $chosenPurpose,
            'notes' => 'Keperluan amali mekanik minggu ke-3',
        ]);

        $submitResponse->assertRedirect('/sejarah-pinjam');
        $this->assertDatabaseHas('loans', [
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'purpose' => $chosenPurpose,
            'status' => 'Pending',
        ]);
    }

    public function test_sudut_ilmu_shows_upcoming_return_dates_for_active_loans(): void
    {
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Available')
            ->where('stock_quantity', '>', 2)
            ->whereDoesntHave('loans', function ($q) {
                $q->whereIn('status', ['Approved', 'Overdue']);
            })
            ->first();
        $this->assertNotNull($equipment);

        // When no active loans, fallback text is displayed
        $response = $this->actingAs($student)->get("/sudut-ilmu/{$equipment->id}");
        $response->assertStatus(200);
        $response->assertSee('Jangka Pulang Terdekat:');
        $response->assertSee('Tiada giliran menunggu');

        // Create 2 active loans with specific return dates
        Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'Approved',
            'loan_date' => now()->format('Y-m-d'),
            'return_date' => '2026-10-24',
            'purpose' => 'Amali Fizik 1',
        ]);

        Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'Approved',
            'loan_date' => now()->format('Y-m-d'),
            'return_date' => '2026-10-26',
            'purpose' => 'Amali Fizik 2',
        ]);

        // Clear query cache/reload
        $equipment->refresh();
        $responseWithLoans = $this->actingAs($student)->get("/sudut-ilmu/{$equipment->id}");
        $responseWithLoans->assertStatus(200);
        $responseWithLoans->assertSee('Jangka Pulang Terdekat:');
        $responseWithLoans->assertSee('Tarikh 1:');
        $responseWithLoans->assertSee('24/10/2026');
        $responseWithLoans->assertSee('Tarikh 2:');
        $responseWithLoans->assertSee('26/10/2026');
        
        // Single Pinjam Sekarang button must still be preserved
        $content = $responseWithLoans->getContent();
        $this->assertEquals(1, substr_count($content, 'Pinjam Sekarang'));
    }

    public function test_student_return_request_sets_status_to_pending_return_with_physical_notice(): void
    {
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Available')->first();

        // Create an approved active loan
        $loan = Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'Approved',
            'loan_date' => now()->format('Y-m-d'),
            'return_date' => now()->addDays(2)->format('Y-m-d'),
            'purpose' => 'Ujian Pemulangan',
        ]);

        // Student triggers return
        $response = $this->actingAs($student)
            ->from('/sejarah-pinjam')
            ->post("/pinjaman/{$loan->id}/pulang");

        $response->assertRedirect('/sejarah-pinjam');
        $response->assertSessionHas('info');

        $loan->refresh();
        $this->assertEquals('pending_return', $loan->status);

        // Check view displays physical handover notice
        $viewResponse = $this->actingAs($student)->get('/sejarah-pinjam');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Menunggu Pengesahan');
        $viewResponse->assertSee('Sila serahkan alatan fizikal di kaunter makmal');
    }

    public function test_admin_verify_return_in_good_condition_restores_stock_without_penalty(): void
    {
        $admin = User::where('username', 'admin')->first();
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Available')->first();

        $student->update(['credit_score' => 100]);
        $initialAvailable = $equipment->available_quantity;

        // Create pending_return loan
        $loan = Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'pending_return',
            'loan_date' => now()->format('Y-m-d'),
            'return_date' => now()->addDays(1)->format('Y-m-d'),
            'purpose' => 'Ujian Pemulangan Baik',
        ]);

        // Available quantity is initially decremented because pending_return is considered active
        $equipment->refresh();
        $this->assertEquals($initialAvailable - 1, $equipment->available_quantity);

        // Admin verifies return with good condition and 0 penalty
        $response = $this->actingAs($admin)
            ->from('/admin/pengesahan')
            ->post("/admin/pengesahan/{$loan->id}/sahkan-pulang", [
                'condition' => 'Dalam keadaan baik & berfungsi',
                'penalty_points' => 0,
                'notes' => 'Peralatan dipulangkan lengkap dan bersih.',
            ]);

        $response->assertRedirect('/admin/pengesahan');
        $response->assertSessionHas('success');

        $loan->refresh();
        $this->assertEquals('Returned', $loan->status);
        $this->assertEquals('Dalam keadaan baik & berfungsi', $loan->return_condition);
        $this->assertEquals(0, $loan->penalty_points);
        $this->assertNotNull($loan->actual_return_date);

        // Student credit score remains 100
        $student->refresh();
        $this->assertEquals(100, $student->credit_score);

        // Equipment available quantity is restored (+1)
        $equipment->refresh();
        $this->assertEquals($initialAvailable, $equipment->available_quantity);
    }

    public function test_admin_verify_return_damaged_condition_deducts_credit_and_does_not_restore_stock(): void
    {
        $admin = User::where('username', 'admin')->first();
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Available')->first();

        $student->update(['credit_score' => 100]);
        $initialTotal = $equipment->total_quantity;

        // Create pending_return loan
        $loan = Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'pending_return',
            'loan_date' => now()->format('Y-m-d'),
            'return_date' => now()->addDays(1)->format('Y-m-d'),
            'purpose' => 'Ujian Pemulangan Rosak',
        ]);

        $beforeAvailable = $equipment->available_quantity;

        // Admin verifies return: 'Rosak & Boleh Dibaiki' with 15 penalty points
        $response = $this->actingAs($admin)
            ->from('/admin/pengesahan')
            ->post("/admin/pengesahan/{$loan->id}/sahkan-pulang", [
                'condition' => 'Rosak & Boleh Dibaiki',
                'penalty_points' => 15,
                'penalty_reason' => 'Kerosakan radas fizikal - Boleh dibaiki',
                'notes' => 'Skru penahan bengkok semasa amali.',
            ]);

        $response->assertRedirect('/admin/pengesahan');
        $response->assertSessionHas('success');

        $loan->refresh();
        $this->assertEquals('Returned', $loan->status);
        $this->assertEquals('Rosak & Boleh Dibaiki', $loan->return_condition);
        $this->assertEquals(15, $loan->penalty_points);

        // Student credit score deducted by 15 points
        $student->refresh();
        $this->assertEquals(85, $student->credit_score);

        // CreditPenalty table has recorded penalty
        $this->assertDatabaseHas('credit_penalties', [
            'user_id' => $student->id,
            'loan_id' => $loan->id,
            'points_deducted' => 15,
        ]);

        // Equipment stock was NOT restored to available stock:
        // total_quantity was decremented so available_quantity does not increase
        $equipment->refresh();
        $this->assertEquals($initialTotal - 1, $equipment->total_quantity);
        $this->assertEquals($beforeAvailable, $equipment->available_quantity);
    }

    public function test_admin_dashboard_bottom_cards_layout_and_no_justify_between(): void
    {
        $admin = User::where('username', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $content = $response->getContent();

        // Check that bottom cards use standard flex-col justify-start gap-3 h-fit
        $this->assertStringContainsString('flex flex-col justify-start gap-3 h-fit', $content);
        $this->assertStringContainsString('Perlu perhatian anda', $content);
        $this->assertStringContainsString('Aliran makmal', $content);

        // Check 6 return condition options in modal
        $response->assertSee('berfungsi (0 mata)', false);
        $response->assertSee('Boleh Dibaiki (-15 mata)', false);
        $response->assertSee('Tidak boleh dibaiki (-25 mata)', false);
        $response->assertSee('Aksesori Tidak Lengkap (-10 mata)', false);
        $response->assertSee('Hilang (-30 mata)', false);
        $response->assertSee('Nilai penalti manual', false);

        // Kenakan Penalti dropdown must be removed
        $response->assertDontSee('Kenakan Penalti', false);

        // Check notes and penalty elements
        $response->assertSee('Catatan Pemeriksaan Staf (Pilihan)', false);
        $response->assertSee('Mata Penalti Kredit:', false);
    }

    public function test_admin_verify_return_manual_penalty_option_deducts_custom_points_and_does_not_restore_stock(): void
    {
        $admin = User::where('username', 'admin')->first();
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Available')->first();

        $student->update(['credit_score' => 100]);
        $initialTotal = $equipment->total_quantity;

        // Create pending_return loan
        $loan = Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'pending_return',
            'loan_date' => now()->format('Y-m-d'),
            'return_date' => now()->addDays(1)->format('Y-m-d'),
            'purpose' => 'Ujian Penalti Manual',
        ]);

        $beforeAvailable = $equipment->available_quantity;

        // Admin verifies with choice 6: 'Nilai penalti manual' and custom points (e.g. 22)
        $response = $this->actingAs($admin)
            ->from('/admin/pengesahan')
            ->post("/admin/pengesahan/{$loan->id}/sahkan-pulang", [
                'condition' => 'Nilai penalti manual',
                'penalty_points' => 22,
                'penalty_reason' => 'Denda lewat 4 hari berturut-turut',
                'notes' => 'Pelajar lewat pulangkan radas dan tidak menghadiri sesi taklimat.',
            ]);

        $response->assertRedirect('/admin/pengesahan');
        $response->assertSessionHas('success');

        $loan->refresh();
        $this->assertEquals('Returned', $loan->status);
        $this->assertEquals('Nilai penalti manual', $loan->return_condition);
        $this->assertEquals(22, $loan->penalty_points);

        // Student credit score deducted by exactly 22 points
        $student->refresh();
        $this->assertEquals(78, $student->credit_score);

        // CreditPenalty table has recorded penalty
        $this->assertDatabaseHas('credit_penalties', [
            'user_id' => $student->id,
            'loan_id' => $loan->id,
            'points_deducted' => 22,
        ]);

        // Equipment stock was NOT restored: total_quantity was decremented
        $equipment->refresh();
        $this->assertEquals($initialTotal - 1, $equipment->total_quantity);
        $this->assertEquals($beforeAvailable, $equipment->available_quantity);
    }

    public function test_admin_dashboard_overdue_button_triggers_floating_modal(): void
    {
        $admin = User::where('username', 'admin')->first();
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::first();

        // Create overdue loan
        $overdueLoan = Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'Overdue',
            'loan_date' => now()->subDays(10)->format('Y-m-d'),
            'return_date' => now()->subDays(5)->format('Y-m-d'),
            'purpose' => 'Amali Overdue',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);

        $content = $response->getContent();
        // Check URUS button opens modal instead of navigating to student records
        $this->assertStringContainsString('openOverdueModal', $content);
        $this->assertStringContainsString('Peringatan Pemulangan Radas Lewat', $content);
        $this->assertStringContainsString('STATUS KELEWATAN RADAS', $content);
        $this->assertStringContainsString('Mesej Amaran Rasmi Automatik', $content);
        $this->assertStringContainsString('Peringatan Makmal Fizik FSM UPSI: Anda telah lewat', $content);
        $this->assertStringContainsString('Hantar Notifikasi Amaran', $content);
        $this->assertStringContainsString('Batal / Tutup', $content);
    }

    public function test_admin_can_send_overdue_reminder_notification(): void
    {
        $admin = User::where('username', 'admin')->first();
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::first();

        // Create overdue loan (5 days overdue)
        $loan = Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'Overdue',
            'loan_date' => now()->subDays(10)->format('Y-m-d'),
            'return_date' => now()->subDays(5)->format('Y-m-d'),
            'purpose' => 'Amali Lewat',
        ]);

        // POST request to send overdue reminder
        $response = $this->actingAs($admin)
            ->from('/admin/dashboard')
            ->post("/admin/pinjaman/{$loan->id}/peringatan-lewat");

        $response->assertRedirect('/admin/dashboard');
        $response->assertSessionHas('success', 'Notifikasi amaran kelewatan berjaya dihantar kepada pelajar.');

        // Loan notes updated with auto-generated message
        $loan->refresh();
        $this->assertStringContainsString('Notifikasi Amaran Kelewatan', $loan->notes);
        $this->assertStringContainsString('Peringatan Makmal Fizik FSM UPSI: Anda telah lewat 5 hari', $loan->notes);

        // AJAX request test
        $ajaxResponse = $this->actingAs($admin)
            ->postJson("/admin/pinjaman/{$loan->id}/peringatan-lewat");

        $ajaxResponse->assertStatus(200);
        $ajaxResponse->assertJson([
            'success' => true,
            'message' => 'Notifikasi amaran kelewatan berjaya dihantar kepada pelajar.',
            'days_overdue' => 5,
        ]);
    }

    public function test_student_with_reduced_credit_score_can_see_tebus_skor_button_and_modal(): void
    {
        $student = User::where('role', 'student')->first();
        $student->update(['credit_score' => 70]);

        $response = $this->actingAs($student)->get('/sejarah-pinjam');
        $response->assertStatus(200);
        $response->assertSee('Pulihkan Skor / Bayar Denda');
        $response->assertSee('Pemulihan Skor Kredit Makmal Fizik');
        $response->assertSee('Online Banking (FPX)');
        $response->assertSee('E-Wallet');
        $response->assertSee('Maybank2u');
        $response->assertSee('CIMB Clicks');
        $response->assertSee('GrabPay');
        $response->assertSee('ShopeePay');
        $response->assertSee('Bayar Sekarang');
    }

    public function test_student_can_pay_fine_to_restore_credit_score_to_100_percent(): void
    {
        $student = User::where('role', 'student')->first();
        $student->update(['credit_score' => 70]); // lost 30%, fine = RM 30

        $response = $this->actingAs($student)->postJson('/kredit/bayar-denda', [
            'payment_method' => 'Online Banking (FPX)',
            'payment_channel' => 'Maybank2u',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'new_score' => 100,
            'points_restored' => 30,
            'fine_amount' => 30,
        ]);

        // Verify database state
        $student->refresh();
        $this->assertEquals(100, $student->credit_score);

        // Verify credit_penalties table has new restoration record
        $this->assertDatabaseHas('credit_penalties', [
            'user_id' => $student->id,
            'reason' => 'Pemulihan Skor Kredit (Bayaran Denda RM 30)',
            'points_deducted' => -30,
        ]);
    }

    public function test_fine_amount_formula_calculation_at_different_score_levels(): void
    {
        $student = User::where('role', 'student')->first();

        // Test 1: 90% (lost 10%) => RM10
        $student->update(['credit_score' => 90]);
        $res1 = $this->actingAs($student)->postJson('/kredit/bayar-denda', [
            'payment_method' => 'Online Banking (FPX)',
            'payment_channel' => 'CIMB Clicks',
        ]);
        $res1->assertJson(['success' => true, 'new_score' => 100, 'fine_amount' => 10, 'points_restored' => 10]);

        // Test 2: 60% (lost 40%) => RM40
        $student->update(['credit_score' => 60]);
        $res2 = $this->actingAs($student)->postJson('/kredit/bayar-denda', [
            'payment_method' => 'E-Wallet / Mobile Payment',
            'payment_channel' => 'ShopeePay',
        ]);
        $res2->assertJson(['success' => true, 'new_score' => 100, 'fine_amount' => 40, 'points_restored' => 40]);
    }

    public function test_loan_modal_renders_duration_dropdown_and_auto_calculated_return_date(): void
    {
        $student = User::where('role', 'student')->first();
        $student->update(['credit_score' => 100]);
        $equipment = Equipment::where('status', 'Available')->where('stock_quantity', '>', 0)->first();
        $this->assertNotNull($equipment);

        // Check equipments show view
        $responseEquip = $this->actingAs($student)->get("/alat/{$equipment->id}");
        $responseEquip->assertStatus(200);
        $responseEquip->assertSee('Tempoh Pinjaman *');
        $responseEquip->assertSee('name="duration_days"', false);
        $responseEquip->assertSee('max-h-60 overflow-y-auto');
        $responseEquip->assertSee('1 Hari');
        $responseEquip->assertSee('3 Hari');
        $responseEquip->assertSee('30 Hari');
        $responseEquip->assertSee('Tarikh Pemulangan:');
        $responseEquip->assertSee('name="return_date"', false);

        // Check tutorials show view
        $responseTutorial = $this->actingAs($student)->get("/sudut-ilmu/{$equipment->id}");
        $responseTutorial->assertStatus(200);
        $responseTutorial->assertSee('Tempoh Pinjaman *');
        $responseTutorial->assertSee('name="duration_days"', false);
        $responseTutorial->assertSee('max-h-60 overflow-y-auto');
        $responseTutorial->assertSee('1 Hari');
        $responseTutorial->assertSee('3 Hari');
        $responseTutorial->assertSee('30 Hari');
        $responseTutorial->assertSee('Tarikh Pemulangan:');
        $responseTutorial->assertSee('name="return_date"', false);

        // Test loan submission with calculated return date
        $loanDate = now()->format('Y-m-d');
        $returnDate = now()->addDays(5)->format('Y-m-d');

        $submitResponse = $this->actingAs($student)->post('/pinjaman', [
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'loan_date' => $loanDate,
            'return_date' => $returnDate,
            'duration_days' => 5,
            'purpose' => 'Eksperimen dalam makmal',
            'notes' => 'Tempoh 5 hari ujian makmal',
        ]);

        $submitResponse->assertRedirect('/sejarah-pinjam');
        $this->assertDatabaseHas('loans', [
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'loan_date' => $loanDate,
            'return_date' => $returnDate,
            'status' => 'Pending',
        ]);
    }

    public function test_equipment_details_and_tutorials_render_four_image_carousel_slider(): void
    {
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('code', 'PHY-1001')->first() ?? Equipment::first();
        $this->assertNotNull($equipment);

        // Check gallery_images attribute has 4 images falling back cleanly to the single main image
        $gallery = $equipment->gallery_images;
        $this->assertIsArray($gallery);
        $this->assertCount(4, $gallery);
        foreach ($gallery as $imgUrl) {
            $this->assertEquals($equipment->image, $imgUrl);
            $this->assertFileExists(public_path(ltrim($imgUrl, '/')));
        }

        // Check equipment show page renders carousel with 4 slides, indicators and floating badges
        $resEquip = $this->actingAs($student)->get("/alat/{$equipment->id}");
        $resEquip->assertStatus(200);
        $resEquip->assertSee($gallery[0]);
        $resEquip->assertSee($gallery[1]);
        $resEquip->assertSee($gallery[2]);
        $resEquip->assertSee($gallery[3]);
        $resEquip->assertSee('totalSlides: 4', false);
        $resEquip->assertSee('4000', false);
        $resEquip->assertSee('@mouseenter="isPaused = true"', false);
        $resEquip->assertSee('goToSlide(0)', false);
        $resEquip->assertSee('goToSlide(3)', false);
        $resEquip->assertSee($equipment->category->name);
        $resEquip->assertSee('Available');

        // Check tutorial show page renders interactive video poster card
        $resTutorial = $this->actingAs($student)->get("/sudut-ilmu/{$equipment->id}");
        $resTutorial->assertStatus(200);
        $resTutorial->assertSee('Poster Video ' . $equipment->name_en);
        $resTutorial->assertSee('openVideoModal()');
        $resTutorial->assertSee('Tonton Video Tutorial');
    }

    public function test_sidebar_and_navbar_render_profile_photo_or_initials_fallback(): void
    {
        $student = User::where('role', 'student')->first();

        // 1. When profile_photo is null -> renders initials
        $student->update(['profile_photo' => null]);
        $responseNull = $this->actingAs($student)->get('/dashboard');
        $responseNull->assertStatus(200);
        $responseNull->assertSee($student->initials);

        // 2. When profile_photo is present -> renders img tag with asset path
        $photoPath = 'storage/avatars/test_avatar.jpg';
        $student->update(['profile_photo' => $photoPath]);
        $responsePhoto = $this->actingAs($student)->get('/dashboard');
        $responsePhoto->assertStatus(200);
        $responsePhoto->assertSee(asset($photoPath));

        // Clean up
        $student->update(['profile_photo' => null]);
    }
}
