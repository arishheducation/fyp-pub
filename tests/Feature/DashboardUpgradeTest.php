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

        // 2. Auto-slider banner (4000ms) with seamless unidirectional infinite loop & zero letterboxing
        $response->assertSee('images/banners/fsm-banner-1.jpg');
        $response->assertSee('images/banners/fsm-banner-2.jpg');
        $response->assertSee('4000');
        $response->assertSee('nextSlide(false)', false);
        $response->assertSee('handleTransitionEnd()', false);
        $response->assertSee('aspect-[992/568] rounded-2xl overflow-hidden', false);
        $response->assertSee('min-w-full shrink-0', false);
        $response->assertSee('w-full h-full block object-cover object-center', false);
        $response->assertDontSee('min-h-80 lg:min-h-96', false);
        $response->assertSee('Poster Sebelumnya');
        $response->assertSee('Poster Seterusnya');

        // Removed repetitive header/section subtitles
        $response->assertDontSee('Portal rasmi hebahan, video korporat, dan lokasi Fakulti Sains dan Matematik, UPSI.');
        $response->assertDontSee('Sorotan &amp; Hebahan FSM UPSI', false);
        $response->assertDontSee('Poster rasmi dan aktiviti semasa Fakulti Sains dan Matematik, UPSI.');

        // 3. Compact top-aligned greeting + tight float-left FSM logo (matches 3 lines) + justified Malay description + Autoplay video
        $this->assertFileExists(public_path('fonts/dancing-script-700.woff2'));
        $response->assertSee('Selamat datang,');
        $response->assertSee('gap-6 lg:gap-7 items-start', false);
        $response->assertSee('max-w-xl text-xs lg:text-[13px] leading-snug text-slate-600 text-justify hyphens-none flow-root', false);
        $response->assertSee('float-left mr-3 mb-0 pb-0 mt-0.5 block leading-none h-15 lg:h-16 w-auto object-contain', false);
        $response->assertSee('font-greeting-script text-5xl lg:text-[56px] font-bold text-slate-900 tracking-[0.06em]', false);
        $response->assertSee('block font-serif text-3xl lg:text-[42px] font-bold text-[#1B2A4A] tracking-[0.05em]', false);
        $response->assertSee('Fakulti Sains dan Matematik (FSM) menawarkan program yang mengintegrasikan sains, matematik, pendidikan, penyelidikan, dan teknologi baharu');
        $response->assertSee('Melalui pengajaran inovatif, kolaborasi antara disiplin, penerokaan saintifik, dan penglibatan dunia sebenar, FSM memperkasa pelajar');
        $response->assertSee('videos/faculty-intro.mp4');
        $response->assertSee('<video', false);
        $response->assertSee('aspect-video rounded-2xl overflow-hidden bg-slate-950', false);
        $response->assertSee('autoplay', false);
        $response->assertSee('muted', false);
        $response->assertSee('loop', false);
        $response->assertSee('playsinline', false);
        $response->assertDontSee('poster=', false);
        $response->assertDontSee('Video Korporat FSM');
        $response->assertDontSee('Nurturing Creative Minds</span>', false);
        $response->assertDontSee('Makmal Fizik Moden');
        $response->assertDontSee('Terokai Sudut Ilmu Makmal');

        $greetingHeadingPos = strpos($html, '<h1 class="leading-tight">');
        $videoPos = strpos($html, '<video');
        $sliderPos = strpos($html, 'aria-label="Poster & Hebahan Fakulti Sains dan Matematik"');

        $this->assertNotFalse($greetingHeadingPos);
        $this->assertNotFalse($videoPos);
        $this->assertNotFalse($sliderPos);
        $this->assertLessThan($videoPos, $greetingHeadingPos);
        $this->assertLessThan($sliderPos, $videoPos);

        // 4. Full-height Interactive Google Maps location card aligned flush with slider bottom
        $response->assertSee('lg:col-span-7 w-full flex flex-col', false);
        $response->assertSee('lg:col-span-5 bg-white rounded-2xl', false);
        $response->assertSee('flex-1 min-h-56 lg:min-h-0 rounded-t-2xl overflow-hidden bg-slate-100', false);
        $response->assertDontSee('Lokasi Kampus &amp; Fakulti', false);
        $response->assertSee('UPSI | Kampus Sultan Azlan Shah, Proton City, 35900 Tanjong Malim, Perak');
        $response->assertSee('Open in Maps');
        $response->assertSee('maps.google.com/maps');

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
