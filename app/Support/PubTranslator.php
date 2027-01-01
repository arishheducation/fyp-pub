<?php

namespace App\Support;

use Illuminate\Support\Facades\App;

/**
 * Helper terjemahan dinamik bagi data makmal/peralatan daripada MySQL
 * (kategori, lokasi rak, tempoh bacaan, tahap kesukaran, jabatan, dan istilah umum)
 * dengan fallback selamat ke bahasa Inggeris/Melayu supaya teks tidak pernah kosong.
 */
class PubTranslator
{
    /**
     * Pemetaan nama kategori makmal dari pangkalan data ke pelbagai bahasa.
     */
    private const CATEGORY_MAP = [
        'uz' => [
            'Pengukuran' => 'Oʻlchov asboblari',
            'Mekanik' => 'Mexanika',
            'Elektrik & Elektronik' => 'Elektr va elektronika',
            'Optik (Cahaya)' => 'Optika (Yorugʻlik)',
            'Termodinamik & Haba' => 'Termodinamika va issiqlik',
            'Magnetisme & Nuklear' => 'Magnetizm va yadro fizikasi',
        ],
        'en' => [
            'Pengukuran' => 'Measurement',
            'Mekanik' => 'Mechanics',
            'Elektrik & Elektronik' => 'Electrical & Electronics',
            'Optik (Cahaya)' => 'Optics (Light)',
            'Termodinamik & Haba' => 'Thermodynamics & Heat',
            'Magnetisme & Nuklear' => 'Magnetism & Nuclear',
        ],
    ];

    /**
     * Pemetaan istilah umum dinamik (tahap kesukaran, jenis permohonan makmal, jabatan, keadaan pulang).
     */
    private const TERM_MAP = [
        'uz' => [
            'Asas' => 'Boshlangʻich',
            'Sederhana' => 'Oʻrta',
            'Lanjutan' => 'Yuqori',
            'Pertengahan' => 'Oʻrta',
            'Penggunaan Makmal dan Bengkel' => 'Laboratoriya va ustaxonadan foydalanish',
            'Peminjaman Alatan Makmal' => 'Laboratoriya jihozlarini ijaraga olish',
            'Penolong Pegawai Sains C5' => 'Kichik ilmiy xodim C5',
            'Fakulti Sains dan Matematik' => 'Fan va matematika fakulteti',
            'Fakulti Sains dan Matematik (FSM)' => 'Fan va matematika fakulteti (FSM)',
            'Fakulti Sains Dan Matematik' => 'Fan va matematika fakulteti',
            'Jabatan Fizik, Fakulti Sains & Matematik (FSM)' => 'Fizika kafedrasi, Fan va matematika fakulteti (FSM)',
            'Ijazah Sarjana Muda Pendidikan (Fizik)' => 'Taʼlim bakalavri (Fizika)',
            'Baik' => 'Yaxshi',
            'Rosak Ringan' => 'Yengil shikastlangan',
            'Rosak Teruk' => 'Jiddiy shikastlangan',
            'Hilang' => 'Yoʻqolgan',
        ],
        'en' => [
            'Asas' => 'Basic',
            'Sederhana' => 'Intermediate',
            'Lanjutan' => 'Advanced',
            'Pertengahan' => 'Intermediate',
            'Penggunaan Makmal dan Bengkel' => 'Laboratory & Workshop Usage',
            'Peminjaman Alatan Makmal' => 'Laboratory Equipment Loan',
            'Penolong Pegawai Sains C5' => 'Assistant Science Officer C5',
            'Fakulti Sains dan Matematik' => 'Faculty of Science and Mathematics',
            'Fakulti Sains dan Matematik (FSM)' => 'Faculty of Science and Mathematics (FSM)',
            'Fakulti Sains Dan Matematik' => 'Faculty of Science and Mathematics',
        ],
    ];

    /**
     * Terjemah nama kategori daripada DB dengan fallback selamat.
     */
    public static function category(?string $name, ?string $locale = null): string
    {
        $raw = trim((string) $name);
        if ($raw === '') {
            return __('Pengukuran');
        }

        $loc = $locale ?? App::getLocale();

        if (isset(self::CATEGORY_MAP[$loc][$raw])) {
            return self::CATEGORY_MAP[$loc][$raw];
        }

        $translated = __($raw, [], $loc);
        return $translated !== '' ? $translated : $raw;
    }

