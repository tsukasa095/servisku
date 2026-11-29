<?php

namespace App\Notifications;

use App\Models\ServiceReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceReminderNotification extends Notification
{
    use Queueable;

    protected ServiceReminder $reminder;

    protected string $type;

    protected string $stage;

    public function __construct(
        ServiceReminder $reminder,
        string $type,
        string $stage
    ) {
        $this->reminder = $reminder;
        $this->type = $type;
        $this->stage = $stage;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Menentukan apakah pengingat sudah terlambat.
     */
    protected function isOverdue(): bool
    {
        $reminder = $this->reminder;
        $vehicle = $reminder->vehicle;

        if (
            $this->type === 'date' &&
            $reminder->target_date !== null &&
            $reminder->target_date->copy()->startOfDay()->lt(now()->startOfDay())
        ) {
            return true;
        }

        if (
            $this->type === 'odometer' &&
            $reminder->target_odometer !== null &&
            $vehicle &&
            $vehicle->current_odometer >= $reminder->target_odometer
        ) {
            return true;
        }

        return false;
    }

    /**
     * Mendapatkan keterangan tahap pengingat.
     */
    protected function getStageLabel(): string
    {
        return match ($this->stage) {
            '7_days' => '7 Hari Sebelum Servis',
            '3_days' => '3 Hari Sebelum Servis',
            '500_km' => '500 KM Sebelum Target Servis',
            '200_km' => '200 KM Sebelum Target Servis',
            'due' => 'Target Servis Tercapai',
            default => 'Pengingat Servis',
        };
    }

    /**
     * Membuat isi email pengingat servis.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $reminder = $this->reminder;
        $vehicle = $reminder->vehicle;

        $overdue = $this->isOverdue();
        $status = $overdue ? 'Terlambat' : 'Segera';

        $mail = (new MailMessage)
            ->subject("Pengingat Servis Kendaraan - {$status}")
            ->greeting("Halo {$notifiable->name},")
            ->line('ServisKu memberikan pengingat servis kendaraan untuk Anda.')
            ->line('Tahap pengingat: ' . $this->getStageLabel())
            ->line("Pengingat: {$reminder->title}")
            ->line("Kendaraan: {$vehicle->name}");

        if (
            $this->type === 'date' &&
            $reminder->target_date !== null
        ) {
            $mail->line(
                'Target tanggal servis: ' .
                $reminder->target_date->format('d-m-Y')
            );
        }

        if (
            $this->type === 'odometer' &&
            $reminder->target_odometer !== null
        ) {
            $mail->line(
                'Target kilometer: ' .
                number_format($reminder->target_odometer, 0, ',', '.') .
                ' km'
            );

            $mail->line(
                'Kilometer kendaraan saat ini: ' .
                number_format($vehicle->current_odometer, 0, ',', '.') .
                ' km'
            );
        }

        $mail->line(
            $overdue
                ? 'Target servis telah terlewati. Segera lakukan pemeriksaan kendaraan.'
                : 'Perhatikan jadwal servis kendaraan Anda agar tetap dalam kondisi baik.'
        );

        return $mail
            ->action(
                'Lihat Detail Pengingat',
                route('service-reminders.show', $reminder->id)
            )
            ->line('Terima kasih telah menggunakan ServisKu.');
    }

    /**
     * Menyimpan notifikasi ke database.
     */
    public function toArray(object $notifiable): array
    {
        $overdue = $this->isOverdue();

        return [
            'reminder_id' => $this->reminder->id,
            'title' => $this->reminder->title,
            'vehicle_name' => $this->reminder->vehicle->name,
            'type' => $this->type,
            'stage' => $this->stage,
            'stage_label' => $this->getStageLabel(),
            'target_date' => $this->reminder->target_date?->format('Y-m-d'),
            'target_odometer' => $this->reminder->target_odometer,
            'status' => $overdue ? 'Terlambat' : 'Segera',
            'message' => $overdue
                ? 'Pengingat servis kendaraan Anda sudah melewati target.'
                : 'Pengingat servis kendaraan Anda perlu segera diperhatikan.',
        ];
    }
}
