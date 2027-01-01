<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CreditPenalty;
use App\Models\Equipment;
use App\Models\LabAppointment;
use App\Models\Loan;
use App\Models\Tutorial;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Categories & 50 Equipments
        $this->call(EquipmentSeeder::class);

        // 2. Seed Default Demo Users
        // Admin Access 1: username "admin", password "1" (Dr. Haslinda)
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Dr. Haslinda',
                'email' => 'haslinda@upsi.edu.my',
                'password' => Hash::make('1'),
                'role' => 'admin',
                'credit_score' => 100,
                'phone' => '+6012-3456789',
                'department' => 'Pentadbir Makmal Fizik - Pensyarah Kanan FSM',
            ]
        );

        // Admin Access 2: username "cikmazlan", password "1" (Encik Noor Mazlan — Penolong Pegawai Sains C5)
        $adminMazlan = User::updateOrCreate(
            ['username' => 'cikmazlan'],
            [
                'name' => 'Encik Noor Mazlan',
                'email' => 'noormazlan@upsi.edu.my',
                'password' => Hash::make('1'),
                'role' => 'admin',
                'credit_score' => 100,
                'phone' => '015-4879 7311',
                'department' => 'Penolong Pegawai Sains C5 (Makmal Fizik FSM)',
                'profile_photo' => '/images/avatars/pegawai_noormazlan.png',
            ]
        );

        // Student Access: username "D20231106469" (or student), password "1" (Fatin Umairah)
        $student1 = User::updateOrCreate(
            ['id' => 2],
            [
                'username' => 'D20231106469',
                'name' => 'Fatin Umairah',
                'email' => 'fatin@siswa.upsi.edu.my',
                'password' => Hash::make('1'),
                'role' => 'student',
                'credit_score' => 95,
                'phone' => '+6011-2345678',
                'department' => 'Ijazah Sarjana Muda Pendidikan (Fizik)',
                'profile_photo' => '/images/profiles/fatin.jpg',
            ]
        );

        // Additional Student 2: Muhammad Adam (D20231008721, Credit Score 85 - Amaran)
        $student2 = User::updateOrCreate(
            ['username' => 'D20231008721'],
            [
                'name' => 'Muhammad Adam',
                'email' => 'adam@siswa.upsi.edu.my',
                'password' => Hash::make('1'),
                'role' => 'student',
                'credit_score' => 85,
                'phone' => '+6013-9876543',
                'department' => 'Ijazah Sarjana Muda Sains (Fizik Instrumentasi)',
            ]
        );

        // Additional Student 3: Siti Hajar (D20241003662, Credit Score 65 - Berisiko)
        $student3 = User::updateOrCreate(
            ['username' => 'D20241003662'],
            [
                'name' => 'Siti Hajar',
                'email' => 'hajar@siswa.upsi.edu.my',
                'password' => Hash::make('1'),
                'role' => 'student',
                'credit_score' => 65,
                'phone' => '+6017-8899001',
                'department' => 'Ijazah Sarjana Muda Pendidikan (Sains)',
            ]
        );

        // Additional Student 4: Muhammad Arif (D20241012345, Credit Score 100)
        $student4 = User::updateOrCreate(
            ['username' => 'D20241012345'],
            [
                'name' => 'Muhammad Arif',
                'email' => 'arif@siswa.upsi.edu.my',
                'password' => Hash::make('1'),
                'role' => 'student',
                'credit_score' => 100,
                'phone' => '+6019-1234567',
                'department' => 'Ijazah Sarjana Muda Sains (Fizik)',
            ]
        );

        // 3. Seed Tutorials (Sudut Ilmu)
        $micrometer = Equipment::where('code', 'PHY-1001')->first();
        if ($micrometer) {
            Tutorial::updateOrCreate(
                ['equipment_id' => $micrometer->id],
                [
                    'title' => 'Kenali fungsi Tolok Skru Mikrometer',
                    'subtitle' => 'Tolok Skru Mikrometer',
                    'description' => 'Micrometer Screw Gauge (Tolok Skru Mikrometer) ialah radas makmal fizik untuk eksperimen pengukuran yang tepat dan selamat.',
                    'content_main_function' => [
                        ['title' => 'Menghasilkan bacaan kuantitatif yang tepat', 'desc' => 'Fungsi teras yang digunakan dalam eksperimen makmal untuk mengukur ketebalan wayar dan helaian kertas secara konsisten.'],
                        ['title' => 'Membantu mengurangkan ralat eksperimen', 'desc' => 'Direka untuk sambungan yang cepat dan konsisten. Mekanisme ratchet memastikan daya tekanan seragam.'],
                        ['title' => 'Sesuai untuk pengukuran makmal berulang', 'desc' => 'Sesuai untuk pembelajaran fizik asas, penentukuran dan penghasilan prototaip pelajar.'],
                    ],
                    'content_specifications' => [
                        ['label' => 'Kejituan / Ketepatan', 'value' => '0.01 mm (0.001 cm)'],
                        ['label' => 'Julat Pengukuran', 'value' => '0 – 25 mm'],
                        ['label' => 'Bahan Binaan', 'value' => 'Keluli Tahan Karat & Pemegang Enamel'],
                        ['label' => 'Jenis Skala', 'value' => 'Skala Utama & Skala Bidal'],
                        ['label' => 'Piawaian Makmal', 'value' => 'ISO 3611 / DIN 863 Makmal UPSI']
                    ],
                    'content_usage' => [
                        ['step' => 'Langkah 1: Semakan Ralat Sifar', 'detail' => 'Bersihkan permukaan andas dan spindel. Putar ratchet sehingga andas bertemu perlahan sehingga berbunyi 2-3 klik.'],
                        ['step' => 'Langkah 2: Meletakkan Objek Ujian', 'detail' => 'Letakkan objek secara tegak di tengah-tengah antara andas dan spindel.'],
                        ['step' => 'Langkah 3: Menggunakan Tombol Ratchet', 'detail' => 'Sentiasa gunakan tombol ratchet untuk mengetatkan sentuhan akhir bagi mengelakkan ralat tekanan.'],
                        ['step' => 'Langkah 4: Mengambil Bacaan & Rekod', 'detail' => 'Kunci tuil pengetat. Ambil bacaan skala utama ditambah skala bidal dikali 0.01mm.']
                    ],
                    'image' => '/images/equipments/micrometer.jpg',
                    'read_duration' => '2 min baca',
                    'difficulty_level' => 'Asas',
                ]
            );
        }

        $vernier = Equipment::where('code', 'PHY-1002')->first();
        if ($vernier) {
            Tutorial::updateOrCreate(
                ['equipment_id' => $vernier->id],
                [
                    'title' => 'Teknik Pengukuran Jitu Angkup Vernier',
                    'subtitle' => 'Angkup Vernier',
                    'description' => 'Panduan komprehensif menggunakan rahang luar, rahang dalam, dan ekor pengukur kedalaman Angkup Vernier 0.05mm.',
                    'content_main_function' => [
                        ['title' => 'Pengukuran Pelbagai Dimensi Objek', 'desc' => 'Dapat mengukur diameter luar silinder, diameter dalam tiub uji serta kedalaman lubang.'],
                        ['title' => 'Skala Vernier Dwi-Metrik', 'desc' => 'Menyediakan ketepatan sehingga 0.05 mm yang jauh lebih teliti berbanding pembaris biasa.'],
                    ],
                    'content_specifications' => [
                        ['label' => 'Ketepatan Skala', 'value' => '0.05 mm'],
                        ['label' => 'Julat Maksimum', 'value' => '0 – 150 mm'],
                    ],
                    'content_usage' => [
                        ['step' => 'Langkah 1: Ralat Sifar', 'detail' => 'Tutup rahang sepenuhnya dan semak penjajaran sifar vernier.'],
                        ['step' => 'Langkah 2: Bacaan Skala', 'detail' => 'Ambil bacaan skala utama sebelum sifar vernier dan cari garisan yang sejajar.']
                    ],
                    'image' => '/images/equipments/vernier.jpg',
                    'read_duration' => '3 min baca',
                    'difficulty_level' => 'Asas',
                ]
            );
        }

        // Seed tutorials for all other laboratory equipments so that every equipment has a matching tutorial
        // where id == equipment_id to eliminate any ID mismatch
        $allEquipments = Equipment::all();
        foreach ($allEquipments as $eq) {
            if ($eq->id === 1 || $eq->id === 2) {
                continue;
            }
            Tutorial::updateOrCreate(
                ['equipment_id' => $eq->id],
                [
                    'id' => $eq->id,
                    'title' => 'Kenali fungsi ' . $eq->name_ms,
                    'subtitle' => $eq->name_en . ' (' . $eq->code . ')',
                    'description' => $eq->name_en . ' (' . $eq->name_ms . ') ialah radas makmal fizik UPSI untuk eksperimen dan sukatan amali berkejituan tinggi.',
                    'content_main_function' => [
                        ['title' => 'Fungsi Utama Instrumen', 'desc' => 'Digunakan dalam amali dan penyelidikan makmal fizik bagi sukatan tepat.'],
                        ['title' => 'Ketepatan & Penentukuran Standard', 'desc' => $eq->spec ?? 'Peralatan makmal standard sukatan FSM UPSI.'],
                        ['title' => 'Aplikasi Eksperimen Fizik', 'desc' => 'Menyokong penyelidikan dalam sukatan fizik, pemalar asas dan verifikasi hukum saintifik.'],
                    ],
                    'content_specifications' => [
                        ['label' => 'Spesifikasi Teknikal', 'value' => $eq->spec ?? 'Standard Makmal Fizik UPSI'],
                        ['label' => 'Lokasi Rak', 'value' => $eq->location ?? 'Rak Makmal Fizik'],
                        ['label' => 'Kod Inventori', 'value' => $eq->code],
                        ['label' => 'Piawaian Makmal', 'value' => 'Piawaian Makmal Fizik FSM UPSI'],
                    ],
                    'content_usage' => [
                        ['step' => 'Langkah 1: Semakan Kondisi & Kalibrasi Sifar', 'detail' => 'Periksa instrumen sebelum memulakan eksperimen bagi memastikan tiada kerosakan fizikal dan tiada ralat sifar.'],
                        ['step' => 'Langkah 2: Pengendalian Eksperimen & Sukatan', 'detail' => $eq->usage_instructions ?? 'Kendalikan radas dengan cermat mengikut panduan pensyarah dan pastikan kedudukan mata berserenjang dengan skala.'],
                        ['step' => 'Langkah 3: Pembersihan, Penutupan & Pemulangan', 'detail' => 'Bersihkan radas selepas penggunaan, simpan aksesori dalam bekas asal dan pulangkan ke lokasi rak simpanan tepat pada waktunya.'],
                    ],
                    'image' => $eq->image,
                    'read_duration' => '3 min baca',
                    'difficulty_level' => 'Asas',
                ]
            );
        }

        // 4. Seed Pending Loans Matching Screenshot 1 (Pengesahan Pinjaman)
        // REQ-3041: Fatin Umairah (D20231106469) -> Micrometer Screw Gauge (2 unit)
        $loanPending1 = Loan::create([
            'user_id' => $student1->id,
            'equipment_id' => $micrometer ? $micrometer->id : 1,
            'quantity' => 2,
            'status' => 'Pending',
            'loan_date' => Carbon::parse('2026-04-16 10:32:00'),
            'return_date' => Carbon::parse('2026-04-19 17:00:00'),
            'purpose' => 'Eksperimen Amali Fizik 1: Pengukuran Ketebalan Dawai Halus',
            'notes' => 'Diperlukan untuk 2 kumpulan amali am.',
        ]);

        // REQ-3040: Muhammad Adam -> Digital Multimeter (1 unit)
        $multimeter = Equipment::where('code', 'PHY-1018')->first();
        $loanPending2 = Loan::create([
            'user_id' => $student2->id,
            'equipment_id' => $multimeter ? $multimeter->id : 18,
            'quantity' => 1,
            'status' => 'Pending',
            'loan_date' => Carbon::parse('2026-04-16 09:48:00'),
            'return_date' => Carbon::parse('2026-04-18 17:00:00'),
            'purpose' => 'Pengujian Nilai Rintangan Sensor Suhu',
            'notes' => 'Memerlukan kabel prob hitam dan merah lengkap.',
        ]);

        // REQ-3039: Siti Hajar -> Glass Prism (2 unit)
        $prism = Equipment::where('code', 'PHY-1036')->first();
        if ($prism) {
            Loan::create([
                'user_id' => $student3->id,
                'equipment_id' => $prism->id,
                'quantity' => 2,
                'status' => 'Pending',
                'loan_date' => Carbon::parse('2026-04-16 08:15:00'),
                'return_date' => Carbon::parse('2026-04-17 17:00:00'),
                'purpose' => 'Amali Optik: Penyebaran Spektrum Cahaya Prisma',
                'notes' => 'Disertakan pemegang prisma meja optik.',
            ]);
        }

        // 5. Seed Approved / Active Loans
        // Student1 active loan
        $activeEq = Equipment::where('code', 'PHY-1004')->first() ?? $vernier;
        Loan::create([
            'user_id' => $student1->id,
            'equipment_id' => $activeEq ? $activeEq->id : 2,
            'quantity' => 1,
            'status' => 'Approved',
            'loan_date' => Carbon::now()->subDays(2),
            'return_date' => Carbon::now()->addDays(2),
            'approved_by' => $admin->id,
            'purpose' => 'Amali Kinematik Bandul Ringkas',
            'notes' => 'Keadaan baik.',
        ]);

        // 6. Seed Returned Loans
        Loan::create([
            'user_id' => $student1->id,
            'equipment_id' => $vernier ? $vernier->id : 2,
            'quantity' => 1,
            'status' => 'Returned',
            'loan_date' => Carbon::now()->subDays(10),
            'return_date' => Carbon::now()->subDays(6),
            'actual_return_date' => Carbon::now()->subDays(6),
            'approved_by' => $admin->id,
            'purpose' => 'Pengukuran Diameter Silinder Logam',
            'notes' => 'Dipulangkan tepat pada masanya dan dalam keadaan bersih.',
        ]);

        // 7. Seed Overdue Loans
        $balance = Equipment::where('code', 'PHY-1004')->first();
        $overdueLoan = Loan::create([
            'user_id' => $student3->id,
            'equipment_id' => $balance ? $balance->id : 4,
            'quantity' => 1,
            'status' => 'Overdue',
            'loan_date' => Carbon::now()->subDays(14),
            'return_date' => Carbon::now()->subDays(4),
            'approved_by' => $admin->id,
            'purpose' => 'Pengukuran Jisim Sampel Haba',
            'notes' => 'Peringatan pemulangan telah dihantar.',
        ]);

        $cro = Equipment::where('code', 'PHY-1020')->first();
        Loan::create([
            'user_id' => $student2->id,
            'equipment_id' => $cro ? $cro->id : 20,
            'quantity' => 1,
            'status' => 'Overdue',
            'loan_date' => Carbon::now()->subDays(10),
            'return_date' => Carbon::now()->subDays(2),
            'approved_by' => $admin->id,
            'purpose' => 'Eksperimen Gelombang AC & Pengukuran Voltan',
            'notes' => 'Peringatan kelewatan diperlukan.',
        ]);

        // 8. Seed Credit Penalties
        // Siti Hajar penalty: -35 points for overdue returning
        CreditPenalty::create([
            'user_id' => $student3->id,
            'loan_id' => $overdueLoan->id,
            'points_deducted' => 20,
            'reason' => 'Lewat memulangkan Neraca Tiga Alur (PHY-1004) melebihi 3 hari.',
            'created_at' => Carbon::now()->subDays(3),
        ]);
        CreditPenalty::create([
            'user_id' => $student3->id,
            'loan_id' => null,
            'points_deducted' => 15,
            'reason' => 'Gagal menghadiri taklimat penentukuran keselamatan makmal.',
            'created_at' => Carbon::now()->subDays(7),
        ]);

        // Muhammad Adam penalty: -15 points
        CreditPenalty::create([
            'user_id' => $student2->id,
            'loan_id' => null,
            'points_deducted' => 15,
            'reason' => 'Kotak simpanan radas dikembalikan tanpa pembersihan lengkap.',
            'created_at' => Carbon::now()->subDays(5),
        ]);

        // Fatin Umairah (D20231106469) penalty: -5 points
        CreditPenalty::create([
            'user_id' => $student1->id,
            'loan_id' => null,
            'points_deducted' => 5,
            'reason' => 'Kelewatan kecil pemulangan kabel dawai penghubung (1 jam).',
            'created_at' => Carbon::now()->subDays(15),
        ]);
    }
}
