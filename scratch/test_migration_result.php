<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

echo "=== JABATAN ===\n";
foreach (DB::table('himbig_jabatan')->get() as $j) {
    echo "ID: {$j->id} | {$j->nama} (Struktural: " . ($j->is_struktural ? 'YA' : 'TIDAK') . ") | Order: {$j->sort_order}\n";
}

echo "\n=== DIVISI ===\n";
foreach (DB::table('himbig_divisi')->get() as $d) {
    $count = DB::table('himbig_pengurus')->where('divisi_id', $d->id)->count();
    echo "ID: {$d->id} | {$d->nama} | Anggota: {$count}\n";
}

echo "\n=== SAMPLE PENGURUS (First 10) ===\n";
foreach (DB::table('himbig_pengurus')->take(10)->get() as $p) {
    echo "ID: {$p->id} | {$p->nama} | Jabatan: {$p->jabatan} (ID: {$p->jabatan_id}) | Divisi: {$p->divisi} (ID: {$p->divisi_id})\n";
}

