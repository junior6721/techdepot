<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Simulate auth as technicien@techdepot.com (ID 3)
Auth::loginUsingId(3);
echo "Logged in as: " . Auth::user()->name . " (ID " . Auth::id() . ")\n\n";

// Check repair 5
$repair = \App\Models\Repair::with('deposit.client', 'deposit.device')->find(5);
echo "Repair #5:\n";
echo "  technician_id: {$repair->technician_id}\n";
echo "  status: {$repair->status}\n";
echo "  Auth::id(): " . Auth::id() . "\n";
echo "  Ownership OK: " . ($repair->technician_id === Auth::id() ? 'YES' : 'NO') . "\n";
echo "  Deposit: {$repair->deposit->depot_number}\n";
echo "  Deposit status: {$repair->deposit->status}\n";

// Test route generation
echo "\nRoute tech.livraison: " . route('tech.livraison', $repair->deposit) . "\n";
echo "Route tech.photos: " . route('tech.photos', $repair->deposit) . "\n";
