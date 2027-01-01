<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ImportStudentsCommandTest extends TestCase
{
    use DatabaseTransactions;

    public function test_import_students_command_imports_normalizes_faculties_and_is_idempotent(): void
    {
        $tmpCsv = tempnam(sys_get_temp_dir(), 'pub_students_test_');
        $csvContent = "\xEF\xBB\xBF" . implode("\n", [
            'name,username,matric_no,email,password_plain_initial,role,faculty,credit_score',
            'ALI BIN ABU,D20269991001,D20269991001,D20269991001@siswa.upsi.edu.my,D20269991001,student,Fakulti Sains Dan Matematik,100',
            'SITI BINTI AHMAD,D20269991002,D20269991002,D20269991002@siswa.upsi.edu.my,D20269991002,student,Fakulti Meta Tekonologi,100',
            'TAN MEI LING,D20269991003,D20269991003,D20269991003@siswa.upsi.edu.my,D20269991003,student,Fakulti Musik Dan Seni Persembahan,95',
            'INVALID ROW,D20269991004,D20269991004,not-an-email,D20269991004,student,Fakulti Pembangunan Manusia,100',
        ]);
        file_put_contents($tmpCsv, $csvContent);

        try {
            $this->artisan('pub:import-students', ['file' => $tmpCsv])
                ->expectsOutputToContain('Rekod baharu ditambah (created) : 3')
                ->expectsOutputToContain('Rekod di-skip                   : 1')
                ->assertExitCode(0);

            $u1 = User::where('matric_no', 'D20269991001')->first();
            $u2 = User::where('matric_no', 'D20269991002')->first();
            $u3 = User::where('matric_no', 'D20269991003')->first();

            $this->assertNotNull($u1);
            $this->assertSame('D20269991001', $u1->username);
            $this->assertSame('d20269991001@siswa.upsi.edu.my', $u1->email);
            $this->assertSame('Fakulti Sains dan Matematik', $u1->faculty);
            $this->assertSame('student', $u1->role);
            $this->assertTrue(Hash::check('D20269991001', $u1->password));

            $this->assertNotNull($u2);
            $this->assertSame('Fakulti Komputeran dan Meta-Teknologi', $u2->faculty);
            $this->assertTrue(Hash::check('D20269991002', $u2->password));

            $this->assertNotNull($u3);
            $this->assertSame('Fakulti Muzik dan Seni Persembahan', $u3->faculty);
            $this->assertSame(95, $u3->credit_score);

            // Re-running should update 3 records and create 0 duplicates
            $this->artisan('pub:import-students', ['file' => $tmpCsv])
                ->expectsOutputToContain('Rekod baharu ditambah (created) : 0')
                ->expectsOutputToContain('Rekod sedia ada dikemas kini    : 3')
                ->assertExitCode(0);

            // Verify actual Laravel login with matric_no as both username and password works
            $loginRes = $this->post('/login', [
                'username' => 'D20269991001',
                'password' => 'D20269991001',
            ]);
            $loginRes->assertRedirect(route('dashboard'));
            $this->assertAuthenticatedAs($u1);
        } finally {
            @unlink($tmpCsv);
        }
    }
}
