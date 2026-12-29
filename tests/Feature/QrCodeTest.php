<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class QrCodeTest extends TestCase
{
    use DatabaseTransactions;

    protected User $student;
    protected User $admin;
    protected Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::where('role', 'student')->first() ?? User::factory()->create(['role' => 'student']);
        $this->admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $this->equipment = Equipment::where('code', 'PHY-1001')->first() ?? Equipment::first();
    }

    public function test_sudut_ilmu_resolves_by_numeric_id(): void
    {
        $response = $this->actingAs($this->student)->get("/sudut-ilmu/{$this->equipment->id}");
        $response->assertStatus(200);
        $response->assertSee($this->equipment->name_en);
    }

    public function test_sudut_ilmu_resolves_by_inventory_code(): void
    {
        $response = $this->actingAs($this->student)->get("/sudut-ilmu/{$this->equipment->code}");
        $response->assertStatus(200);
        $response->assertSee($this->equipment->name_en);
    }

    public function test_sudut_ilmu_resolves_by_slug(): void
    {
        $response = $this->actingAs($this->student)->get("/sudut-ilmu/{$this->equipment->slug}");
        $response->assertStatus(200);
        $response->assertSee($this->equipment->name_en);
    }

    public function test_equipment_alias_routes_work(): void
    {
        $response1 = $this->actingAs($this->student)->get("/equipments/{$this->equipment->slug}");
        $response1->assertStatus(200);
        $response1->assertSee($this->equipment->name_en);

        $response2 = $this->actingAs($this->student)->get("/equipment/{$this->equipment->code}");
        $response2->assertStatus(200);
        $response2->assertSee($this->equipment->name_en);
    }

    public function test_qr_scanner_search_by_inventory_code_redirects_to_sudut_ilmu(): void
    {
        $response = $this->actingAs($this->student)->post('/imbas-qr/carian', [
            'inventory_code' => $this->equipment->code,
        ]);

        $response->assertRedirect(route('tutorials.show', $this->equipment->id));
        $response->assertSessionHas('success');
    }

    public function test_qr_scanner_search_by_url_redirects_to_sudut_ilmu(): void
    {
        $url = url('/sudut-ilmu/' . $this->equipment->id);
        $response = $this->actingAs($this->student)->post('/imbas-qr/carian', [
            'inventory_code' => $url,
        ]);

        $response->assertRedirect(route('tutorials.show', $this->equipment->id));
        $response->assertSessionHas('success');
    }

    public function test_qr_scanner_search_by_slug_redirects_to_sudut_ilmu(): void
    {
        $response = $this->actingAs($this->student)->post('/imbas-qr/carian', [
            'inventory_code' => $this->equipment->slug,
        ]);

        $response->assertRedirect(route('tutorials.show', $this->equipment->id));
        $response->assertSessionHas('success');
    }

    public function test_qr_scanner_search_by_relative_path_redirects_to_sudut_ilmu(): void
    {
        $response = $this->actingAs($this->student)->post('/imbas-qr/carian', [
            'inventory_code' => '/sudut-ilmu/' . $this->equipment->code,
        ]);

        $response->assertRedirect(route('tutorials.show', $this->equipment->id));
        $response->assertSessionHas('success');
    }

    public function test_qr_scanner_search_with_invalid_code_returns_error(): void
    {
        $response = $this->actingAs($this->student)->post('/imbas-qr/carian', [
            'inventory_code' => 'INVALID-99999-XYZ',
        ]);

        $response->assertSessionHas('error');
    }

    public function test_admin_can_access_pusat_kod_qr(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/pusat-qr');
        $response->assertStatus(200);
        $response->assertSee('Pusat Kod QR');
        $response->assertSee($this->equipment->code);
        $response->assertSee('Cetak Semua Kod QR (Lembaran A4)');
        $response->assertDontSee('Jumlah Kod QR');
        $response->assertDontSee('Format Destinasi');
        $response->assertDontSee('Format Cetakan');
        $response->assertDontSee('PENGURUSAN KOD QR');
        $response->assertDontSee('Makmal Fizik FSM UPSI');
        $response->assertDontSee('Jana, pantau dan cetak pelekat kod QR resolusi tinggi');
    }

    public function test_admin_can_access_print_view(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/pusat-qr/cetak');
        $response->assertStatus(200);
        $response->assertSee('Mod Cetakan Pelekat A4');
        $response->assertSee($this->equipment->code);
        $response->assertSee('Imbas untuk panduan');
    }

    public function test_student_cannot_access_admin_pusat_kod_qr(): void
    {
        $response = $this->actingAs($this->student)->get('/admin/pusat-qr');
        $response->assertRedirect(route('dashboard'));
    }
}
