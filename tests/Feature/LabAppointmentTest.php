<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\LabAppointment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LabAppointmentTest extends TestCase
{
    use DatabaseTransactions;

    public function test_isi_borang_page_reflects_fixed_cik_mazlan_two_lab_options_and_enlarged_alert_card(): void
    {
        $student = User::where('role', 'student')->first();
        $this->assertNotNull($student);

        $response = $this->actingAs($student)->get('/isi-borang');
        $response->assertStatus(200);

        $html = $response->getContent();
        $imbasQrPos = strpos($html, '<span>Imbas QR</span>');
        $isiBorangPos = strpos($html, '<span>Isi Borang</span>');
        $sejarahPos = strpos($html, '<span>Sejarah Pinjam</span>');

        $this->assertNotFalse($imbasQrPos);
        $this->assertNotFalse($isiBorangPos);
        $this->assertNotFalse($sejarahPos);
        $this->assertLessThan($isiBorangPos, $imbasQrPos);
        $this->assertLessThan($sejarahPos, $isiBorangPos);

        // Read-only auto-populated student identity (without removed header & verified pill badge)
        $response->assertSee($student->name);
        $response->assertSee($student->username);
        $response->assertSee($student->email);
        $response->assertDontSee('Maklumat Pemohon (Automatik)');
        $response->assertDontSee('Disahkan · Akaun Log Masuk');

        // 1. Fixed Encik Noor Mazlan, no interactive coordinator selection & no Dr. Haslinda in form/body
        $response->assertSee('Encik Noor Mazlan');
        $response->assertSee('Encik Noor Mazlan Bin Mohamed');
        $response->assertSee('Penolong Pegawai Sains C5');
        $response->assertSee('Permohonan akan dihantar terus kepada');
        $response->assertDontSee('Cik Mazlan');
        $response->assertDontSee('Pilih Pembantu Makmal / Penyelaras');
        $response->assertDontSee('name="coordinator_name"', false);
        $mainStart = strpos($html, '<main');
        $this->assertNotFalse($mainStart);
        $this->assertStringNotContainsString('Dr. Haslinda', substr($html, $mainStart));

        // 2. Exactly 2 lab options + conditional equipment dropdown from equipments catalog
        $response->assertSee('Penggunaan Makmal dan Bengkel');
        $response->assertSee('Peminjaman Alatan Makmal');
        $response->assertDontSee('Makmal Fizik Am &amp; Pengukuran', false);
        $response->assertSee('Pilih Alatan Makmal');
        $response->assertSee('Kuantiti (Unit)');

        $sampleEquipment = Equipment::where('status', 'Available')->where('is_available', true)->first();
        $this->assertNotNull($sampleEquipment);
        $response->assertSee($sampleEquipment->name_en);

        // 3. Removed Gambar 2 & Gambar 3 blocks
        $response->assertDontSee('Mohon temu janji penggunaan makmal fizik bersama pembantu makmal atau penyelaras bertugas.');
        $response->assertDontSee('Borang Permohonan Penggunaan Makmal');
        $response->assertDontSee('Status Temu Janji Saya');
        $response->assertDontSee('Belum ada permohonan temu janji');

        // 4. Clean corporate white operating hours card with enlarged Cik Mazlan at top & no flashy badges/gradients
        $response->assertDontSee('Perhatian Penting');
        $response->assertDontSee('border-amber-400/90');
        $response->assertSee('bg-white rounded-2xl border border-slate-200 shadow-sm', false);
        $response->assertSee('sm:w-28 sm:h-[138px]', false);
        $response->assertSeeInOrder(['Penerima Permohonan Tetap', 'Encik Noor Mazlan', 'Encik Noor Mazlan Bin Mohamed', 'Waktu Operasi Makmal Fizik FSM']);
        $response->assertSee('8:00 pagi – 5:00 petang');
        $response->assertSee('1:00 – 2:00 petang');
        $response->assertSee('Tujuan Penggunaan Makmal');
        $response->assertDontSee('Tujuan / Aktiviti Penggunaan Makmal');
        $response->assertSee('Hantar Temu Janji');
        $response->assertDontSee('M12 19l9 2-9-18-9 18 9-2zm0 0v-8');
    }

    public function test_student_can_submit_lab_usage_appointment_assigned_automatically_to_cik_mazlan(): void
    {
        $student = User::where('role', 'student')->first();
        $this->assertNotNull($student);

        $tomorrow = now()->addDay()->format('Y-m-d');

        $response = $this->actingAs($student)->post('/isi-borang', [
            'lab_name' => 'Penggunaan Makmal dan Bengkel',
            'appointment_date' => $tomorrow,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'purpose' => 'Menjalankan eksperimen pembiasan cahaya di makmal fizik.',
        ]);

        $response->assertRedirect(route('appointments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('lab_appointments', [
            'user_id' => $student->id,
            'coordinator_name' => 'Encik Noor Mazlan',
            'lab_name' => 'Penggunaan Makmal dan Bengkel',
            'equipment_id' => null,
            'equipment_quantity' => null,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => 'Menunggu Kelulusan',
        ]);
    }

    public function test_student_can_submit_equipment_loan_appointment_with_selected_equipment_and_quantity(): void
    {
        $student = User::where('role', 'student')->first();
        $equipment = Equipment::where('status', 'Available')->where('is_available', true)->get()
            ->first(fn (Equipment $eq) => $eq->available_quantity >= 1);

        $this->assertNotNull($student);
        $this->assertNotNull($equipment);

        $tomorrow = now()->addDay()->format('Y-m-d');

        // Missing equipment_id when Peminjaman Alatan Makmal is selected should fail validation
        $missingEq = $this->actingAs($student)
            ->from('/isi-borang')
            ->post('/isi-borang', [
                'lab_name' => 'Peminjaman Alatan Makmal',
                'appointment_date' => $tomorrow,
                'start_time' => '09:00',
                'end_time' => '11:00',
                'purpose' => 'Pinjaman radas untuk kajian FYP.',
            ]);
        $missingEq->assertRedirect('/isi-borang');
        $missingEq->assertSessionHasErrors(['equipment_id', 'equipment_quantity']);

        // Valid equipment loan submission succeeds
        $ok = $this->actingAs($student)->post('/isi-borang', [
            'lab_name' => 'Peminjaman Alatan Makmal',
            'equipment_id' => $equipment->id,
            'equipment_quantity' => 1,
            'appointment_date' => $tomorrow,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'purpose' => 'Pinjaman radas untuk kajian FYP.',
        ]);

        $ok->assertRedirect(route('appointments.index'));
        $ok->assertSessionHas('success');

        $this->assertDatabaseHas('lab_appointments', [
            'user_id' => $student->id,
            'coordinator_name' => 'Encik Noor Mazlan',
            'lab_name' => 'Peminjaman Alatan Makmal',
            'equipment_id' => $equipment->id,
            'equipment_quantity' => 1,
            'status' => 'Menunggu Kelulusan',
        ]);
    }

    public function test_validation_rejects_end_time_before_start_time(): void
    {
        $student = User::where('role', 'student')->first();

        $response = $this->actingAs($student)
            ->from('/isi-borang')
            ->post('/isi-borang', [
                'lab_name' => 'Penggunaan Makmal dan Bengkel',
                'appointment_date' => now()->addDay()->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '12:00',
                'purpose' => 'Ujian kalorimeter makmal.',
            ]);

        $response->assertRedirect('/isi-borang');
        $response->assertSessionHasErrors('end_time');
    }

    public function test_student_can_cancel_own_pending_appointment_only(): void
    {
        $students = User::where('role', 'student')->take(2)->get();
        $this->assertCount(2, $students);

        $appointment = LabAppointment::create([
            'user_id' => $students[0]->id,
            'coordinator_name' => 'Cik Mazlan',
            'lab_name' => 'Penggunaan Makmal dan Bengkel',
            'appointment_date' => now()->addDays(2)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'purpose' => 'Ujian osiloskop bagi projek FYP.',
            'status' => 'Menunggu Kelulusan',
        ]);

        // Another student cannot cancel it
        $forbidden = $this->actingAs($students[1])->delete(route('appointments.destroy', $appointment));
        $forbidden->assertStatus(403);

        // Owner can cancel pending appointment
        $ok = $this->actingAs($students[0])->delete(route('appointments.destroy', $appointment));
        $ok->assertRedirect(route('appointments.index'));
        $this->assertDatabaseMissing('lab_appointments', ['id' => $appointment->id]);
    }
}
