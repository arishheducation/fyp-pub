<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MyDigitalIdAuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_displays_mydigital_id_option_with_mobile_logo_typewriter_and_no_demo_accounts(): void
    {
        $this->assertFileExists(public_path('images/mydigital-id.png'));

        $response = $this->get('/login');
        $response->assertStatus(200);

        $html = $response->getContent();

        $loginBtnPos = strpos($html, '<span>Log Masuk</span>');
        $registerPos = strpos($html, 'Daftar akaun');
        $dividerPos = strpos($html, 'atau');
        $mydigitalPos = strpos($html, 'images/mydigital-id.png');

        $this->assertNotFalse($loginBtnPos);
        $this->assertNotFalse($registerPos);
        $this->assertNotFalse($dividerPos);
        $this->assertNotFalse($mydigitalPos);

        $this->assertLessThan($registerPos, $loginBtnPos);
        $this->assertLessThan($dividerPos, $registerPos);
        $this->assertLessThan($mydigitalPos, $dividerPos);

        // Mobile centered full UPSI logo (+~0.5cm), left banner hidden on mobile, typewriter welcome, centered divider, orange Daftar akaun, no demo box
        $this->assertFileExists(public_path('images/logos/logo-upsi-full.png'));
        $response->assertSee('hidden lg:flex lg:col-span-6', false);
        $response->assertSee('images/logos/logo-upsi-full.png', false);
        $response->assertSee('h-[84px] sm:h-[100px] w-auto max-w-full mx-auto object-contain', false);
        $response->assertSee('text-[11px] font-semibold text-[#FF6B4A]', false);
        $response->assertSee('flex-1 border-t border-slate-200/90', false);
        $response->assertSee('Welcome to MyPUB upsi');
        $response->assertSee('typewriter-cursor', false);
        $response->assertSee('placeholder="D20231106XXX"', false);
        $response->assertDontSee('Selamat Datang');
        $response->assertDontSee('Log masuk menggunakan akaun UPSI anda.');
        $response->assertDontSee('placeholder="D20231106469"', false);
        $response->assertDontSee('Akaun Demo');
        $response->assertDontSee('fillCredentials');

        // Enlarged left UPSI logo & preserved elements
        $response->assertSee('w-16 h-16', false);
        $response->assertSee('Sistem Pengurusan Makmal Fizik');
        $response->assertSee('Lupa kata laluan?');
        $response->assertSee('Log Masuk dengan MyDigital ID');
        $response->assertSee(route('login.mydigitalid'));

        // Modal layout elements matching official UPSI MyDigital ID reference
        $this->assertFileExists(public_path('images/mydigital-id-wordmark.png'));
        $response->assertSee('images/mydigital-id-wordmark.png');
        $response->assertSee('Log Masuk MyDigital ID');
        $response->assertSee('Kod QR anda akan tamat dalam:');
        $response->assertSee('Jika menggunakan pelayar mudah alih, anda boleh klik QR untuk membuka dalam aplikasi MyDigital ID');
        $response->assertSee('If using mobile browser, you can click QR to open in MyDigital ID apps');
        $response->assertSee('Klik sini untuk Panduan/Guideline');
        $response->assertSee('Kembali ke halaman utama');
    }

    public function test_mydigital_id_redirect_route_opens_modal_on_login_page(): void
    {
        $response = $this->get(route('login.mydigitalid.redirect'));
        $response->assertRedirect(route('login', ['mydigitalid' => 1]));
    }

    public function test_student_can_authenticate_with_mydigital_id_linked_account(): void
    {
        $student = User::where('role', 'student')->first();
        $this->assertNotNull($student);

        $response = $this->post(route('login.mydigitalid'), [
            'mydigital_identity' => $student->username,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_admin_can_authenticate_with_mydigital_id_linked_account(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $response = $this->post(route('login.mydigitalid'), [
            'mydigital_identity' => $admin->username,
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_student_can_authenticate_with_simulated_mykad_number(): void
    {
        $response = $this->post(route('login.mydigitalid'), [
            'mydigital_identity' => '030415-10-1234',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_invalid_mydigital_id_identity_returns_validation_error(): void
    {
        $response = $this->from('/login')->post(route('login.mydigitalid'), [
            'mydigital_identity' => 'INVALID-ID',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('mydigital_identity');
        $this->assertGuest();
    }

    public function test_login_desktop_height_is_increased_and_register_link_points_to_register_route(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('lg:min-h-[790px]', false);
        $response->assertSee('href="' . route('register') . '"', false);
    }

    public function test_register_page_renders_and_validates_siswa_upsi_domain_only(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Daftar Akaun Pelajar');
        $response->assertSee('placeholder="Muhammad Bin Abdullah"', false);
        $response->assertSee('placeholder="D20231106XXX"', false);
        $response->assertSee('placeholder="D20231106XXX@siswa.upsi.edu.my"', false);
        $response->assertSee('placeholder="Pelajar ISM/ISMP"', false);
        $response->assertSee('placeholder="Fakulti Sains Dan Matematik"', false);
        $response->assertSee('placeholder="Minimum 6 aksara, simbol dan nombor"', false);
        $response->assertSee('whitespace-nowrap', false);
        $response->assertDontSee('<select', false);
        $response->assertSee('Sudah mempunyai akaun?');
        $response->assertSee(route('login'));

        // Reject personal email domain (e.g. gmail.com)
        $badEmailRes = $this->from('/register')->post('/register', [
            'name' => 'Ahmad Danial',
            'matric_no' => 'D20269990001',
            'email' => 'ahmad.danial@gmail.com',
            'status' => 'Pelajar ISM/ISMP',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'password' => 'Rahsia@123',
            'password_confirmation' => 'Rahsia@123',
        ]);
        $badEmailRes->assertRedirect('/register');
        $badEmailRes->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['matric_no' => 'D20269990001']);

        // Reject password missing symbol or missing number
        $noSymbolRes = $this->from('/register')->post('/register', [
            'name' => 'Ahmad Danial',
            'matric_no' => 'D20269990001',
            'email' => 'd20269990001@siswa.upsi.edu.my',
            'status' => 'Pelajar ISM/ISMP',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'password' => 'rahsia123',
            'password_confirmation' => 'rahsia123',
        ]);
        $noSymbolRes->assertRedirect('/register');
        $noSymbolRes->assertSessionHasErrors('password');

        $noNumberRes = $this->from('/register')->post('/register', [
            'name' => 'Ahmad Danial',
            'matric_no' => 'D20269990001',
            'email' => 'd20269990001@siswa.upsi.edu.my',
            'status' => 'Pelajar ISM/ISMP',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'password' => 'rahsia@@@',
            'password_confirmation' => 'rahsia@@@',
        ]);
        $noNumberRes->assertRedirect('/register');
        $noNumberRes->assertSessionHasErrors('password');

        // Accept valid @siswa.upsi.edu.my registration with strong password, save matric_no, status, faculty
        $goodRes = $this->post('/register', [
            'name' => 'Ahmad Danial',
            'matric_no' => 'd20269990002',
            'email' => 'D20269990002@siswa.upsi.edu.my',
            'status' => 'Pelajar ISM/ISMP',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'password' => 'Rahsia@123',
            'password_confirmation' => 'Rahsia@123',
        ]);
        $goodRes->assertRedirect(route('dashboard'));
        $goodRes->assertSessionHas('success');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'D20269990002',
            'matric_no' => 'D20269990002',
            'email' => 'd20269990002@siswa.upsi.edu.my',
            'status' => 'Pelajar ISM/ISMP',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'role' => 'student',
        ]);

        // Log out and verify password works cleanly on /login
        $this->post('/logout');
        $loginRes = $this->post('/login', [
            'username' => 'D20269990002',
            'password' => 'Rahsia@123',
        ]);
        $loginRes->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_register_persists_user_with_database_and_cookie_session_drivers(): void
    {
        // Verify MySQL connection config supports DATABASE_URL fallback & SSL timeout options
        $mysqlConfig = config('database.connections.mysql');
        $this->assertSame('mysql', $mysqlConfig['driver']);
        $this->assertArrayHasKey(\PDO::ATTR_TIMEOUT, $mysqlConfig['options']);

        // 1. Test registration with database session + database cache drivers
        config([
            'session.driver' => 'database',
            'cache.default' => 'database',
        ]);

        $resDb = $this->post('/register', [
            'name' => 'Nurul Aina',
            'matric_no' => 'D20269990003',
            'email' => 'd20269990003@siswa.upsi.edu.my',
            'status' => 'Pelajar ISMP',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'password' => 'Pub#2026',
            'password_confirmation' => 'Pub#2026',
        ]);
        $resDb->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'username' => 'D20269990003',
            'matric_no' => 'D20269990003',
            'status' => 'Pelajar ISMP',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'email' => 'd20269990003@siswa.upsi.edu.my',
        ]);

        $this->post('/logout');

        // 2. Test registration with cookie session + array cache drivers (Vercel default)
        config([
            'session.driver' => 'cookie',
            'cache.default' => 'array',
        ]);

        $resCookie = $this->post('/register', [
            'name' => 'Muhammad Haikal',
            'matric_no' => 'D20269990004',
            'email' => 'd20269990004@siswa.upsi.edu.my',
            'status' => 'Pelajar ISM',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'password' => 'Pub!2026',
            'password_confirmation' => 'Pub!2026',
        ]);
        $resCookie->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'username' => 'D20269990004',
            'matric_no' => 'D20269990004',
            'status' => 'Pelajar ISM',
            'faculty' => 'Fakulti Sains Dan Matematik',
            'email' => 'd20269990004@siswa.upsi.edu.my',
        ]);
    }

    public function test_admin_login_page_clones_student_login_with_email_field_and_admin_register_link(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);

        // Full clone of student login layout & elements
        $response->assertSee('lg:min-h-[790px]', false);
        $response->assertSee('hidden lg:flex lg:col-span-6', false);
        $response->assertSee('BELAJAR');
        $response->assertSee('PINJAM');
        $response->assertSee('TEROKA');
        $response->assertSee('Welcome to MyPUB upsi');
        $response->assertSee('Sistem Pengurusan Makmal Fizik');
        $response->assertSee('Kata Laluan');
        $response->assertSee('Lupa kata laluan?');
        $response->assertSee('<span>Log Masuk</span>', false);
        $response->assertSee('images/mydigital-id.png', false);
        $response->assertSee('Hubungi penyelaras makmal');

        // Only Email label + placeholder changed, Daftar akaun -> /admin/register
        $response->assertSee('Email');
        $response->assertSee('placeholder="XXXXXX@fsmt.upsi.edu.my"', false);
        $response->assertDontSee('Nombor Matrik');
        $response->assertDontSee('placeholder="D20231106XXX"', false);
        $response->assertSee('action="' . route('admin.login.post') . '"', false);
        $response->assertSee('href="' . route('admin.register') . '"', false);
    }

    public function test_admin_register_and_login_flow_persists_admin_role_with_nullable_student_columns(): void
    {
        $getRes = $this->get('/admin/register');
        $getRes->assertStatus(200);
        $getRes->assertSee('Daftar Akaun Pentadbir');
        $getRes->assertSeeInOrder(['Nama', 'Email', 'Jawatan', 'Kata Laluan', 'Sahkan Kata Laluan']);
        $getRes->assertSee('placeholder="XXXXXX@fsmt.upsi.edu.my"', false);
        $getRes->assertSee('placeholder="Ketua Jabatan Matematik"', false);
        $getRes->assertSee('placeholder="Minimum 6 aksara, simbol dan nombor"', false);
        $getRes->assertSee('placeholder="Masukkan semula kata laluan"', false);
        $getRes->assertSee('name="password_confirmation"', false);
        $getRes->assertDontSee('<select', false);
        $getRes->assertSee('href="' . route('admin.login') . '"', false);

        // Reject weak password (missing symbol)
        $weakRes = $this->from('/admin/register')->post('/admin/register', [
            'name' => 'Dr. Hafiz Bin Rahman',
            'email' => 'hafiz.rahman@fsmt.upsi.edu.my',
            'position' => 'Ketua Jabatan Matematik',
            'password' => 'admin2026',
            'password_confirmation' => 'admin2026',
        ]);
        $weakRes->assertRedirect('/admin/register');
        $weakRes->assertSessionHasErrors('password');

        // Reject mismatched password confirmation
        $mismatchRes = $this->from('/admin/register')->post('/admin/register', [
            'name' => 'Dr. Hafiz Bin Rahman',
            'email' => 'hafiz.rahman@fsmt.upsi.edu.my',
            'position' => 'Ketua Jabatan Matematik',
            'password' => 'Admin@2026',
            'password_confirmation' => 'Admin@2027',
        ]);
        $mismatchRes->assertRedirect('/admin/register');
        $mismatchRes->assertSessionHasErrors('password');

        // Register a new admin account with valid password + confirmation
        $registerRes = $this->post('/admin/register', [
            'name' => 'Dr. Hafiz Bin Rahman',
            'email' => 'hafiz.rahman@fsmt.upsi.edu.my',
            'position' => 'Ketua Jabatan Matematik',
            'password' => 'Admin@2026',
            'password_confirmation' => 'Admin@2026',
        ]);
        $registerRes->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Dr. Hafiz Bin Rahman',
            'email' => 'hafiz.rahman@fsmt.upsi.edu.my',
            'username' => 'hafiz.rahman@fsmt.upsi.edu.my',
            'role' => 'admin',
            'position' => 'Ketua Jabatan Matematik',
            'matric_no' => null,
            'status' => null,
            'faculty' => null,
        ]);

        // Logout & verify admin login via /admin/login works
        $this->post('/logout');
        $loginRes = $this->post('/admin/login', [
            'email' => 'hafiz.rahman@fsmt.upsi.edu.my',
            'password' => 'Admin@2026',
        ]);
        $loginRes->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        // Logout & verify student cannot log in through /admin/login
        $this->post('/logout');
        $student = User::where('role', 'student')->whereNotNull('email')->first();
        $this->assertNotNull($student);
        $student->update(['password' => bcrypt('Student@123')]);

        $studentBlocked = $this->from('/admin/login')->post('/admin/login', [
            'email' => $student->email,
            'password' => 'Student@123',
        ]);
        $studentBlocked->assertRedirect('/admin/login');
        $studentBlocked->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
