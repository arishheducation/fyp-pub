<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ImportStudentsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pub:import-students
                            {file : Laluan penuh ke fail CSV data pelajar}
                            {--dry-run : Semak dan laporkan data tanpa menulis ke pangkalan data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import data pelajar PUB daripada fail CSV ke jadual users menggunakan updateOrCreate';

    /**
     * Normalization map for known inconsistent/typo UPSI faculty names.
     *
     * @var array<string, string>
     */
    private const FACULTY_NORMALIZATION = [
        'fakulti sains dan matematik' => 'Fakulti Sains dan Matematik',
        'fakulti pembangunan manusia' => 'Fakulti Pembangunan Manusia',
        'fakulti musik dan seni persembahan' => 'Fakulti Muzik dan Seni Persembahan',
        'fakulti muzik dan seni persembahan' => 'Fakulti Muzik dan Seni Persembahan',
        'fakulti meta tekonologi' => 'Fakulti Komputeran dan Meta-Teknologi',
        'fakulti meta teknologi' => 'Fakulti Komputeran dan Meta-Teknologi',
        'fakulti meta-teknologi' => 'Fakulti Komputeran dan Meta-Teknologi',
        'fakulti komputeran dan meta-teknologi' => 'Fakulti Komputeran dan Meta-Teknologi',
        'fakulti komputeran dan meta teknologi' => 'Fakulti Komputeran dan Meta-Teknologi',
    ];

    public function handle(): int
    {
        $filePath = (string) $this->argument('file');
        $dryRun = (bool) $this->option('dry-run');

        if (!is_file($filePath) || !is_readable($filePath)) {
            $this->error("Fail tidak ditemui atau tidak boleh dibaca: {$filePath}");
            return self::FAILURE;
        }

        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            $this->error("Gagal membuka fail: {$filePath}");
            return self::FAILURE;
        }

        $rawHeaders = fgetcsv($handle, 0, ',', '"', '\\');
        if ($rawHeaders === false || empty($rawHeaders)) {
            fclose($handle);
            $this->error('Fail CSV kosong atau tiada baris pengepala (header).');
            return self::FAILURE;
        }

        // Strip UTF-8 BOM and normalize headers
        $headers = array_map(function ($col) {
            $clean = preg_replace('/^\xEF\xBB\xBF/', '', (string) $col);
            return strtolower(trim($clean));
        }, $rawHeaders);

        $created = 0;
        $updated = 0;
        $skipped = [];
        $facultyFixes = [];
        $preparedRows = [];
        $rowNumber = 1; // Header is line 1

        while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            $rowNumber++;

            // Skip completely blank lines
            if ($row === [null] || count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            if (count($row) !== count($headers)) {
                $skipped[] = "Baris {$rowNumber}: Bilangan lajur tidak sepadan (" . count($row) . ' vs ' . count($headers) . ').';
                continue;
            }

            $record = array_combine($headers, $row);

            $name = preg_replace('/\s+/', ' ', trim((string) ($record['name'] ?? '')));
            $matricNo = strtoupper(trim((string) ($record['matric_no'] ?? $record['username'] ?? '')));
            $email = strtolower(trim((string) ($record['email'] ?? '')));
            $rawFaculty = preg_replace('/\s+/', ' ', trim((string) ($record['faculty'] ?? '')));
            $status = trim((string) ($record['status'] ?? '')) ?: 'Pelajar ISM/ISMP';
            $creditScore = is_numeric($record['credit_score'] ?? null)
                ? max(0, min(100, (int) $record['credit_score']))
                : 100;

            if ($name === '' || $matricNo === '' || $email === '') {
                $skipped[] = "Baris {$rowNumber}: Medan wajib kosong (name/matric_no/email).";
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped[] = "Baris {$rowNumber} ({$matricNo}): Format e-mel tidak sah ({$email}).";
                continue;
            }

            $faculty = $this->normalizeFaculty($rawFaculty, $facultyFixes);

            $preparedRows[] = [
                'name' => $name,
                'username' => $matricNo,
                'matric_no' => $matricNo,
                'email' => $email,
                'role' => 'student',
                'status' => $status,
                'faculty' => $faculty,
                'department' => $faculty,
                'credit_score' => $creditScore,
                'locale' => 'ms',
            ];
        }

        fclose($handle);

        // Preload existing users in 1 query to avoid extra remote round-trips
        $existingUsers = User::query()
            ->get(['id', 'email', 'matric_no', 'username']);
        $existingEmails = [];
        $existingMatrics = [];
        foreach ($existingUsers as $eu) {
            if ($eu->email) {
                $existingEmails[strtolower((string) $eu->email)] = true;
            }
            $rawMatric = strtoupper((string) ($eu->getRawOriginal('matric_no') ?: $eu->username));
            if ($rawMatric !== '') {
                $existingMatrics[$rawMatric] = strtolower((string) $eu->email);
            }
        }

        if ($dryRun) {
            foreach ($preparedRows as $item) {
                $exists = isset($existingEmails[$item['email']]) || isset($existingMatrics[$item['matric_no']]);
                $exists ? $updated++ : $created++;
            }
        } else {
            DB::transaction(function () use ($preparedRows, $existingMatrics, &$created, &$updated) {
                foreach ($preparedRows as $item) {
                    $payload = array_merge($item, [
                        'password' => Hash::make($item['matric_no']),
                    ]);

                    if (isset($existingMatrics[$item['matric_no']]) && $existingMatrics[$item['matric_no']] !== $item['email']) {
                        $user = User::updateOrCreate(
                            ['matric_no' => $item['matric_no']],
                            $payload
                        );
                    } else {
                        $user = User::updateOrCreate(
                            ['email' => $item['email']],
                            $payload
                        );
                    }

                    if ($user->wasRecentlyCreated) {
                        $created++;
                    } else {
                        $updated++;
                    }
                }
            });
        }

        $modeLabel = $dryRun ? '[DRY-RUN] ' : '';
        $this->info("{$modeLabel}Import selesai.");
        $this->line("  • Rekod baharu ditambah (created) : {$created}");
        $this->line("  • Rekod sedia ada dikemas kini    : {$updated}");
        $this->line("  • Rekod di-skip                   : " . count($skipped));

        if (!empty($facultyFixes)) {
            $this->newLine();
            $this->info('Pembetulan ejaan fakulti:');
            foreach ($facultyFixes as $change => $count) {
                $this->line("  • {$change} ({$count} rekod)");
            }
        }

        if (!empty($skipped)) {
            $this->newLine();
            $this->warn('Senarai baris yang di-skip:');
            foreach ($skipped as $reason) {
                $this->line("  - {$reason}");
            }
        }

        return self::SUCCESS;
    }

    /**
     * Normalize faculty spelling and track fixes made.
     *
     * @param  array<string, int>  $facultyFixes
     */
    private function normalizeFaculty(string $rawFaculty, array &$facultyFixes): string
    {
        if ($rawFaculty === '') {
            return 'Fakulti Sains dan Matematik';
        }

        $key = strtolower($rawFaculty);
        if (isset(self::FACULTY_NORMALIZATION[$key])) {
            $normalized = self::FACULTY_NORMALIZATION[$key];
            if ($normalized !== $rawFaculty) {
                $label = "\"{$rawFaculty}\" -> \"{$normalized}\"";
                $facultyFixes[$label] = ($facultyFixes[$label] ?? 0) + 1;
            }
            return $normalized;
        }

        return $rawFaculty;
    }
}
