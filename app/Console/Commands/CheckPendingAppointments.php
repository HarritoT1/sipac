<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\CitaPendienteMail;
use Illuminate\Support\Facades\Log;

use function Symfony\Component\Clock\now;

#[Signature('appointments:check')]
#[Description('Verifica si hay citas pendientes, además de faltar exactamente 24 horas y envía notificaciones a los psicólogos y pacientes.')]
class CheckPendingAppointments extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $notifications = \App\Models\Notification::where('status', 'pending')->whereDate('day_of_notification', today()->format('Y-m-d'))->whereTime('day_of_notification', '>=', now()->format('H') . ':00:00')->whereTime('day_of_notification', '<=', now()->format('H') . ':59:59')->get();

        $notifications->load('appointment.patient.user', 'appointment.psychologist.user');

        foreach ($notifications as $notification) {
            try {
                Mail::to($notification->appointment->patient->user->email)->send(new CitaPendienteMail($notification->appointment));
                Mail::to($notification->appointment->psychologist->user->email)->send(new CitaPendienteMail($notification->appointment));
                $notification->status = 'sent';
            } catch (\Throwable $th) {
                $notification->status = 'failed';
                Log::error('Error al enviar notificación de cita pendiente: ' . $th->getMessage());
            }
            $notification->save();
        }
    }
}
