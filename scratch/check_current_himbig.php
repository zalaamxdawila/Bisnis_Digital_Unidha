<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$pengurus = DB::table('himbig_pengurus')->get();
$jabatans = $pengurus->pluck('jabatan')->unique()->values();
$divisis = $pengurus->pluck('divisi')->unique()->values();

echo "Existing Jabatans:\n";
print_r($jabatans->toArray());

echo "\nExisting Divisis:\n";
print_r($divisis->toArray());

