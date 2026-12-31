<?php
$baseDir = dirname(__DIR__);
require $baseDir . '/vendor/autoload.php';
$app = require_once $baseDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->boot();

// List all users
$users = \App\Models\User::all(['id','name','email','role']);
echo "=== USERS ===\n";
foreach ($users as $u) {
    echo $u->id . " | " . $u->name . " | " . $u->email . " | role=" . ($u->role ?? 'null') . "\n";
}

// Reset or create admin
$admin = \App\Models\User::where('role', 'admin')->first();
if ($admin) {
    $admin->password = \Illuminate\Support\Facades\Hash::make('Admin2026!');
    $admin->save();
    echo "\n[OK] Password reset for: " . $admin->email . " (new password: Admin2026!)\n";
} else {
    $newUser = \App\Models\User::create([
        'name'     => 'Administrator',
        'email'    => 'admin@unidha.ac.id',
        'password' => \Illuminate\Support\Facades\Hash::make('Admin2026!'),
        'role'     => 'admin',
    ]);
    echo "\n[OK] Created admin: " . $newUser->email . " (password: Admin2026!)\n";
}
