<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TutorialVideoTest extends TestCase
{
    use DatabaseTransactions;

    public function test_equipment_model_provides_video_accessors(): void
    {
        $equipment = Equipment::where('code', 'PHY-1001')->first();
        $this->assertNotNull($equipment);

        // Test slug derivation
        $this->assertEquals('micrometer', $equipment->slug);

        // Test local video url
        $this->assertEquals('/videos/equipments/micrometer.mp4', $equipment->local_video_url);

        // Test local video detection method
        $this->assertIsBool($equipment->hasLocalVideo());

        // Test YouTube video ID extraction if tutorial_link is set
        $this->assertEquals('i9bWbWvY7e0', $equipment->youtube_video_id);
        $this->assertStringContainsString('https://www.youtube-nocookie.com/embed/i9bWbWvY7e0', $equipment->youtube_embed_url);
    }

    public function test_tutorial_page_renders_video_button_and_modal(): void
    {
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('code', 'PHY-1001')->first();

        $response = $this->actingAs($student)->get("/sudut-ilmu/{$equipment->id}");
        $response->assertStatus(200);

        // Clean header: Kembali ke Cari Alat + "Sudut Ilmu" only (subtitle removed)
        $response->assertSee('Kembali ke Cari Alat');
        $response->assertSee('Sudut Ilmu');
        $response->assertDontSee('Sudut Ilmu & Perincian Instrumen');
        $response->assertDontSee('Panduan terperinci fungsi amali, spesifikasi teknikal, dan langkah keselamatan penggunaan makmal.');

        // Assert interactive video poster card with iOS glassmorphism play trigger
        $response->assertSee('Tonton Video Tutorial');
        $response->assertSee('openVideoModal()');
        $response->assertSee('Poster Video ' . $equipment->name_en);

        // Assert modal elements exist
        $response->assertSee('videoModalOpen');
        $response->assertSee('closeVideoModal()');
        $response->assertSee('backdrop-blur-md');
        $response->assertSee('Cara penggunaan ' . $equipment->name_en);
        $response->assertDontSee('Pemain Video Tempatan:');
        $response->assertDontSee('<iframe', false);
    }

    public function test_local_video_player_renders_html5_source(): void
    {
        $equipment = Equipment::where('code', 'PHY-1001')->first();
        $this->assertTrue($equipment->hasLocalVideo());

        $student = User::where('role', 'student')->first();
        $response = $this->actingAs($student)->get("/sudut-ilmu/{$equipment->id}");
        $response->assertStatus(200);

        // Clean header: Kembali ke Cari Alat + "Sudut Ilmu" only (subtitle removed)
        $response->assertSee('Kembali ke Cari Alat');
        $response->assertSee('Sudut Ilmu');
        $response->assertDontSee('Sudut Ilmu & Perincian Instrumen');
        $response->assertDontSee('Panduan terperinci fungsi amali, spesifikasi teknikal, dan langkah keselamatan penggunaan makmal.');

        // Verify HTML5 video tag with local source
        $response->assertSee('<video x-ref="videoPlayer"', false);
        $response->assertSee('controls', false);
        $response->assertSee('<source src="' . asset('videos/equipments/' . $equipment->slug . '.mp4') . '" type="video/mp4">', false);
        // Verify no YouTube iframe
        $response->assertDontSee('<iframe', false);
    }

    public function test_sudut_ilmu_index_supports_mobile_layout_categories_safe_overlays_and_9_per_page(): void
    {
        $student = User::where('role', 'student')->first();
        $response = $this->actingAs($student)->get('/sudut-ilmu');
        $response->assertStatus(200);

        $tutorials = $response->viewData('tutorials');
        $this->assertCount(9, $tutorials);

        // Verify mobile 1-column full cards + desktop md:grid-cols-2 lg:grid-cols-3 preserved
        $response->assertSee('grid-cols-1 md:grid-cols-2 lg:grid-cols-3', false);
        $response->assertSee('flex-nowrap', false);
        $response->assertSee('whitespace-nowrap', false);
        $response->assertSee('hidden pointer-events-none', false);
        $response->assertSee('Navigasi Halaman Sudut Ilmu', false);
        $response->assertSee('bg-[#1B2A4A]', false);

        // Verify sort & page 2 work cleanly
        $page2 = $this->actingAs($student)->get('/sudut-ilmu?page=2&sort=title_asc');
        $page2->assertStatus(200);
        $this->assertCount(9, $page2->viewData('tutorials'));
    }
}

