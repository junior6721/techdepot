<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanTestData extends Command
{
    protected $signature = 'db:clean-test-data';

    protected $description = 'Nettoyer les donnees de test';

    public function handle(): int
    {
        DB::beginTransaction();

        try {
            $firstDepositId = DB::table('deposits')->min('id');

            DB::table('client_confirmations')->delete();
            DB::table('signatures')->delete();
            DB::table('status_history')->delete();
            DB::table('device_conditions')->delete();
            DB::table('device_photos')->delete();
            DB::table('deposit_accessories')->delete();
            DB::table('documents')->delete();
            DB::table('payments')->where('deposit_id', '!=', $firstDepositId)->delete();
            DB::table('devices')->whereNotIn('id', function ($query) use ($firstDepositId) {
                $query->select('device_id')->from('deposits')->where('id', $firstDepositId);
            })->delete();
            DB::table('deposits')->where('id', '!=', $firstDepositId)->delete();
            DB::table('clients')->whereNotIn('id', function ($query) {
                $query->select('client_id')->from('deposits')->limit(1);
            })->delete();

            DB::commit();

            $this->info('Donnees de test nettoyees avec succes. 1 depot conserve avec ses relations.');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Erreur lors du nettoyage: {$e->getMessage()}");

            return Command::FAILURE;
        }
    }
}