    /**
     * Terjemah istilah umum dinamik (kesukaran, jenis makmal, jabatan, keadaan) dengan fallback selamat.
     */
    public static function term(?string $value, ?string $fallback = null, ?string $locale = null): string
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            $raw = trim((string) $fallback);
        }
        if ($raw === '') {
            return '';
        }

        $loc = $locale ?? App::getLocale();

        if (isset(self::TERM_MAP[$loc][$raw])) {
            return self::TERM_MAP[$loc][$raw];
        }

        $translated = __($raw, [], $loc);
        return $translated !== '' ? $translated : $raw;
    }

    /**
     * Terjemah masa bacaan seperti "3 min" atau "5 min baca" ke bahasa semasa.
     */
    public static function readDuration(?string $duration, ?string $locale = null): string
    {
        $raw = trim((string) $duration);
        if ($raw === '') {
            $raw = '3 min';
        }

        $loc = $locale ?? App::getLocale();
        if ($loc === 'uz') {
            if (preg_match('/(\d+)/', $raw, $m)) {
                return $m[1] . ' daq oʻqish';
            }
            return str_ireplace(['min baca', 'minit', 'min'], 'daq oʻqish', $raw);
        }

        if ($loc === 'en') {
            if (preg_match('/(\d+)/', $raw, $m)) {
                return $m[1] . ' min read';
            }
        }

        return $raw;
    }

    /**
     * Terjemah lokasi rak/bilik makmal secara selamat (contoh: "Makmal Fizik 1, Rak A" -> "Fizika laboratoriyasi 1, Javon A").
     */
    public static function location(?string $location, ?string $locale = null): string
    {
        $raw = trim((string) $location);
        if ($raw === '') {
            $raw = 'Makmal Fizik 1, Rak A';
        }

        $loc = $locale ?? App::getLocale();
        if ($loc === 'uz') {
            $replacements = [
                'Makmal Fizik' => 'Fizika laboratoriyasi',
                'Makmal Optik' => 'Optika laboratoriyasi',
                'Makmal Elektronik' => 'Elektronika laboratoriyasi',
                'Makmal Mekanik' => 'Mexanika laboratoriyasi',
                'Makmal Haba' => 'Issiqlik laboratoriyasi',
                'Makmal Nuklear' => 'Yadro laboratoriyasi',
                'Makmal' => 'Laboratoriya',
                'Bengkel' => 'Ustaxona',
                'Bilik' => 'Xona',
                'Rak' => 'Javon',
                'Kabinet' => 'Shkaf',
                'Laci' => 'Tortma',
                'Meja' => 'Stol',
                'Kotak' => 'Quti',
            ];
            return str_ireplace(array_keys($replacements), array_values($replacements), $raw);
        }

        if ($loc === 'en') {
            $replacements = [
                'Makmal Fizik' => 'Physics Lab',
                'Makmal' => 'Lab',
                'Rak' => 'Shelf',
                'Kabinet' => 'Cabinet',
                'Bilik' => 'Room',
            ];
            return str_ireplace(array_keys($replacements), array_values($replacements), $raw);
        }

        return $raw;
    }

    /**
     * Terjemah nama sekunder/huraian peralatan dengan fallback selamat ke bahasa Inggeris atau Melayu.
     */
    public static function equipmentSubtitle(?string $nameMs, ?string $nameEn = null, ?string $locale = null): string
    {
        $loc = $locale ?? App::getLocale();
        $ms = trim((string) $nameMs);
        $en = trim((string) $nameEn);

        if ($loc === 'uz') {
            $key = $en !== '' ? $en : $ms;
            $uzMap = [
                'Ammeter' => 'Ampermetr',
                'Voltmeter' => 'Voltmetr',
                'Function Generator' => 'Funksional generator',
                'Micrometer Screw Gauge' => 'Mikrometr',
                'Vernier Caliper' => 'Shtangensirkul',
                'Digital Multimeter' => 'Raqamli multimetr',
                'Oscilloscope' => 'Ossillograf',
                'Analog Stopwatch' => 'Analog sekundomer',
                'Digital Stopwatch' => 'Raqamli sekundomer',
                'Thermometer' => 'Termometr',
                'Bar Magnet' => 'Toʻgʻri magnit',
                'Plotting Compass' => 'Kompas',
                'Geiger-Muller Counter' => 'Geyger-Myuller hisoblagichi',
                'Measuring Cylinder' => 'Oʻlchov silindri',
                'Beaker' => 'Kimyoviy stakan',
                'Power Supply' => 'Quvvat manbai',
                'Optical Bench' => 'Optik skameyka',
                'Prism' => 'Prizma',
                'Convex Lens' => 'Qavariq linza',
                'Concave Lens' => 'Botiq linza',
                'Tuning Fork' => 'Kamerton',
                'Spring Balance' => 'Dinamometr',
                'Pendulum' => 'Mayatnik',
                'Resistor Box' => 'Rezistorlar qutisi',
                'Galvanometer' => 'Galvanometr',
                'Rheostat' => 'Reostat',
                'Calorimeter' => 'Kalorimetr',
                'Triple Beam Balance' => 'Uch yelkali tarozi',
                'Electronic Balance' => 'Elektron tarozi',
                'Arduino Uno R3' => 'Arduino Uno R3 mikrokontrolleri',
            ];

            if (isset($uzMap[$key])) {
                return $uzMap[$key];
            }
            if ($en !== '' && $ms !== '' && strcasecmp($en, $ms) !== 0) {
                return $en;
            }
        }

        return $ms !== '' ? $ms : $en;
    }

    /**
     * Terjemah tajuk tutorial seperti "Kenali fungsi Voltmeter" kepada "Voltmeter vazifasi bilan tanishing".
     */
    public static function tutorialTitle(?string $title, ?string $equipmentName = null, ?string $locale = null): string
    {
        $raw = trim((string) $title);
        $loc = $locale ?? App::getLocale();

        if ($loc === 'uz') {
            if (preg_match('/^Kenali\s+fungsi\s+(.+)$/i', $raw, $m)) {
                return trim($m[1]) . ' vazifasi bilan tanishing';
            }
            if ($equipmentName) {
                return $equipmentName . ' qoʻllanmasi';
            }
        }

        if ($loc === 'en') {
            if (preg_match('/^Kenali\s+fungsi\s+(.+)$/i', $raw, $m)) {
                return 'Learn the Function of ' . trim($m[1]);
            }
        }

        return $raw !== '' ? $raw : (string) $equipmentName;
    }

    /**
     * Terjemah label spesifikasi teknikal umum dalam tab Spesifikasi.
     */
    public static function specLabel(?string $label, ?string $locale = null): string
    {
        $raw = trim((string) $label);
        if ($raw === '') {
            return '';
        }

        $loc = $locale ?? App::getLocale();
        if ($loc === 'uz') {
            $map = [
                'Kejituan / Ketepatan' => 'Aniqlik darajasi',
                'Kejituan' => 'Aniqlik',
                'Ketepatan' => 'Aniqlik',
                'Julat Pengukuran' => 'Oʻlchash diapazoni',
                'Julat' => 'Diapazon',
                'Resolusi' => 'Aniqlik qadami',
                'Bahan Binaan' => 'Material',
                'Sumber Kuasa' => 'Quvvat manbai',
                'Piawaian Makmal' => 'Laboratoriya standarti',
                'Piawaian Kalibrasi' => 'Kalibrlash standarti',
                'Sensitiviti' => 'Sezgirlik',
                'Voltan Operasi' => 'Ishchi kuchlanish',
                'Suhu Operasi' => 'Ishchi harorat',
                'Berat' => 'Ogʻirligi',
                'Dimensi' => 'Oʻlchamlari',
                'Fungsi Utama Instrumen' => 'Asbobning asosiy vazifasi',
                'Ketepatan & Penentukuran Standard' => 'Standart aniqlik va kalibrlash',
                'Aplikasi Eksperimen Fizik' => 'Fizika tajribalarida qoʻllanilishi',
            ];
            return $map[$raw] ?? __($raw, [], $loc);
        }

        return __($raw, [], $loc);
    }
}
