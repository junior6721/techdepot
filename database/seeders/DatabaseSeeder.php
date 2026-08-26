<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Device;
use App\Models\Deposit;
use App\Enums\DepositStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin', 'email' => 'admin@techdepot.com',
            'password' => Hash::make('password'), 'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $tech1 = User::create([
            'name' => 'Jean Dupont', 'email' => 'jean@techdepot.com',
            'password' => Hash::make('password'), 'role' => 'technicien',
            'email_verified_at' => now(),
        ]);

        $client1 = Client::create(['name' => 'Marie Koné', 'phone' => '+225 07 08 09 10', 'email' => 'marie@email.com']);
        $client2 = Client::create(['name' => 'Ibrahim Touré', 'phone' => '+225 05 12 34 56']);

        $device1 = Device::create(['client_id' => $client1->id, 'brand' => 'Samsung', 'model' => 'Galaxy S24', 'type' => 'smartphone']);
        $device2 = Device::create(['client_id' => $client2->id, 'brand' => 'Apple', 'model' => 'iPhone 15', 'type' => 'smartphone']);

        Deposit::create([
            'depot_number' => 'DEP-2026-000001', 'client_id' => $client1->id,
            'device_id' => $device1->id, 'user_id' => $tech1->id,
            'status' => DepositStatus::EN_REPARATION->value,
            'date_reception' => now()->subDays(5), 'probleme_declare' => 'Ecran fissuré',
        ]);

        Deposit::create([
            'depot_number' => 'DEP-2026-000002', 'client_id' => $client2->id,
            'device_id' => $device2->id, 'user_id' => $tech1->id,
            'status' => DepositStatus::A_DIAGNOSTIQUER->value,
            'date_reception' => now()->subDays(2), 'probleme_declare' => 'Batterie gonfle',
        ]);

        $this->call([
            TechTestDataSeeder::class,
        ]);
    }
}
