<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "=== TABLES MATCHING HIMBIG ===\n";
$tables = DB::select('SHOW TABLES');
foreach ($tables as $table) {
    $name = array_values((array)$table)[0];
    if (str_contains($name, 'himbig')) {
        echo "Table: $name\n";
        print_r(Schema::getColumnListing($name));
        echo "Count: " . DB::table($name)->count() . "\n";
        foreach (DB::table($name)->get() as $row) {
            echo json_encode($row) . "\n";
        }
        echo "----------------------\n";
    }
}

