<?php

namespace App\Providers;

use App\Models\Appointment;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use App\Models\Role;
use App\Policies\RolePolicy;
use App\Models\Patient;
use App\Policies\PatientPolicy;
use App\Models\Psychologist;
use App\Models\SessionRecord;
use App\Policies\PsychologistPolicy;
use App\Models\User;
use App\Policies\AppointmentPolicy;
use App\Policies\SessionRecordPolicy;
use App\Policies\UserPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verifica tu correo electrónico ' . config('app.name'))
                ->greeting("¡Hola estimado usuario {$notifiable->name}! Te saluda " . config('app.name') . '.')
                ->line('Gracias por registrarte en nuestra plataforma.')
                ->line('Por favor verifica tu correo electrónico haciendo clic en el botón de abajo.')
                ->action('Verificar correo electrónico', $url)
                ->line('Si no creaste una cuenta, puedes ignorar este mensaje.')
                ->salutation('Saludos, ' . config('app.name'));
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = config('app.url') . "/reset-password/" . $token . "?email=" . urlencode($notifiable->email);

            return (new MailMessage)
                ->subject('Restablecimiento de contraseña ' . config('app.name'))
                ->greeting("¡Hola estimado usuario {$notifiable->name}! Te saluda " . config('app.name') . '.')
                ->line('Para restablecer tu contraseña, haz clic en el botón de abajo.')
                ->action('Restablecer contraseña', $url)
                ->line('Este enlace de restablecimiento de contraseña caducará a las: ' . now()->addMinutes(config('auth.passwords.users.expire'))->format('H:i'))
                ->line('Si no solicitaste restablecer tu contraseña, puedes ignorar este mensaje.')
                ->salutation('Saludos, ' . config('app.name'));
        });

        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Patient::class, PatientPolicy::class);
        Gate::policy(Psychologist::class, PsychologistPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Appointment::class, AppointmentPolicy::class);
        Gate::policy(SessionRecord::class, SessionRecordPolicy::class);
    }
}
