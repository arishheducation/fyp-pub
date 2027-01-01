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
        $response->assertSee('p-6 sm:p-7 flex items-center justify-start', false);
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
}
