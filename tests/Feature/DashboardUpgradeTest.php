<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardUpgradeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_renders_fsm_upsi_upgraded_elements_and_preserves_pub_core(): void
    {
        $student = User::where('role', 'student')->first();
        $this->assertNotNull($student);

        // Verify local asset folders & physical files exist
        $this->assertDirectoryExists(public_path('images/logos'));
        $this->assertFileExists(public_path('images/banners/fsm-banner-1.jpg'));
        $this->assertFileExists(public_path('images/banners/fsm-banner-2.jpg'));
        $this->assertFileExists(public_path('videos/faculty-intro.mp4'));
        $this->assertGreaterThan(0, filesize(public_path('videos/faculty-intro.mp4')));

        $response = $this->actingAs($student)->get('/dashboard');
        $response->assertStatus(200);

        // 1. Official logos strip in top-left header (KPT, UPSI, 100 Tahun UPSI — clean spacing, zero vertical dividers)
        $response->assertSee('flex items-center gap-4 sm:gap-5 overflow-x-auto no-scrollbar', false);
        $response->assertDontSee('h-7 w-px bg-slate-200/90', false);
        $response->assertDontSee('pl-2 border-l border-slate-200/80', false);
        $response->assertSee('images/logos/logo-kpt.png');
        $response->assertSee('images/logos/logo-upsi.png');
        $response->assertSee('images/logos/logo-upsi-100.jpeg');
        $response->assertSee('images/logos/logo-fsm.jpeg');
        $response->assertDontSee('logo-kpt.svg');
        $response->assertDontSee('logo-fsm.svg');
        $response->assertDontSee('logo-upsi-100.svg');
        $response->assertSee('Kementerian Pendidikan Tinggi (KPT)');
        $response->assertSee('Universiti Pendidikan Sultan Idris (UPSI)');
        $response->assertSee('Fakulti Sains dan Matematik (FSM) UPSI');
        $response->assertSee('100 Tahun UPSI (1922–2022)');

        // Ensure FSM logo is NOT in <header>, and IS floated left BELOW user name with wrapping description text
        $html = $response->getContent();
        $headerEndPos = strpos($html, '</header>');
        $greetingTextPos = strpos($html, 'Selamat datang,');
        $userNamePos = strpos($html, $student->name . '</span>');
        $fsmLogoPos = strpos($html, 'images/logos/logo-fsm.jpeg');
        $this->assertNotFalse($headerEndPos);
        $this->assertNotFalse($greetingTextPos);
        $this->assertNotFalse($userNamePos);
        $this->assertNotFalse($fsmLogoPos);
        $this->assertGreaterThan($headerEndPos, $fsmLogoPos);
        $this->assertGreaterThan($userNamePos, $fsmLogoPos);

        // Small faculty label above "Selamat datang," is removed
        $response->assertDontSee('Fakulti Sains dan Matematik · UPSI');

        // 2. Old FSM carousel, Google Maps card & topbar compact profile widget completely removed
        $response->assertDontSee('Pelajar Makmal (');
        $response->assertDontSee('images/banners/fsm-banner-1.jpg');
        $response->assertDontSee('images/banners/fsm-banner-2.jpg');
        $response->assertDontSee('Poster Sebelumnya');
        $response->assertDontSee('Poster Seterusnya');
        $response->assertDontSee('Open in Maps');
        $response->assertDontSee('maps.google.com/maps');

        // 3. Compact top-aligned greeting + tight float-left FSM logo + Autoplay video preserved
        $this->assertFileExists(public_path('fonts/dancing-script-700.woff2'));
        $response->assertSee('Selamat datang,');
        $response->assertSee('videos/faculty-intro.mp4');
        $response->assertSee('<video', false);

        // 4. Equal-height 2-column grid (6+6): Compact 3-block top row (+1cm left offset, no divider) + Headerless Interactive W1-W14 Spline Area Chart
        $response->assertSee('grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch', false);
        $response->assertSee('lg:col-span-6 h-full flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm', false);
        $response->assertSee('flex flex-col md:flex-row items-stretch justify-between gap-4 xl:gap-6 max-w-5xl mx-auto md:-ml-[0.5cm] w-full', false);
        $response->assertSee('flex flex-col items-center text-center gap-3 md:contents', false);
        $response->assertSee('order-1 md:order-1 w-28 h-28 md:w-[120px]', false);
        $response->assertSee('order-2 md:order-2 flex-1 min-w-0 flex flex-col justify-center items-center md:items-start text-center md:text-left', false);
        $response->assertSee('md:ml-[1cm]', false);
        $response->assertSee('text-lg xl:text-xl font-extrabold text-[#1B2A4A]', false);
        $response->assertSee('flex flex-row md:flex-col items-center justify-center md:justify-between gap-3 md:gap-0 mx-auto md:mx-0 md:h-[120px] xl:h-[132px]', false);
        $response->assertSee('block md:hidden w-full mt-[0.5cm]', false);
        $response->assertSee('h-[215px] min-h-[215px]', false);
        $response->assertSee('hidden md:flex w-full flex-1 items-center mt-5', false);
        $response->assertSee($student->name);
        $response->assertSee($student->matric_no);
        $response->assertSee($student->email);
        $response->assertDontSee('border-t border-slate-100 my-4', false);
        $response->assertDontSee('border-t border-slate-100 my-5', false);
        $response->assertSee('cubic-bezier(0.22, 1, 0.36, 1)', false);
        $response->assertSee('requestAnimationFrame', false);
        $response->assertSee(($student->credit_score ?? 100) . '%');
        $response->assertSee('KREDIT');
        $response->assertDontSee('Permintaan Tempahan Makmal (W1 – W14)');
        $response->assertDontSee('Minggu paling kurang tempahan:');
        $response->assertDontSee('Bil. Tempahan / Minggu');
        $response->assertSee('pubBookingAreaGrad', false);
        $response->assertSee('pubBookingRevealClip', false);
        $response->assertSee('x-ref="bookingLine"', false);
        $response->assertSee('handlePointerMove($event)', false);
        $response->assertSee("activePoint.week + ' · ' + activePoint.value + ' tempahan'", false);
        $chartData = $response->viewData('bookingDemandChart');
        $this->assertSame(
            [1.2, 1.8, 1.6, 2.5, 2.3, 3.2, 3.0, 4.1, 3.8, 4.6, 4.4, 5.2, 5.6, 5.9],
            array_column($chartData['points'], 'value')
        );
        for ($w = 1; $w <= 14; $w++) {
            $response->assertSee('>W' . $w . '</text>', false);
        }
        $response->assertSee('lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4 h-full auto-rows-fr', false);
        $response->assertSee('SEDANG DIPINJAM');
        $response->assertSee('MENUNGGU KELULUSAN');
        $response->assertSee('SELESAI DIPULANGKAN');
        $response->assertSee('LEWAT (OVERDUE)');

        // 5. Removed blocks must not appear on Dashboard
        $response->assertDontSee('Pinjaman Pintar');
        $response->assertDontSee('Peralatan makmal, sedia bila anda perlu.');
        $response->assertDontSee('Imbas Pantas');
        $response->assertDontSee('Alat Tersedia');
        $response->assertDontSee('Pinjaman Aktif');
        $response->assertDontSee('Tutorial Mikro');
        $response->assertDontSee('Pinjaman Terkini');
        $response->assertDontSee('Akses Pantas');
        $response->assertDontSee('Lihat Semua Rekod');

        // 6. Core sidebar navigation remains intact
        $response->assertSee('Cari Alat');
        $response->assertSee('Sudut Ilmu');
        $response->assertSee('Imbas QR');
        $response->assertSee('Sejarah Pinjam');
    }
}
