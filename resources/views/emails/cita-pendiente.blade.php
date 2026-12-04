<x-mail::message>
# Recordatorio de cita pendiente

Hola, te informamos que tienes una cita registrada en SIPAC. Adjunto a este correo encontrarás tu **comprobante en formato PDF**.

<x-mail::panel>
**Detalles de la Cita:**

* **Fecha y Hora:** {{ $appointment->scheduled_at }}
* **Duración:** {{ $appointment->duration }} minutos
* **Modalidad:** {{ $modality }}
* **Estado:** {{ $status }}
* **Razón de la cita:** {{ $appointment->reason }}
* **Psicólogo:** {{ $appointment->psychologist->user->full_name }}
* **Paciente:** {{ $appointment->patient->user->full_name }}
</x-mail::panel>

Si necesitas revisar más información o gestionar tu horario, puedes ingresar a la plataforma:

<x-mail::button :url="route('login')" color="primary">
Ver detalles en SIPAC
</x-mail::button>

Saludos,<br>
{{ config('app.name') }}.
</x-mail::message>
