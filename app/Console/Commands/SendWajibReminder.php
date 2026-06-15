<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Console\Command;

class SendWajibReminder extends Command
{
    protected $signature = 'app:send-wajib-reminder';

    protected $description = 'Send reminder notifications for wajib savings due date';

    public function handle()
    {
        $organizations = Organization::cursor();

        $totalSent = 0;

        foreach ($organizations as $org) {
            if ($org->payment_method !== 'Transfer Manual') {
                $this->info("{$org->name}: Metode pembayaran bukan Transfer Manual. Lewati.");
                continue;
            }

            $wajibAmount = $org->wajib_amount;
            $tagihanDay = (int) $org->tgl_tagihan;

            $today = now()->day;
            if ($today !== $tagihanDay) {
                $this->info("{$org->name}: Hari ini bukan tanggal tagihan (tgl {$tagihanDay}). Lewati.");
                continue;
            }

            $count = 0;
            User::role('anggota')
                ->where('status', 'active')
                ->where('organization_id', $org->id)
                ->chunk(100, function ($anggota) use ($org, $wajibAmount, $tagihanDay, &$count) {
                    $logs = [];

                    foreach ($anggota as $user) {
                        $logs[] = [
                            'organization_id' => $org->id,
                            'user_id' => $user->id,
                            'action' => 'wajib_reminder',
                            'description' => 'Pengingat: Simpanan wajib Rp ' . number_format($wajibAmount) . ' bulan ' . now()->translatedFormat('F Y') . " harus dibayar sebelum tgl {$tagihanDay}",
                            'ip_address' => 'system',
                            'user_agent' => 'System Scheduler',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $count++;
                    }

                    ActivityLog::insert($logs);
                });

            $this->info("{$org->name}: Pengingat simpanan wajib dikirim untuk {$count} anggota.");
            $totalSent += $count;
        }

        $this->info("Selesai. Total pengingat terkirim: {$totalSent}.");

        return 0;
    }
}
