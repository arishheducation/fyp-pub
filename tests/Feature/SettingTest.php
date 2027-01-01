<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use DatabaseTransactions;
    protected function getStudentUser(): User
    {
        return User::where('role', 'student')->first() ?? User::factory()->create();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('settings.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_settings(): void
    {
        $user = $this->getStudentUser();
        $user->update(['locale' => 'ms']);

        $response = $this->actingAs($user)->get(route('settings.index'));
        $response->assertStatus(200);
        $response->assertDontSee('Tetapan Sistem & Profil');
        $response->assertDontSee('Pilihan Bahasa Antara Muka');
        $response->assertDontSee('Pilih bahasa paparan sistem kegemaran anda');
        $response->assertDontSee('Maklumat Diri & Foto Profil');
        $response->assertDontSee('Kemas kini nombor telefon dan foto avatar makmal anda');
        $response->assertDontSee('Keselamatan & Tukar Kata Laluan');
        $response->assertDontSee('Lindungi akses akaun anda dengan mengemas kini kata laluan secara berkala');
        $response->assertSee('flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4', false);
        $response->assertSee('lg:ml-auto', false);
        $response->assertSee('form="langForm"', false);
        $response->assertSee('Tukar Bahasa');
        $response->assertSee('Simpan Profil');
        $response->assertSee('Kemas Kini Kata Laluan');
        $response->assertSee('grid grid-cols-1 lg:grid-cols-12 gap-6 items-start', false);
        $response->assertSeeInOrder(['Kata Laluan Semasa', 'Kata Laluan Baharu', 'Sahkan Kata Laluan Baharu', 'Panduan Keselamatan:']);
        $response->assertSee('<span>Profile</span>', false);
    }

    public function test_user_can_update_language(): void
    {
        $user = $this->getStudentUser();

        $response = $this->actingAs($user)->post(route('settings.language.update'), [
            'locale' => 'en',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');
        $this->assertEquals('en', $user->fresh()->locale);
    }

    public function test_user_cannot_set_invalid_language(): void
    {
        $user = $this->getStudentUser();

        $response = $this->actingAs($user)->post(route('settings.language.update'), [
            'locale' => 'invalid_lang',
        ]);

        $response->assertSessionHasErrors('locale');
    }

    public function test_user_can_update_profile_info(): void
    {
        $user = $this->getStudentUser();
        $originalName = $user->name;
        $originalEmail = $user->email;

        $response = $this->actingAs($user)->post(route('settings.profile.update'), [
            'name' => 'Attempted Change',
            'email' => 'attempted@siswa.upsi.edu.my',
            'phone' => '+6011-99998888',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success_profile');

        $user->refresh();
        // Phone is updated, but name and email remain locked
        $this->assertEquals('+6011-99998888', $user->phone);
        $this->assertEquals($originalName, $user->name);
        $this->assertEquals($originalEmail, $user->email);

        // Reset back to original phone
        $user->update([
            'phone' => '+6011-2345678',
        ]);
    }

    public function test_user_can_upload_avatar(): void
    {
        $user = $this->getStudentUser();

        $file = UploadedFile::fake()->image('my_avatar.png', 200, 200);

        $response = $this->actingAs($user)->post(route('settings.profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $file,
        ]);

        $response->assertRedirect();
        $user->refresh();

        $this->assertNotNull($user->profile_photo);
        $this->assertStringContainsString('avatar_', $user->profile_photo);

        $filePath = public_path(ltrim($user->profile_photo, '/'));
        $this->assertFileExists($filePath);

        // Clean up uploaded fake file
        @unlink($filePath);
        $user->update(['profile_photo' => null]);
    }

    public function test_user_can_update_password(): void
    {
        $user = $this->getStudentUser();
        $user->update(['password' => Hash::make('1')]);

        $response = $this->actingAs($user)->post(route('settings.password.update'), [
            'current_password' => '1',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success_password');

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));

        // Reset password back to '1' for test consistency
        $user->update(['password' => Hash::make('1')]);
    }

    public function test_user_cannot_update_password_with_wrong_current_password(): void
    {
        $user = $this->getStudentUser();
        $user->update(['password' => Hash::make('1')]);

        $response = $this->actingAs($user)->post(route('settings.password.update'), [
            'current_password' => 'wrongpass',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors('current_password');
        $user->refresh();
        $this->assertTrue(Hash::check('1', $user->password));
    }

    public function test_user_can_switch_to_uzbek_and_all_student_pages_translate_with_ltr_direction(): void
    {
        $user = $this->getStudentUser();

        // 1. Switch language to Uzbek (uz)
        $switchRes = $this->actingAs($user)->post(route('settings.language.update'), [
            'locale' => 'uz',
        ]);
        $switchRes->assertRedirect();
        $switchRes->assertSessionHas('locale', 'uz');
        $switchRes->assertCookie('pub_locale', 'uz');
        $this->assertEquals('uz', $user->fresh()->locale);

        // 2. Profile page shows Uzbek dropdown option, LTR direction, and Uzbek microcopy
        $profileRes = $this->actingAs($user)->withSession(['locale' => 'uz'])->get(route('settings.index'));
        $profileRes->assertStatus(200);
        $profileRes->assertSee('lang="uz" dir="ltr"', false);
        $profileRes->assertSee('🇺🇿 Oʻzbekcha / Uzbek (uz)');
        $profileRes->assertSee('Tilni oʻzgartirish');
        $profileRes->assertSee('Profilni saqlash');
        $profileRes->assertSee('Xavfsizlik boʻyicha koʻrsatma:');
        $profileRes->assertSee('Asosiy menyu');
        $profileRes->assertSee('Boshqaruv paneli');
        $profileRes->assertSee('Jihoz qidirish');
        $profileRes->assertSee('Bilimlar burchagi');
        $profileRes->assertSee('QR skanerlash');
        $profileRes->assertSee('Ariza toʻldirish');
        $profileRes->assertSee('Ijara tarixi');
        $profileRes->assertSee('<span>Profil</span>', false);
        $profileRes->assertSee('Yordam kerakmi?');

        // 3. Dashboard translates greetings, status cards, and chart tooltip unit
        $dashRes = $this->actingAs($user)->withSession(['locale' => 'uz'])->get(route('dashboard'));
        $dashRes->assertStatus(200);
        $dashRes->assertSee('Xush kelibsiz,');
        $dashRes->assertSee('IJARADA');
        $dashRes->assertSee('TASDIQLASH KUTILMOQDA');
        $dashRes->assertSee('QAYTARILGAN');
        $dashRes->assertSee('MUDDATI OʻTGAN');

        // 4. Cari Alat translates categories, availability badges, and CTA button
        $equipRes = $this->actingAs($user)->withSession(['locale' => 'uz'])->get(route('equipments.index'));
        $equipRes->assertStatus(200);
        $equipRes->assertSee('Barcha jihozlar');
        $equipRes->assertSee('Oʻlchov asboblari');
        $equipRes->assertSee('Mavjud');
        $equipRes->assertSee('Oʻrganish &gt;', false);

        // 5. Sudut Ilmu translates tabs, reading time, rack location, and borrow button
        $tutRes = $this->actingAs($user)->withSession(['locale' => 'uz'])->followingRedirects()->get(route('tutorials.index'));
        $tutRes->assertStatus(200);
        $tutRes->assertSee('Jihoz qidirishga qaytish');
        $tutRes->assertSee('Bilimlar burchagi');
        $tutRes->assertSee('VAZIFASI');
        $tutRes->assertSee('XUSUSIYATLAR');
        $tutRes->assertSee('daq oʻqish');
        $tutRes->assertSee('Javon');

        // 6. Imbas QR translates scanner UI & tips
        $scanRes = $this->actingAs($user)->withSession(['locale' => 'uz'])->get(route('scan.index'));
        $scanRes->assertStatus(200);
        $scanRes->assertSee('Tezda skanerlang va oʻrganing');
        $scanRes->assertSee('Kamera tayyor');
        $scanRes->assertSee('Skanerlash maslahati');

        // 7. Isi Borang translates form labels, lab options, and operating hours
        $aptRes = $this->actingAs($user)->withSession(['locale' => 'uz'])->get(route('appointments.index'));
        $aptRes->assertStatus(200);
        $aptRes->assertSee('Fizika laboratoriyasi turi');
        $aptRes->assertSee('Laboratoriya va ustaxonadan foydalanish');
        $aptRes->assertSee('FSM fizika laboratoriyasi ish vaqti');

        // 8. Sejarah Pinjam translates credit details, filters, and statuses
        $loanRes = $this->actingAs($user)->withSession(['locale' => 'uz'])->get(route('loans.index'));
        $loanRes->assertStatus(200);
        $loanRes->assertSee('Talaba intizom holati');
        $loanRes->assertSee('Jarimalar tarixi');
        $loanRes->assertSee('Barcha holatlar');

        // 9. Verify Arabic uses RTL while Uzbek uses LTR
        $arRes = $this->actingAs($user)->withSession(['locale' => 'ar'])->get(route('settings.index'));
        $arRes->assertStatus(200);
        $arRes->assertSee('lang="ar" dir="rtl"', false);
    }
}
