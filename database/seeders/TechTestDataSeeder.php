<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Device;
use App\Models\Deposit;
use App\Models\Repair;
use App\Models\Intervention;
use App\Models\TechnicalNote;
use App\Models\StatusHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TechTestDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Technician
        $technician = User::firstOrCreate(
            ['email' => 'technicien@techdepot.com'],
            [
                'name' => 'Jean Dupont',
                'password' => Hash::make('password'),
                'role' => 'technicien',
            ]
        );

        // 2. Clients
        $marie = Client::firstOrCreate(
            ['email' => 'marie@example.com'],
            ['name' => 'Marie Koné', 'phone' => '+229 91 23 45 67']
        );

        $paul = Client::firstOrCreate(
            ['email' => 'paul@example.com'],
            ['name' => 'Paul Ade', 'phone' => '+229 97 89 01 23']
        );

        $fatima = Client::firstOrCreate(
            ['email' => 'fatima@example.com'],
            ['name' => 'Fatima Bello', 'phone' => '+229 66 54 32 10']
        );

        // 3. Devices
        $iphone = Device::firstOrCreate(
            ['imei' => '123456789012345'],
            ['client_id' => $marie->id, 'type' => 'phone', 'brand' => 'Apple', 'model' => 'iPhone 13 Pro']
        );

        $samsung = Device::firstOrCreate(
            ['imei' => '987654321098765'],
            ['client_id' => $paul->id, 'type' => 'phone', 'brand' => 'Samsung', 'model' => 'Galaxy S23']
        );

        $macbook = Device::firstOrCreate(
            ['serial' => 'MBA2024001'],
            ['client_id' => $fatima->id, 'type' => 'computer', 'brand' => 'Apple', 'model' => 'MacBook Air M2']
        );

        $dell = Device::firstOrCreate(
            ['serial' => 'DELL2024002'],
            ['client_id' => $marie->id, 'type' => 'computer', 'brand' => 'Dell', 'model' => 'XPS 15']
        );

        $ipad = Device::firstOrCreate(
            ['serial' => 'IPD2024003'],
            ['client_id' => $paul->id, 'type' => 'tablet', 'brand' => 'Apple', 'model' => 'iPad Pro 12.9']
        );

        // 4. Deposits
        $dep1 = Deposit::firstOrCreate(
            ['depot_number' => 'DEP-2026-00001'],
            [
                'user_id' => $technician->id,
                'client_id' => $marie->id,
                'device_id' => $iphone->id,
                'status' => 'en_reparation',
                'date_reception' => now()->subDays(5),
                'probleme_declare' => 'Écran fissuré, Touch ID ne fonctionne plus',
                'etat_reception' => 'Bon état extérieur, écran endommagé',
                'accessoires' => ['chargeur', 'coque'],
            ]
        );

        $dep2 = Deposit::firstOrCreate(
            ['depot_number' => 'DEP-2026-00002'],
            [
                'user_id' => $technician->id,
                'client_id' => $paul->id,
                'device_id' => $samsung->id,
                'status' => 'diagnostic',
                'date_reception' => now()->subDays(3),
                'probleme_declare' => 'Batterie gonflée, autonomie très réduite',
                'etat_reception' => 'Bon état, batterie gonflée',
                'accessoires' => ['coque'],
            ]
        );

        $dep3 = Deposit::firstOrCreate(
            ['depot_number' => 'DEP-2026-00003'],
            [
                'user_id' => $technician->id,
                'client_id' => $fatima->id,
                'device_id' => $macbook->id,
                'status' => 'a_diagnostiquer',
                'date_reception' => now()->subDays(1),
                'probleme_declare' => 'Clavier ne répond plus, chauffage anormal',
                'etat_reception' => 'Bon état général',
                'accessoires' => ['chargeur', 'sac à dos'],
            ]
        );

        $dep4 = Deposit::firstOrCreate(
            ['depot_number' => 'DEP-2026-00004'],
            [
                'user_id' => $technician->id,
                'client_id' => $marie->id,
                'device_id' => $dell->id,
                'status' => 'en_reparation',
                'date_reception' => now()->subDays(4),
                'probleme_declare' => 'Écran clignote, ports USB-C défectueux',
                'etat_reception' => 'Usure visible, clavier un peu usé',
                'accessoires' => ['chargeur'],
            ]
        );

        $dep5 = Deposit::firstOrCreate(
            ['depot_number' => 'DEP-2026-00005'],
            [
                'user_id' => $technician->id,
                'client_id' => $paul->id,
                'device_id' => $ipad->id,
                'status' => 'pret_a_recuperer',
                'date_reception' => now()->subDays(7),
                'probleme_declare' => 'Écran tactile intermittent',
                'etat_reception' => 'Bon état, quelques rayures',
                'accessoires' => ['crayon', 'clavier bluetooth'],
            ]
        );

        // 5. Repairs
        $repair1 = Repair::create([
            'deposit_id' => $dep1->id,
            'technician_id' => $technician->id,
            'status' => 'in_progress',
            'priority' => 'urgent',
            'notes' => 'Remplacement écran OLED nécessaire, commande validée',
            'start_date' => now()->subDays(4),
            'due_date' => now()->addDays(2),
            'parts_used' => ['Écran OLED iPhone 13 Pro', 'Colle étanche'],
        ]);

        $repair2 = Repair::create([
            'deposit_id' => $dep2->id,
            'technician_id' => $technician->id,
            'status' => 'diagnostic',
            'priority' => 'normal',
            'notes' => 'Diagnostic batterie en cours, vérification d\'autonomie',
            'start_date' => now()->subDays(2),
            'due_date' => now()->addDays(3),
        ]);

        $repair3 = Repair::create([
            'deposit_id' => $dep3->id,
            'technician_id' => $technician->id,
            'status' => 'assigned',
            'priority' => 'high',
            'notes' => 'Réparation clavier et diagnostic thermique à planifier',
            'due_date' => now()->addDays(4),
        ]);

        $repair4 = Repair::create([
            'deposit_id' => $dep4->id,
            'technician_id' => $technician->id,
            'status' => 'in_progress',
            'priority' => 'normal',
            'notes' => 'Diagnostic écran et ports USB en cours',
            'start_date' => now()->subDays(3),
            'due_date' => now()->addDays(3),
            'parts_used' => ['Câble test USB-C'],
        ]);

        $repair5 = Repair::create([
            'deposit_id' => $dep5->id,
            'technician_id' => $technician->id,
            'status' => 'completed',
            'priority' => 'low',
            'notes' => 'Réparation terminée, test de contrôle qualité passé avec succès',
            'start_date' => now()->subDays(6),
            'end_date' => now()->subDay(),
            'quality_check' => ['test_ecran' => true, 'test_tactile' => true, 'test_crayon' => true],
            'parts_used' => ['Nappe tactile iPad Pro 12.9'],
        ]);

        // 6. Interventions for Repair 1
        Intervention::create([
            'repair_id' => $repair1->id,
            'technician_id' => $technician->id,
            'type' => 'Remplacement écran',
            'description' => 'Démontage complet de l\'iPhone 13 Pro, déconnexion de l\'ancien écran et installation du nouvel écran OLED. Remise en place des composants internes.',
            'duration_minutes' => 45,
            'parts_used' => ['Écran OLED iPhone 13 Pro', 'Vis Y000', 'Outil d\'ouverture'],
            'observations' => 'Écran endommagé nécessitant un remplacement complet. Connexion Face ID vérifiée.',
        ]);

        Intervention::create([
            'repair_id' => $repair1->id,
            'technician_id' => $technician->id,
            'type' => 'Nettoyage interne',
            'description' => 'Nettoyage de la poussière et des résidus à l\'intérieur du boîtier. Vérification des connecteurs internes.',
            'duration_minutes' => 15,
            'parts_used' => ['Alcool isopropylique', 'Brosse antistatique'],
            'observations' => 'Présence de poussière importante autour du connecteur de charge.',
        ]);

        Intervention::create([
            'repair_id' => $repair1->id,
            'technician_id' => $technician->id,
            'type' => 'Test fonctionnel',
            'description' => 'Tests de l\'écran tactile, vérification du Face ID, test de charge et des haut-parleurs. Calibration de la luminosité.',
            'duration_minutes' => 20,
            'parts_used' => [],
            'observations' => 'Tous les tests passés avec succès. Écran fonctionnel et tactile parfait.',
        ]);

        // 7. Technical notes for Repair 1
        TechnicalNote::create([
            'repair_id' => $repair1->id,
            'technician_id' => $technician->id,
            'content' => 'L\'écran original a été remplacé par un écran OLED de qualité équivalente. Le Face ID fonctionne parfaitement après remplacement. Le client a été informé du délai de garantie de 3 mois sur la pièce.',
        ]);

        TechnicalNote::create([
            'repair_id' => $repair1->id,
            'technician_id' => $technician->id,
            'content' => 'Test de contrôle qualité effectué : écran tactile réactif sur toute la surface, Face ID calibré, batterie charge normalement. Le téléphone est prêt pour la restitution au client.',
        ]);

        // 8. Status history
        StatusHistory::create([
            'deposit_id' => $dep1->id,
            'from_status' => 'a_diagnostiquer',
            'to_status' => 'diagnostic',
            'notes' => 'Diagnostic initial terminé : écran fissuré nécessitant remplacement.',
            'changed_by' => $technician->id,
        ]);

        StatusHistory::create([
            'deposit_id' => $dep1->id,
            'from_status' => 'diagnostic',
            'to_status' => 'en_reparation',
            'notes' => 'Devis accepté par le client. Réparation lancée.',
            'changed_by' => $technician->id,
        ]);

        StatusHistory::create([
            'deposit_id' => $dep5->id,
            'from_status' => 'en_reparation',
            'to_status' => 'pret_a_recuperer',
            'notes' => 'Réparation terminée avec succès. Contrôle qualité validé.',
            'changed_by' => $technician->id,
        ]);

        $this->command->info('TechTestDataSeeder: test data created successfully.');
    }
}
