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

        // Assert floating headerless video modal with top-right X button & playback reset
        $response->assertSee('videoModalOpen');
        $response->assertSee('closeVideoModal()');
        $response->assertSee('currentTime = 0', false);
        $response->assertSee('absolute top-3 right-3 z-20', false);
        $response->assertSee('backdrop-blur-md');
        $response->assertDontSee('Cara penggunaan ' . $equipment->name_en);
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

    public function test_sudut_ilmu_tab_redirects_directly_to_random_complete_equipment_detail(): void
    {
        $this->assertFileDoesNotExist(resource_path('views/tutorials/index.blade.php'));

        $student = User::where('role', 'student')->first();
        $response = $this->actingAs($student)->get(route('tutorials.index'));

        $response->assertStatus(302);
        $targetUrl = $response->headers->get('Location');
        $this->assertNotNull($targetUrl);
        $this->assertMatchesRegularExpression('#/sudut-ilmu/\d+$#', $targetUrl);

        // Verify selected equipment is an active real-photo equipment with complete tutorial
        preg_match('#/sudut-ilmu/(\d+)$#', $targetUrl, $matches);
        $selectedId = (int) ($matches[1] ?? 0);
        $selectedEquipment = Equipment::with('tutorial')->find($selectedId);
        $this->assertNotNull($selectedEquipment);
        $this->assertTrue((bool) $selectedEquipment->is_available);
        $this->assertContains($selectedId, Equipment::realImageIds());
        $this->assertNotNull($selectedEquipment->tutorial);

        // Following redirect renders clean Sudut Ilmu detail page with Kembali ke Cari Alat
        $detail = $this->actingAs($student)->get($targetUrl);
        $detail->assertStatus(200);
        $detail->assertSee('Kembali ke Cari Alat');
        $detail->assertSee('Sudut Ilmu');
        $detail->assertDontSee('Sudut Ilmu & Perincian Instrumen');
        $detail->assertSee($selectedEquipment->name_en);
        $detail->assertSee($selectedEquipment->tutorial->title);
        $detail->assertSee('Pinjam Sekarang');

        // Ensure equipment description is NOT duplicated inside Tab 1 (FUNGSI) below tutorial title
        $html = $detail->getContent();
        $tab1Pos = strpos($html, "x-show=\"activeTab === 'fungsi'\"");
        $tab2Pos = strpos($html, "x-show=\"activeTab === 'spesifikasi'\"");
        $this->assertNotFalse($tab1Pos);
        $this->assertNotFalse($tab2Pos);
        $tab1Html = substr($html, $tab1Pos, $tab2Pos - $tab1Pos);
        $dupDesc = trim((string) ($selectedEquipment->tutorial->description ?? $selectedEquipment->description));
        if ($dupDesc !== '') {
            $this->assertStringNotContainsString($dupDesc, $tab1Html);
        }
    }
}

