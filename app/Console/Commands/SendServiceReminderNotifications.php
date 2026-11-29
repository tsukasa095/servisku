<?php

namespace App\Console\Commands;

use App\Models\ServiceReminder;
use App\Notifications\ServiceReminderNotification;
use Illuminate\Console\Command;

class SendServiceReminderNotifications extends Command
{
    protected $signature = 'app:send-service-reminder-notifications';

    protected $description = 'Memeriksa pengingat tanggal servis dan mengirim notifikasi bertahap kepada pengguna';

    public function handle(): int
    {
        $reminders = ServiceReminder::with('vehicle.user')
            ->where('is_active', true)
            ->whereNull('completed_at')
            ->whereIn('reminder_type', ['date', 'both'])
            ->whereNotNull('target_date')
            ->get();

        $sentCount = 0;

        foreach ($reminders as $reminder) {
            $vehicle = $reminder->vehicle;
            $user = $vehicle?->user;

            if (!$vehicle || !$user) {
                continue;
            }

            if (!$user->hasVerifiedEmail()) {
                continue;
            }

            $daysUntil = now()->startOfDay()->diffInDays(
                $reminder->target_date->copy()->startOfDay(),
                false
            );

            $firstThreshold = (int) $reminder->threshold_days;

            /*
             * TAHAP PERTAMA:
             * Mengikuti threshold_days yang diatur pengguna.
             */
            if (
                $firstThreshold > 3 &&
                $daysUntil <= $firstThreshold &&
                $daysUntil > 3 &&
                !$reminder->date_notified_7_days_at
            ) {
                $this->sendReminder(
                    $reminder,
                    '7_days',
                    'date_notified_7_days_at',
                    $sentCount
                );
            }

            /*
             * TAHAP KEDUA:
             * 3 hari sebelum tanggal target.
             */
            elseif (
                $daysUntil <= 3 &&
                $daysUntil > 0 &&
                !$reminder->date_notified_3_days_at
            ) {
                $this->sendReminder(
                    $reminder,
                    '3_days',
                    'date_notified_3_days_at',
                    $sentCount
                );
            }

            /*
             * TAHAP KETIGA:
             * Pada hari target atau setelahnya.
             */
            elseif (
                $daysUntil <= 0 &&
                !$reminder->date_notified_due_at
            ) {
                $this->sendReminder(
                    $reminder,
                    'due',
                    'date_notified_due_at',
                    $sentCount
                );
            }
        }

        $this->info(
            "Pemeriksaan selesai. {$sentCount} notifikasi berhasil diproses."
        );

        return self::SUCCESS;
    }

    private function sendReminder(
        ServiceReminder $reminder,
        string $stage,
        string $timestampColumn,
        int &$sentCount
    ): void {
        $user = $reminder->vehicle->user;

        $user->notify(
            new ServiceReminderNotification(
                $reminder,
                'date',
                $stage
            )
        );

        $reminder->{$timestampColumn} = now();
        $reminder->last_notified_at = now();
        $reminder->save();

        $sentCount++;
    }
}
