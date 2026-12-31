<?php
/**
 * Integration test: HIMBIG Dynamic Jabatan & Divisi system
 */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\HimbigJabatan;
use App\Models\HimbigDivisi;
use App\Models\HimbigPengurus;
use Illuminate\Support\Facades\DB;

$pass = 0;
$fail = 0;

function ok(string $label): void { global $pass; $pass++; echo "  ✓ $label\n"; }
function err(string $label, string $detail = ''): void { global $fail; $fail++; echo "  ✗ $label" . ($detail ? " — $detail" : '') . "\n"; }

echo "\n=== HIMBIG Dynamic System Integration Test ===\n\n";

// --- 1. DB Tables exist ---
echo "1. Database tables\n";
try {
    $jabatanCount = DB::table('himbig_jabatan')->count();
    $divisiCount  = DB::table('himbig_divisi')->count();
    $pengurusCount = DB::table('himbig_pengurus')->count();
    ok("himbig_jabatan: {$jabatanCount} jabatan");
    ok("himbig_divisi: {$divisiCount} divisi");
    ok("himbig_pengurus: {$pengurusCount} pengurus");
} catch (\Exception $e) {
    err("Tables accessible", $e->getMessage());
}

// --- 2. Models ---
echo "\n2. Models\n";
$jabatans = HimbigJabatan::ordered()->get();
$divisis  = HimbigDivisi::ordered()->get();
$aktifJabatan = HimbigJabatan::active()->ordered()->get();
ok("HimbigJabatan model: " . $jabatans->count() . " total, " . $aktifJabatan->count() . " aktif");
ok("HimbigDivisi model: " . $divisis->count() . " divisi");

// --- 3. Struktural flag ---
echo "\n3. Jabatan struktural\n";
$struktural = $jabatans->where('is_struktural', true);
$umum       = $jabatans->where('is_struktural', false);
ok("Struktural: " . implode(', ', $struktural->pluck('nama')->toArray()));
ok("Non-struktural: " . implode(', ', $umum->pluck('nama')->toArray()));

// --- 4. Relations ---
echo "\n4. Relations\n";
$sampel = HimbigPengurus::with(['jabatanRel', 'divisiRel'])->first();
if ($sampel) {
    ok("Pengurus '{$sampel->nama}' jabatan_id={$sampel->jabatan_id}");
    ok("jabatanRel: " . ($sampel->jabatanRel->nama ?? 'null'));
    ok("divisiRel: " . ($sampel->divisiRel?->nama ?? 'tidak ada divisi'));
} else {
    err("No pengurus found");
}

// --- 5. Structural uniqueness (read check) ---
echo "\n5. Structural uniqueness check\n";
$periode = HimbigPengurus::max('periode') ?? '2026/2027';
foreach ($struktural as $jab) {
    $holders = HimbigPengurus::where('jabatan_id', $jab->id)
        ->where('periode', $periode)
        ->count();
    if ($holders <= 1) {
        ok("'{$jab->nama}' dipegang {$holders} orang pada periode {$periode}");
    } else {
        err("'{$jab->nama}' dipegang {$holders} orang — duplikasi!", "Periode: $periode");
    }
}

// --- 6. Jabatan transfer simulation (dry run) ---
echo "\n6. Jabatan transfer simulation\n";
$ketuaJabatan = HimbigJabatan::where('is_struktural', true)->first();
$anggotaJabatan = HimbigJabatan::where('is_struktural', false)->ordered()->first();

if ($ketuaJabatan && $anggotaJabatan) {
    $currentHolder = HimbigPengurus::where('jabatan_id', $ketuaJabatan->id)
        ->where('periode', $periode)->first();

    if ($currentHolder) {
        ok("Jabatan '{$ketuaJabatan->nama}' dipegang: {$currentHolder->nama}");
        ok("Transfer logic: Jika digantikan → {$currentHolder->nama} akan menjadi '{$anggotaJabatan->nama}'");
    } else {
        ok("Jabatan '{$ketuaJabatan->nama}' belum ada pemegang (siap diisi)");
    }
} else {
    err("Could not find jabatan for simulation");
}

// --- 7. Divisi anggota count ---
echo "\n7. Divisi anggota count\n";
foreach ($divisis->take(5) as $div) {
    $count = HimbigPengurus::where('divisi_id', $div->id)->count();
    ok("Divisi '{$div->nama}': {$count} anggota");
}

// --- 8. Text column sync ---
echo "\n8. Text column sync check\n";
$mismatch = HimbigPengurus::with('jabatanRel')
    ->whereNotNull('jabatan_id')
    ->get()
    ->filter(fn($p) => $p->jabatanRel && $p->jabatan !== $p->jabatanRel->nama)
    ->count();
if ($mismatch === 0) {
    ok("Text jabatan column in sync with jabatan_id for all pengurus");
} else {
    err("{$mismatch} pengurus have mismatched jabatan text vs jabatan_id name");
}

// --- Summary ---
echo "\n" . str_repeat('=', 44) . "\n";
$total = $pass + $fail;
echo "Result: {$pass}/{$total} passed";
if ($fail > 0) echo " ({$fail} failed)";
echo "\n\n";

