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
}
