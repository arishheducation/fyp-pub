<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceInspection extends Model
{
    use HasFactory;

    public const DEFAULT_CHECK_COLUMNS = [
        'ON/OFF',
        'BATERI',
        'BUZZER',
        'AC TESTER',
        'DC TESTER',
        'RESISTANCE TEST',
        'TEMPRETURE TEST',
    ];

    protected $fillable = [
        'document_code',
        'equipment_name',
        'brand',
        'model',
        'location',
        'check_columns',
        'items',
        'inspector_name',
        'inspector_title',
        'inspected_date',
        'verifier_name',
        'verifier_title',
        'verified_date',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'check_columns' => 'array',
            'items' => 'array',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getUnitCountAttribute(): int
    {
        return is_array($this->items) ? count($this->items) : 0;
    }

    public function getFailedUnitCountAttribute(): int
    {
        if (!is_array($this->items)) {
            return 0;
        }

        $failed = 0;
        foreach ($this->items as $row) {
            $checks = $row['checks'] ?? [];
            if (is_array($checks) && in_array('x', $checks, true)) {
                $failed++;
            }
        }

        return $failed;
    }

    /**
     * Default authentic JF/MB-10 seed data for MULTIMETER DIGITAL (GWINSTEK GDM-451, ME 3 & ME 4).
     */
    public static function defaultSeedPayload(?int $createdBy = null): array
    {
        $cols = self::DEFAULT_CHECK_COLUMNS;
        $ok = array_fill_keys($cols, '/');

        $rows = [
            ['asset_id' => '023-PO130600067-100007', 'serial_no' => 'UM150470', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
            ['asset_id' => '023-PO130600067-100008', 'serial_no' => 'UM150469', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
            ['asset_id' => '023-PO130600067-100009', 'serial_no' => 'UM150467', 'checks' => array_merge($ok, ['BATERI' => 'x']), 'notes' => 'Bateri lemah, perlu tukar'],
            ['asset_id' => '023-PO130600067-100010', 'serial_no' => 'UM150465', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
            ['asset_id' => '023-PO130600067-100011', 'serial_no' => 'UM150461', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
            ['asset_id' => '023-PO130600067-100012', 'serial_no' => 'UM150458', 'checks' => array_merge($ok, ['BUZZER' => 'x']), 'notes' => 'Buzzer tidak berbunyi'],
            ['asset_id' => '023-PO130600067-100013', 'serial_no' => 'UM150452', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
            ['asset_id' => '023-PO130600067-100014', 'serial_no' => 'UM150448', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
            ['asset_id' => '023-PO130600067-100015', 'serial_no' => 'UM150441', 'checks' => array_merge($ok, ['TEMPRETURE TEST' => 'x']), 'notes' => 'Tiada prob suhu'],
            ['asset_id' => '023-PO130600067-100016', 'serial_no' => 'UM150436', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
            ['asset_id' => '023-PO130600067-100004', 'serial_no' => 'UM150425', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
            ['asset_id' => '023-PO130600067-100003', 'serial_no' => 'UM150414', 'checks' => array_merge($ok, ['ON/OFF' => 'x', 'BATERI' => 'x', 'BUZZER' => 'x', 'AC TESTER' => 'x', 'DC TESTER' => 'x', 'RESISTANCE TEST' => 'x', 'TEMPRETURE TEST' => 'x']), 'notes' => 'Tidak boleh hidup / rosak'],
            ['asset_id' => '023-PO130600067-100002', 'serial_no' => 'UM150402', 'checks' => $ok, 'notes' => 'Berfungsi baik'],
        ];

        return [
            'document_code' => 'JF/MB-10',
            'equipment_name' => 'MULTIMETER DIGITAL',
            'brand' => 'GWINSTEK',
            'model' => 'GDM-451',
            'location' => 'ME 3 & ME 4',
            'check_columns' => $cols,
            'items' => $rows,
            'inspector_name' => 'NOOR MAZLAN BIN MOHAMED',
            'inspector_title' => 'PENOLONG PEGAWAI SAINS',
            'inspected_date' => '23/3/2025',
            'verifier_name' => 'DR. HASLINDA',
            'verifier_title' => 'PENYELARAS MAKMAL FIZIK FSM',
            'verified_date' => '2/4/2025',
            'created_by' => $createdBy,
        ];
    }
}
