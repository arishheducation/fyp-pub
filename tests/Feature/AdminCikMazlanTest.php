<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\LabAppointment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminCikMazlanTest extends TestCase
{
    use DatabaseTransactions;

    public function test_cik_mazlan_admin_account_exists_and_can_login_without_affecting_existing_accounts(): void
    {
        $mazlan = User::where('username', 'cikmazlan')->first();
        $this->assertNotNull($mazlan);
        $this->assertStringContainsString('Mazlan', $mazlan->name);
        $this->assertSame('admin', $mazlan->role);
        $this->assertSame('Penolong Pegawai Sains C5 (Makmal Fizik FSM)', $mazlan->department);
        $this->assertSame('/images/avatars/pegawai_noormazlan.png', $mazlan->profile_photo);
        $this->assertFileExists(public_path(ltrim($mazlan->profile_photo, '/')));

        // Existing admin & student accounts remain intact
        $this->assertDatabaseHas('users', ['username' => 'admin', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['username' => 'D20231106469', 'role' => 'student']);

        // Login page renders cleanly without demo account cards
        $loginPage = $this->get('/login');
        $loginPage->assertStatus(200);
        $loginPage->assertDontSee('Akaun Demo');

        // Cik Mazlan can log in with username & password '1' and land on admin dashboard
        $login = $this->post('/login', [
            'username' => 'cikmazlan',
            'password' => '1',
        ]);
        $login->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($mazlan);
    }

    public function test_cik_mazlan_admin_dashboard_shows_appointment_forms_and_can_approve_or_reject_with_student_sync(): void
    {
        $mazlan = User::where('username', 'cikmazlan')->firstOrFail();
        $student = User::where('username', 'D20231106469')->firstOrFail();
        $equipment = Equipment::firstOrFail();

        $appointment = LabAppointment::create([
            'user_id' => $student->id,
            'coordinator_name' => 'Cik Mazlan',
            'lab_name' => 'Peminjaman Alatan Makmal',
            'equipment_id' => $equipment->id,
            'equipment_quantity' => 2,
            'appointment_date' => now()->addDays(4)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'purpose' => 'Ujian amali fizik pengukuran arus dan voltan.',
            'status' => 'Menunggu Kelulusan',
        ]);

        // Dashboard renders clean minimalist Cik Mazlan greeting (matching student script/serif typography), 4 clean metric cards, appointment list, PDF preview button, Approve & Reject actions
        $dashboard = $this->actingAs($mazlan)->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertDontSee('Dashboard Pentadbir');
        $dashboard->assertDontSee('Ringkasan angka utama dan kelulusan borang makmal fizik.');
        $dashboard->assertSee('font-greeting-script', false);
        $dashboard->assertSee('images/banners/admin-upsi-hero.jpg');
        $dashboard->assertSee('from-slate-950/75 via-slate-900/55 to-slate-950/45', false);
        $dashboard->assertSeeInOrder(['Selamat datang,', $mazlan->name, date('d M Y'), 'Semak Permohonan']);
        $dashboard->assertSee('Menunggu kelulusan');
        $dashboard->assertSee('Alat tersedia');
        $dashboard->assertSee('Pinjaman overdue');
        $dashboard->assertSee('Pelajar aktif');
        $dashboard->assertDontSee('Perlu Tindakan');
        $dashboard->assertDontSee('stok sihat');
        $dashboard->assertDontSee('Risiko tinggi');
        $dashboard->assertDontSee('+18 semester ini');
        $dashboard->assertDontSee('Perlu perhatian anda');
        $dashboard->assertDontSee('Aliran makmal');
        $dashboard->assertSee('Permohonan Borang / Temu Janji Makmal');
        $dashboard->assertSee($student->name);
        $dashboard->assertSee($student->username);
        $dashboard->assertSee('Peminjaman Alatan Makmal');
        $dashboard->assertSee($equipment->name_en);
        $dashboard->assertSee('Lihat Borang (PDF)');
        $dashboard->assertDontSee('Muat Turun PDF');
        $dashboard->assertDontSee('Pratonton PDF Borang Permohonan Pelajar');
        $dashboard->assertSee('Lulus');
        $dashboard->assertSee('Tolak');

        // Approve appointment
        $approve = $this->actingAs($mazlan)
            ->from(route('admin.dashboard'))
            ->post(route('admin.appointments.approve', $appointment));
        $approve->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('lab_appointments', [
            'id' => $appointment->id,
            'status' => 'Diluluskan',
        ]);

        // Student view (/sejarah-pinjam) reflects the synced Approved status
        $studentView = $this->actingAs($student)->get(route('loans.index'));
        $studentView->assertStatus(200);
        $studentView->assertSee('Status Permohonan Borang Temu Janji Makmal');
        $studentView->assertSee('Diluluskan');
        $studentView->assertSee('Ujian amali fizik pengukuran arus dan voltan.');

        // Reject appointment
        $reject = $this->actingAs($mazlan)
            ->from(route('admin.dashboard'))
            ->post(route('admin.appointments.reject', $appointment), [
                'remarks' => 'Slot makmal sedang diselenggara.',
            ]);
        $reject->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('lab_appointments', [
            'id' => $appointment->id,
            'status' => 'Ditolak',
            'remarks' => 'Slot makmal sedang diselenggara.',
        ]);

        // Student view reflects the synced Rejected status & remarks
        $studentViewAfterReject = $this->actingAs($student)->get(route('loans.index'));
        $studentViewAfterReject->assertStatus(200);
        $studentViewAfterReject->assertSee('Ditolak');
        $studentViewAfterReject->assertSee('Slot makmal sedang diselenggara.');
    }

    public function test_pdf_preview_and_download_endpoint_returns_valid_pdf_with_appointment_details(): void
    {
        $mazlan = User::where('username', 'cikmazlan')->firstOrFail();
        $student = User::where('username', 'D20231106469')->firstOrFail();
        $equipment = Equipment::firstOrFail();

        $appointment = LabAppointment::create([
            'user_id' => $student->id,
            'coordinator_name' => 'Cik Mazlan',
            'lab_name' => 'Peminjaman Alatan Makmal',
            'equipment_id' => $equipment->id,
            'equipment_quantity' => 1,
            'appointment_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '11:30',
            'purpose' => 'Kalibrasi alat pengukuran makmal fizik.',
            'status' => 'Menunggu Kelulusan',
        ]);

        // Inline PDF preview
        $preview = $this->actingAs($mazlan)->get(route('admin.appointments.pdf', $appointment));
        $preview->assertStatus(200);
        $preview->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline;', $preview->headers->get('Content-Disposition'));

        $pdfBytes = $preview->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $pdfBytes);
        $this->assertStringContainsString('%%EOF', $pdfBytes);
        $this->assertStringNotContainsString('UNIVERSITI PENDIDIKAN SULTAN IDRIS (UPSI)', $pdfBytes);
        $this->assertStringNotContainsString('BORANG PERMOHONAN TEMU JANJI & PEMINJAMAN MAKMAL (PUB)', $pdfBytes);
        $this->assertStringContainsString($student->name, $pdfBytes);
        $this->assertStringContainsString($student->username, $pdfBytes);
        $this->assertStringContainsString('Peminjaman Alatan Makmal', $pdfBytes);
        $this->assertStringContainsString($equipment->name_en, $pdfBytes);
        $this->assertStringContainsString('Kalibrasi alat pengukuran makmal fizik.', $pdfBytes);

        // Attachment PDF download
        $download = $this->actingAs($mazlan)->get(route('admin.appointments.pdf', ['appointment' => $appointment, 'download' => 1]));
        $download->assertStatus(200);
        $download->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('attachment;', $download->headers->get('Content-Disposition'));
    }

    public function test_all_admin_accounts_stay_in_admin_layout_on_tetapan_and_never_fallback_to_student_layout(): void
    {
        $admins = User::where('role', 'admin')->get();
        $this->assertGreaterThanOrEqual(2, $admins->count());
        $this->assertTrue($admins->contains('username', 'admin'));
        $this->assertTrue($admins->contains('username', 'cikmazlan'));

        foreach ($admins as $admin) {
            // Direct /tetapan redirects cleanly to /admin/tetapan
            $this->actingAs($admin)
                ->get('/tetapan')
                ->assertRedirect(route('admin.settings.index'));

            // /admin/tetapan renders AdminLayout with Admin Console sidebar & zero student sidebar links
            $res = $this->actingAs($admin)->get(route('admin.settings.index'));
            $res->assertStatus(200);
            $res->assertSee('ADMIN CONSOLE');
            $res->assertSee('PENTADBIR');
            $res->assertDontSee('PENTADBIR / ADMIN MODE');
            $res->assertSee('<span>Dashboard</span>', false);
            $res->assertDontSee('Overview / Dashboard Admin');
            $res->assertSee('Pengesahan Pinjaman');
            $res->assertDontSee('Tetapan Pentadbir &amp; Profil', false);
            $res->assertDontSee('Bahasa Antara Muka');
            $res->assertSee('Tukar Bahasa');
            $res->assertSee('<span>Profile</span>', false);
            $res->assertSee($admin->name);
            $res->assertSee($admin->username);

            // Must NOT render student sidebar items
            $res->assertDontSee('<span>Cari Alat</span>', false);
            $res->assertDontSee('<span>Sudut Ilmu</span>', false);
            $res->assertDontSee('<span>Imbas QR</span>', false);
            $res->assertDontSee('<span>Isi Borang</span>', false);
            $res->assertDontSee('<span>Sejarah Pinjam</span>', false);

            // Saving profile from /admin/tetapan stays on /admin/tetapan
            $this->actingAs($admin)
                ->from(route('admin.settings.index'))
                ->post(route('admin.settings.profile.update'), ['phone' => $admin->phone ?? '015-4879 7311'])
                ->assertRedirect(route('admin.settings.index'))
                ->assertSessionHas('success_profile');
        }

        // Student still uses student layout on /tetapan and is blocked from /admin/tetapan
        $student = User::where('role', 'student')->firstOrFail();
        $studentSettings = $this->actingAs($student)->get('/tetapan');
        $studentSettings->assertStatus(200);
        $studentSettings->assertSee('<span>Cari Alat</span>', false);
        $studentSettings->assertSee('<span>Isi Borang</span>', false);
        $studentSettings->assertDontSee('ADMIN CONSOLE');

        $this->actingAs($student)
            ->get(route('admin.settings.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_pengesahan_pinjaman_header_has_no_summary_status_pills(): void
    {
        $mazlan = User::where('username', 'cikmazlan')->firstOrFail();

        $res = $this->actingAs($mazlan)->get(route('admin.loans.index'));
        $res->assertStatus(200);
        $res->assertSee('<title>Pengesahan Pinjaman &amp; Pemulangan | PUB Makmal Fizik UPSI</title>', false);
        $res->assertDontSee('Semak permohonan pinjaman baharu dan sahkan pemulangan alatan fizikal di kaunter.');
        $res->assertDontSee('<h1', false);
        $res->assertDontSee('Pinjaman Baharu');
        $res->assertDontSee('bg-amber-500 animate-pulse');
        $res->assertDontSee('bg-indigo-500 animate-pulse');

        $inventory = $this->actingAs($mazlan)->get(route('admin.inventory.index'));
        $inventory->assertStatus(200);
        $inventory->assertSee('<title>Pengurusan Inventori &amp; Stok | PUB Makmal Fizik UPSI</title>', false);
        $inventory->assertDontSee('Kawal ketersediaan alatan, nisbah stok aktif fizikal, dan lokasi rak makmal fizik.');
        $inventory->assertDontSee('<h1', false);
        $inventory->assertDontSee('unit dipinjam');
        $inventory->assertDontSee('Instrumen Makmal');
        $inventory->assertDontSee('Jumlah Keseluruhan Inventori');
        $inventory->assertDontSee('Status: Available');
        $inventory->assertDontSee('Status: Not Available');
        $inventory->assertSee('perPage: 10', false);

        $students = $this->actingAs($mazlan)->get(route('admin.students.index'));
        $students->assertStatus(200);
        $students->assertSee('<title>Rekod Pelajar | PUB Makmal Fizik UPSI</title>', false);
        $students->assertDontSee('Pantau sejarah peminjaman alatan merentas jabatan dan pematuhan skor kredit pelajar.');
        $students->assertDontSee('<h1', false);

        $qr = $this->actingAs($mazlan)->get(route('admin.qrcode.index'));
        $qr->assertStatus(200);
        $qr->assertSee('<title>Pusat Kod QR (QR Code Generator) | PUB Makmal Fizik UPSI</title>', false);
        $qr->assertDontSee('<h1', false);

        // Direct /admin, /admin/tetapan, /admin/selenggaraan & fallback never return 404
        $this->actingAs($mazlan)->get('/admin')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($mazlan)->get('/admin/tetapan')->assertStatus(200);
        $this->actingAs($mazlan)->get('/admin/selenggaraan')->assertStatus(200);
        $this->actingAs($mazlan)->get('/admin/laluan-tidak-wujud')->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_pengesahan_sejarah_kelulusan_tab_and_locales(): void
    {
        $admin = User::where('username', 'cikmazlan')->firstOrFail();
        $student = User::where('role', 'student')->firstOrFail();
        $equipment = \App\Models\Equipment::firstOrFail();

        $approvedLoan = \App\Models\Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 1,
            'status' => 'Approved',
            'loan_date' => now()->subDays(2),
            'return_date' => now()->addDays(2),
            'approved_by' => $admin->id,
            'purpose' => 'Ujian Makmal',
        ]);

        $rejectedLoan = \App\Models\Loan::create([
            'user_id' => $student->id,
            'equipment_id' => $equipment->id,
            'quantity' => 2,
            'status' => 'Rejected',
            'loan_date' => now()->subDay(),
            'return_date' => now()->addDays(3),
            'approved_by' => $admin->id,
            'rejection_reason' => 'Stok ditempah khas untuk peperiksaan amali.',
            'purpose' => 'Eksperimen Optik',
        ]);

        $res = $this->actingAs($admin)->get(route('admin.loans.index', ['tab' => 'history']));
        $res->assertStatus(200);
        $res->assertSee("adminLoanManager('history')", false);
        $res->assertSee('Sejarah Kelulusan');
        $res->assertSee('REQ-' . str_pad($approvedLoan->id + 3040, 4, '0', STR_PAD_LEFT));
        $res->assertSee('REQ-' . str_pad($rejectedLoan->id + 3040, 4, '0', STR_PAD_LEFT));
        $res->assertSee('Diluluskan');
        $res->assertSee('Ditolak');
        $res->assertSee('Stok ditempah khas untuk peperiksaan amali.');
        $res->assertSee($admin->name);

        // Verify Uzbek locale support on history tab
        $resUz = $this->actingAs($admin)->withSession(['locale' => 'uz'])->get(route('admin.loans.index', ['tab' => 'history']));
        $resUz->assertStatus(200);
        $resUz->assertSee('Tasdiqlash tarixi');
        $resUz->assertSee('Rad etish sababi');
    }
}
