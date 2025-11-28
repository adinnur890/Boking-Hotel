<?php
// One-time safe updater for reservation customer fields
// Usage: php tools/fill_reservasi_pelanggan.php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "Starting safe update of reservation customer fields...\n";

$cols = [
    'nama_pemesan' => Schema::hasColumn('reservasis', 'nama_pemesan'),
    'email_pemesan' => Schema::hasColumn('reservasis', 'email_pemesan'),
    'no_telepon_pemesan' => Schema::hasColumn('reservasis', 'no_telepon_pemesan'),
    'jumlah_dewasa' => Schema::hasColumn('reservasis', 'jumlah_dewasa'),
    'jumlah_anak' => Schema::hasColumn('reservasis', 'jumlah_anak'),
];

$updatable = array_filter($cols);
if (empty($updatable)) {
    echo "No relevant `reservasis` columns found to update. Aborting.\n";
    exit(0);
}

// Build where conditions for rows that have at least one empty target column
$whereParts = [];
if ($cols['nama_pemesan']) $whereParts[] = "(nama_pemesan IS NULL OR TRIM(nama_pemesan) = '')";
if ($cols['email_pemesan']) $whereParts[] = "(email_pemesan IS NULL OR TRIM(email_pemesan) = '')";
if ($cols['no_telepon_pemesan']) $whereParts[] = "(no_telepon_pemesan IS NULL OR TRIM(no_telepon_pemesan) = '')";
if ($cols['jumlah_dewasa']) $whereParts[] = "(jumlah_dewasa IS NULL)";
if ($cols['jumlah_anak']) $whereParts[] = "(jumlah_anak IS NULL)";

$whereSql = implode(' OR ', $whereParts);

echo "Columns to update: " . implode(', ', array_keys($updatable)) . "\n";

$rows = DB::table('reservasis')
    ->whereRaw($whereSql)
    ->orderBy('id', 'asc')
    ->get();

$total = $rows->count();
if ($total === 0) {
    echo "No reservations need updates. Exiting.\n";
    exit(0);
}

echo "Found {$total} reservation(s) to inspect.\n";

$updated = 0;
$skipped = 0;

foreach ($rows as $r) {
    $update = [];

    // Try to fill from pelanggan if possible
    $pelanggan = null;
    if (!empty($r->id_pelanggan)) {
        $pelanggan = DB::table('pelanggans')->where('id', $r->id_pelanggan)->first();
    }

    if ($cols['nama_pemesan']) {
        $current = trim((string)($r->nama_pemesan ?? ''));
        if ($current === '') {
            $candidate = null;
            if ($pelanggan) {
                $candidate = $pelanggan->nama_lengkap ?? $pelanggan->nama ?? null;
            }
            if (!$candidate && isset($r->nama_tamu)) $candidate = $r->nama_tamu;
            if ($candidate) $update['nama_pemesan'] = $candidate;
        }
    }

    if ($cols['email_pemesan']) {
        $current = trim((string)($r->email_pemesan ?? ''));
        if ($current === '') {
            $candidate = null;
            if ($pelanggan) {
                $candidate = $pelanggan->email ?? null;
            }
            if ($candidate) $update['email_pemesan'] = $candidate;
        }
    }

    if ($cols['no_telepon_pemesan']) {
        $current = trim((string)($r->no_telepon_pemesan ?? ''));
        if ($current === '') {
            $candidate = null;
            if ($pelanggan) {
                // try different column names
                $candidate = $pelanggan->no_telp ?? $pelanggan->telepon ?? $pelanggan->no_telepon ?? null;
            }
            if (!$candidate && (isset($r->no_telp) || isset($r->no_telepon))) {
                $candidate = $r->no_telp ?? $r->no_telepon;
            }
            if ($candidate) $update['no_telepon_pemesan'] = $candidate;
        }
    }

    if ($cols['jumlah_dewasa']) {
        if ($r->jumlah_dewasa === null) {
            // don't guess — default to 0 if nothing available
            $candidate = 0;
            if (isset($r->dewasa)) $candidate = (int)$r->dewasa;
            if (isset($r->jumlah_tamu) && isset($r->jumlah_anak)) $candidate = max(0, (int)$r->jumlah_tamu - (int)$r->jumlah_anak);
            $update['jumlah_dewasa'] = $candidate;
        }
    }

    if ($cols['jumlah_anak']) {
        if ($r->jumlah_anak === null) {
            $candidate = 0;
            if (isset($r->anak)) $candidate = (int)$r->anak;
            $update['jumlah_anak'] = $candidate;
        }
    }

    if (!empty($update)) {
        DB::table('reservasis')->where('id', $r->id)->update($update);
        $updated++;
        echo "Updated reservation id={$r->id}: " . implode(', ', array_map(function($k,$v){ return "$k=$v"; }, array_keys($update), $update)) . "\n";
    } else {
        $skipped++;
    }
}

echo "\nSummary: total inspected={$total}, updated={$updated}, skipped={$skipped}\n";
echo "Done. Please refresh the application UI (Ctrl+F5) or clear view cache if necessary.\n";

return 0;
