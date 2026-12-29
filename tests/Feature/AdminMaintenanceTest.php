<?php

namespace Tests\Feature;

use App\Models\MaintenanceInspection;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminMaintenanceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_cik_mazlan_can_access_selenggaraan_alat_in_admin_layout_with_authentic_jfmb10_form(): void
    {
        $mazlan = User::where('username', 'cikmazlan')->firstOrFail();

        $res = $this->actingAs($mazlan)->get(route('admin.maintenance.index'));
        $res->assertStatus(200);

        // Stays strictly in Admin Layout (no student sidebar)
        $res->assertSee('ADMIN CONSOLE');
        $res->assertSee('Selenggaraan Alat');
        $res->assertDontSee('<span>Cari Alat</span>', false);
        $res->assertDontSee('<span>Isi Borang</span>', false);

        // Removed top header bar & record list panel
        $res->assertDontSee('+ Rekod Semakan Baharu');
        $res->assertDontSee('Eksport / Cetak PDF (JF/MB-10)');
        $res->assertDontSee('Senarai Rekod Semakan');
        $res->assertDontSee('Borang rasmi semakan peralatan makmal fizik');

        // Official JF/MB-10 structure & seeded sample values
        $res->assertSee('JF/MB-10');
        $res->assertSee('JABATAN FIZIK - FAKULTI SAINS DAN MATEMATIK');
        $res->assertSee('SEMAKAN PERALATAN MAKMAL');
        $res->assertSee('MULTIMETER DIGITAL');
        $res->assertSee('GWINSTEK');
        $res->assertSee('GDM-451');
        $res->assertSee('ME 3');
        $res->assertSee('ME 4');
        $res->assertSee('023-PO130600067-100007');
        $res->assertSee('023-PO130600067-100002');
        $res->assertSee('UM150470');
        $res->assertSee('UM150402');

        foreach (['ON/OFF', 'BATERI', 'BUZZER', 'AC TESTER', 'DC TESTER', 'RESISTANCE TEST', 'TEMPRETURE TEST'] as $col) {
            $res->assertSee($col);
        }

        // Signature block
        $res->assertSee('PEMERIKSA');
        $res->assertSee('PENGESAHAN');
        $res->assertSee('NOOR MAZLAN BIN MOHAMED');
        $res->assertSee('PENOLONG PEGAWAI SAINS');
        $res->assertSee('23\/3\/2025', false);
        $res->assertSee('2\/4\/2025', false);
    }

    public function test_admin_can_create_update_and_export_jfmb10_pdf(): void
    {
        $mazlan = User::where('username', 'cikmazlan')->firstOrFail();

        // Create new inspection record
        $create = $this->actingAs($mazlan)->post(route('admin.maintenance.store'), [
            'equipment_name' => 'OSILOSKOP DIGITAL',
            'brand' => 'TEKTRONIX',
            'model' => 'TBS1052B',
            'location' => 'ME 2',
            'initial_units' => 3,
            'inspected_date' => '18/12/2026',
            'inspector_name' => 'NOOR MAZLAN BIN MOHAMED',
        ]);
        $create->assertRedirect();

        $record = MaintenanceInspection::where('equipment_name', 'OSILOSKOP DIGITAL')->latest()->first();
        $this->assertNotNull($record);
        $this->assertCount(3, $record->items);

        // Update rows & check marks interactively
        $updatedItems = $record->items;
        $updatedItems[0]['checks']['BATERI'] = 'x';
        $updatedItems[0]['notes'] = 'Perlu ganti fius';

        $update = $this->actingAs($mazlan)->put(route('admin.maintenance.update', $record), [
            'document_code' => 'JF/MB-10',
            'equipment_name' => 'OSILOSKOP DIGITAL',
            'brand' => 'TEKTRONIX',
            'model' => 'TBS1052B',
            'location' => 'ME 2',
            'inspector_name' => 'NOOR MAZLAN BIN MOHAMED',
            'inspector_title' => 'PENOLONG PEGAWAI SAINS',
            'inspected_date' => '18/12/2026',
            'verifier_name' => 'DR. HASLINDA',
            'verifier_title' => 'PENYELARAS MAKMAL FIZIK FSM',
            'verified_date' => '20/12/2026',
            'items_json' => json_encode($updatedItems),
        ]);
        $update->assertRedirect(route('admin.maintenance.index', ['id' => $record->id]));

        $record->refresh();
        $this->assertSame('x', $record->items[0]['checks']['BATERI']);
        $this->assertSame('Perlu ganti fius', $record->items[0]['notes']);

        // Export genuine binary PDF (A4 Landscape JF/MB-10)
        $pdfRes = $this->actingAs($mazlan)->get(route('admin.maintenance.pdf', ['inspection' => $record, 'download' => 1]));
        $pdfRes->assertStatus(200);
        $pdfRes->assertHeader('Content-Type', 'application/pdf');
        $bytes = $pdfRes->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $bytes);
        $this->assertStringContainsString('%%EOF', $bytes);
        $this->assertStringContainsString('SEMAKAN PERALATAN MAKMAL', $bytes);
        $this->assertStringContainsString('OSILOSKOP DIGITAL', $bytes);
        $this->assertStringContainsString('TEMPRETURE TEST', $bytes);
        $this->assertStringContainsString('NOOR MAZLAN BIN MOHAMED', $bytes);
    }

    public function test_student_cannot_access_admin_selenggaraan_alat(): void
    {
        $student = User::where('role', 'student')->firstOrFail();

        $this->actingAs($student)
            ->get(route('admin.maintenance.index'))
            ->assertRedirect(route('dashboard'));
    }
}
