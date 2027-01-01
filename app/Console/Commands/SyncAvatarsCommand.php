<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SyncAvatarsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pub:sync-avatars
                            {--dir=images/avatars : Direktori relatif di bawah public/ bagi aset avatar}
                            {--keep-missing : Jangan kosongkan laluan profile_photo yang failnya tidak wujud}
                            {--dry-run : Pratonton padanan tanpa menulis ke pangkalan data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Segerakkan fail gambar avatar statik dalam public/images/avatars dengan lajur profile_photo jadual users';

    /**
     * @var array<int, string>
     */
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function handle(): int
    {
        $relativeDir = trim((string) $this->option('dir'), '/');
        $fullDir = public_path($relativeDir);
        $dryRun = (bool) $this->option('dry-run');
        $clearMissing = !(bool) $this->option('keep-missing');

        if (!is_dir($fullDir)) {
            $this->error("Direktori avatar tidak ditemui: {$fullDir}");
            return self::FAILURE;
        }

        // Index available static image files by lowercase stem (e.g. "22302915", "d20231106469")
        $fileMap = [];
        foreach (scandir($fullDir) as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
            if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
                continue;
            }
            if (!is_file($fullDir . DIRECTORY_SEPARATOR . $entry)) {
                continue;
            }

            $stem = strtolower(pathinfo($entry, PATHINFO_FILENAME));
            $staticPath = '/' . $relativeDir . '/' . $entry;
            $fileMap[$stem] = $staticPath;

            // Also allow matching avatar_{matric} files cleanly
            if (str_starts_with($stem, 'avatar_')) {
                $stripped = substr($stem, 7);
                if ($stripped !== '' && !isset($fileMap[$stripped])) {
                    $fileMap[$stripped] = $staticPath;
                }
            }
        }

        $matchedCount = 0;
        $clearedCount = 0;
        $unchangedCount = 0;

        $users = User::all();

        foreach ($users as $user) {
            $candidates = array_filter([
                strtolower(trim((string) $user->getRawOriginal('matric_no'))),
                strtolower(trim((string) $user->username)),
                strtolower(trim((string) $user->email)),
                strtolower(trim((string) strtok((string) $user->email, '@'))),
            ]);

            $matchedPath = null;
            foreach ($candidates as $key) {
                if (isset($fileMap[$key])) {
                    $matchedPath = $fileMap[$key];
                    break;
                }
            }

            $currentPhoto = trim((string) $user->profile_photo);

            if ($matchedPath !== null) {
                if ($currentPhoto !== $matchedPath) {
                    if (!$dryRun) {
                        $user->update(['profile_photo' => $matchedPath]);
                    }
                    $matchedCount++;
                    $this->line("  [MATCH] {$user->username} ({$user->name}) -> {$matchedPath}");
                } else {
                    $unchangedCount++;
                }
                continue;
            }

            // Check if current profile_photo points to a missing local file or /storage/ symlink
            if ($currentPhoto !== '' && !preg_match('#^(https?://|data:image/)#i', $currentPhoto)) {
                $relativeCurrent = ltrim($currentPhoto, '/');
                $isBroken = str_starts_with($relativeCurrent, 'storage/')
                    || !is_file(public_path($relativeCurrent));

                if ($isBroken && $clearMissing) {
                    if (!$dryRun) {
                        $user->update(['profile_photo' => null]);
                    }
                    $clearedCount++;
                    $this->warn("  [CLEAR] {$user->username} ({$user->name}) — fail tidak wujud: {$currentPhoto}");
                }
            }
        }

        $prefix = $dryRun ? '[DRY-RUN] ' : '';
        $this->info("{$prefix}Penyegerakan avatar selesai.");
        $this->line("  • Dipadankan & dikemas kini : {$matchedCount}");
        $this->line("  • Sudah tepat (tiada ubah)  : {$unchangedCount}");
        $this->line("  • Laluan rosak dibersihkan  : {$clearedCount}");

        return self::SUCCESS;
    }
}
