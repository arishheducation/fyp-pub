<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MyDigitalIdAuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_displays_mydigital_id_option_between_login_button_and_demo_accounts(): void
    {
        $this->assertFileExists(public_path('images/mydigital-id.png'));

        $response = $this->get('/login');
        $response->assertStatus(200);

        $html = $response->getContent();

        $loginBtnPos = strpos($html, '<span>Log Masuk</span>');
        $dividerPos = strpos($html, 'atau');
        $mydigitalPos = strpos($html, 'images/mydigital-id.png');
        $demoBoxPos = strpos($html, 'Akaun Demo');

        $this->assertNotFalse($loginBtnPos);
        $this->assertNotFalse($dividerPos);
        $this->assertNotFalse($mydigitalPos);
        $this->assertNotFalse($demoBoxPos);

        $this->assertLessThan($dividerPos, $loginBtnPos);
        $this->assertLessThan($mydigitalPos, $dividerPos);
        $this->assertLessThan($demoBoxPos, $mydigitalPos);

        // Enlarged left UPSI logo & removed duplicate right-panel PUB logo
        $response->assertSee('w-16 h-16', false);
        $response->assertDontSee('PINJAM UNTUK BELAJAR');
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
