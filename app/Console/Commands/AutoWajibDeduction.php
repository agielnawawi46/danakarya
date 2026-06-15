<?php

namespace App\Console\Commands;

use App\Models\Organization;
use App\Models\Saving;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Console\Command;

class AutoWajibDeduction extends Command
{
    protected $signature = 'app:auto-wajib-deduction';

    protected $description = 'Auto-create simpanan wajib for all active anggota based on payment method';

    public function handle()
    {
        $totalProcessed = 0;

        Organization::chunk(50, function ($organizations) use (&$totalProcessed) {
            foreach ($organizations as $org) {
                if ($org->payment_method !== 'Potong Gaji') {
                    $this->info("{$org->name}: Metode pembayaran bukan Potong Gaji. Lewati.");
                    continue;
                }

                $wajibAmount = $org->wajib_amount;
                $tagihanDay = (int) $org->tgl_tagihan;

                $today = now()->day;
                if ($today !== $tagihanDay) {
                    $this->info("{$org->name}: Hari ini bukan tanggal tagihan (tgl {$tagihanDay}). Lewati.");
                    continue;
                }

                Saving::unsetEventDispatcher();

                $count = 0;
                User::role('anggota')
                    ->where('status', 'active')
                    ->where('organization_id', $org->id)
                    ->chunk(100, function ($anggota) use ($org, $wajibAmount, &$count) {
                        $transactions = [];

                        foreach ($anggota as $user) {
                            $saving = Saving::firstOrCreate(
                                ['user_id' => $user->id, 'type' => 'wajib', 'organization_id' => $org->id],
                                ['balance' => 0, 'organization_id' => $org->id]
                            );

                            $saving->increment('balance', $wajibAmount);

                            $transactions[] = [
                                'organization_id' => $org->id,
                                'saving_id' => $saving->id,
                                'user_id' => $user->id,
                                'type' => 'setor',
                                'amount' => $wajibAmount,
                                'description' => 'Simpanan wajib otomatis bulan ' . now()->translatedFormat('F Y'),
                                'transaction_date' => now(),
                                'status' => 'approved',
                                'payment_method' => 'potong_gaji',
                                'verified_at' => now(),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];

                            $count++;
                        }

                        SavingsTransaction::insert($transactions);
                    });

                Saving::setEventDispatcher(app('events'));

                $this->info("{$org->name}: Berhasil memproses simpanan wajib untuk {$count} anggota.");
                $totalProcessed += $count;
            }
        });

        $this->info("Selesai. Total anggota diproses: {$totalProcessed}.");

        return 0;
    }
}
