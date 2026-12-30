<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use DatabaseTransactions;

    public function test_landing_page_renders_header_hero_and_three_column_footer(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->assertFileExists(public_path("images/hero/hero-{$i}.jpg"));
        }

        $response = $this->get('/');
        $response->assertStatus(200);

        // 1. Header logos without vertical dividers & 4 clean underline-only nav links (Home, PUB, Tutorial, Info Penting)
        $response->assertSee('images/logos/logo-kpt.png');
        $response->assertSee('images/logos/logo-upsi.png');
        $response->assertSee('images/logos/logo-upsi-100.jpeg');
        $response->assertSeeInOrder(['>Home<', '>PUB<', '>Tutorial<', '>Info Penting<'], false);
        $response->assertDontSee('>STEM UPSI<', false);
        $response->assertSee('border-b-2 border-[#6B1D2F]', false);
        $response->assertDontSee('bg-slate-100/90');
        $response->assertDontSee('Portal STEM UPSI');
        $response->assertSee('href="' . route('pub.entry') . '"', false);
        $response->assertSee('href="' . route('admin.login') . '"', false);

        // 2. Hero section: 5-slide unidirectional 4s auto-carousel, corporate overlay & 4 authentic historical era logos
        foreach (['era-sitc.png', 'era-mpsi.png', 'era-ipsi.png', 'era-upsi.png'] as $eraFile) {
            $this->assertFileExists(public_path("images/logos/{$eraFile}"));
            $response->assertSee("images/logos/{$eraFile}");
        }
        for ($i = 1; $i <= 5; $i++) {
            $response->assertSee("images/hero/hero-{$i}.jpg");
        }
        $response->assertSee('4000');
        $response->assertSee('nextSlide(false)', false);
        $response->assertSee('handleTransitionEnd()', false);
        $response->assertSee('upsi-hero-overlay', false);
        $response->assertSee('upsi-hero-section', false);
        $response->assertSee('flex items-start overflow-hidden', false);
        $response->assertSee('pt-20 pb-16 lg:pt-[90px] lg:pb-20', false);
        $response->assertSee('lg:gap-28', false);
        $response->assertDontSee('Papar slaid latar');
        $response->assertDontSee('Est. 1922');
        $response->assertDontSee('Evolusi Sejarah 100 Tahun UPSI');
        $response->assertSee('sm:w-[102px] sm:h-[102px] object-contain', false);
        $response->assertSee('WEBSITE');
        $response->assertSee('PINJAM UNTUK');
        $response->assertSee('BELAJAR <span class="text-amber-300">PUB</span>', false);
        $response->assertDontSee('PIONEER OF');
        $response->assertDontSee('EDUCATIONAL');
        $response->assertDontSee('EXCELLENCE');
        $response->assertSee('1922 – 1957');
        $response->assertSee('1957 – 1987');
        $response->assertSee('1987 – 1997');
        $response->assertSee('1997 – 2022');
        $response->assertSee('Masuk Sistem PUB student');
        $response->assertSee('Masuk Sistem PUB admin');

        // 2A. Full-width seamless Barisan Pentadbir FSM banner directly beneath hero
        $this->assertFileExists(public_path('images/sepanduk-barisan-pentadbir-fsm-v3.jpg'));
        $this->assertFileDoesNotExist(public_path('images/sepanduk-barisan-pentadbir-fsm-v2.jpg'));
        $this->assertFileDoesNotExist(public_path('images/sepanduk-barisan-pentadbir-fsm.jpg'));
        $this->assertFileDoesNotExist(public_path('images/barisan-pentadbir-fsm.jpg'));
        $response->assertSee('aria-label="Mengenal Barisan Pentadbir FSM"', false);
        $response->assertSee('images/sepanduk-barisan-pentadbir-fsm-v3.jpg');
        $response->assertSee('class="block w-full h-auto m-0 p-0"', false);

        // 2B. FSM Showcase Section (Enlarged FSM Logo + Side-by-Side Intro, Full-Width Video, Banner Slider & Google Maps Card)
        $response->assertDontSee('Selamat datang,');
        $response->assertDontSee('Fatin Umairah');
        $response->assertSee('images/logos/logo-fsm.jpeg');
        $response->assertSee('w-52 sm:w-60 lg:w-72 h-auto object-contain', false);
        $response->assertSee('Fakulti Sains dan Matematik (FSM) menawarkan program yang mengintegrasikan sains');
        $response->assertSee('videos/faculty-intro.mp4');
        $response->assertSee('Bunyi');
        $response->assertSee('images/banners/fsm-banner-1.jpg');
        $response->assertSee('images/banners/fsm-banner-2.jpg');
        $response->assertSee('Poster Sebelumnya');
        $response->assertSee('Poster Seterusnya');
        $response->assertSee('maps.google.com/maps?q=UPSI', false);
        $response->assertSee('UPSI | Kampus Sultan Azlan Shah, Proton City, 35900 Tanjong Malim, Perak');
        $response->assertSee('Open in Maps');

        // 3. Footer section (#F3F3F1) — Column 1 (Address & Contacts)
        $response->assertSee('bg-[#F3F3F1]', false);
        $response->assertSee('Sultan Idris Education University,');
        $response->assertSee('35900 Tanjong Malim, Perak');
        $response->assertSee('+605 – 450 6000');
        $response->assertSee('ccd@upsi.edu.my');
        $response->assertSee('Undergraduate');
        $response->assertSee('+605-450 7046 / 7049 / 7048 / 7072 / 7058 / 7092 / 7056');
        $response->assertSee('akademik@upsi.edu.my');
        $response->assertSee('kemasukan.bhea@upsi.edu.my');
        $response->assertSee('Postgraduate');
        $response->assertSee('+605 – 450 5480 / 5482 / 5485');
        $response->assertSee('ips@upsi.edu.my');
        $response->assertSee('admission.ips@upsi.edu.my');
        $response->assertSee('Security Division');
        $response->assertSee('+605 – 450 6999 / 7599 / 7999');

        // Column 2 (Quick Links & Mall)
        foreach ([
            'Expert@UPSI', 'LOGIN@UPSI', 'MyUPSI Portal', "Staff's Email",
            'MyGURU', 'e-Maklumbalas', '100 Pakar Runding', '100 Produk Inovasi Bitara',
            'UDRep', 'Library', 'MOOC', 'i-Care',
            'e-Payment@UPSI', 'Press Mall', 'Merchandise', 'InnoMART',
            'Scholars Suites', 'Sport Bowl', 'Adventure Park', 'Glamping Park', 'FTVInc',
        ] as $item) {
            $response->assertSee($item);
        }

        // Column 3 (Keep Update & GOV. Links)
        foreach ([
            'Photo Gallery', 'UPSI TV', 'e-Pena', 'Buletin INSPIRASI', 'Event & Info',
            'KPT', 'MyGOV Portal', 'Sitemap',
        ] as $item) {
            $response->assertSee($item);
        }
    }

    public function test_pub_entry_route_redirects_cleanly_by_auth_and_role(): void
    {
        // Guest -> /login
        $this->get(route('pub.entry'))->assertRedirect(route('login'));

        // Student -> /dashboard
        $student = User::where('role', 'student')->first();
        $this->assertNotNull($student);
        $this->actingAs($student)->get(route('pub.entry'))->assertRedirect(route('dashboard'));

        // Admin -> /admin/dashboard
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);
        $this->actingAs($admin)->get(route('pub.entry'))->assertRedirect(route('admin.dashboard'));
    }
}
