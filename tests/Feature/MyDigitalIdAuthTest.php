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
        $response->assertSee('placeholder="D20231106XXX"', false);
        $response->assertSee('@siswa.upsi.edu.my');
        $response->assertSee('Sudah mempunyai akaun?');
        $response->assertSee(route('login'));

        // Reject personal email domain (e.g. gmail.com)
        $badEmailRes = $this->from('/register')->post('/register', [
            'name' => 'Ahmad Danial',
            'username' => 'D20269990001',
            'email' => 'ahmad.danial@gmail.com',
            'password' => 'rahsia123',
            'password_confirmation' => 'rahsia123',
        ]);
        $badEmailRes->assertRedirect('/register');
        $badEmailRes->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['username' => 'D20269990001']);

        // Accept valid @siswa.upsi.edu.my registration, hash password, and allow login
        $goodRes = $this->post('/register', [
            'name' => 'Ahmad Danial',
            'username' => 'd20269990002',
            'email' => 'D20269990002@siswa.upsi.edu.my',
            'password' => 'rahsia123',
            'password_confirmation' => 'rahsia123',
        ]);
        $goodRes->assertRedirect(route('dashboard'));
        $goodRes->assertSessionHas('success');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'D20269990002',
            'email' => 'd20269990002@siswa.upsi.edu.my',
            'role' => 'student',
        ]);

        // Log out and verify password works cleanly on /login
        $this->post('/logout');
        $loginRes = $this->post('/login', [
            'username' => 'D20269990002',
            'password' => 'rahsia123',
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
            'username' => 'D20269990003',
            'email' => 'd20269990003@siswa.upsi.edu.my',
            'password' => 'rahsia123',
            'password_confirmation' => 'rahsia123',
        ]);
        $resDb->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'username' => 'D20269990003',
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
            'username' => 'D20269990004',
            'email' => 'd20269990004@siswa.upsi.edu.my',
            'password' => 'rahsia123',
            'password_confirmation' => 'rahsia123',
        ]);
        $resCookie->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'username' => 'D20269990004',
            'email' => 'd20269990004@siswa.upsi.edu.my',
        ]);
    }
}
