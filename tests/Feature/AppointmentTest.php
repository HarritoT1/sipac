<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Support\Facades\Hash;
use App\Models\Patient;
use App\Models\Appointment;

class AppointmentTest extends TestCase
{
    use DatabaseTransactions;

    public function test_creacion_cita_exitosa(): void
    {
        //dd(config('database.connections.mysql.database'));

        // Apagar middlewares para token csrf y validación de email verificado.
        $this->withoutMiddleware([
            VerifyCsrfToken::class,
            EnsureEmailIsVerified::class
        ]);

        $psychologistUser = User::with('psychologist')->where('rol_id', '2')->inRandomOrder()->firstOrFail();

        $this->actingAs($psychologistUser);

        $patient = Patient::whereHas('user', function ($query) {
            $query->where('is_active', true)->where('is_visible', true);
        })->inRandomOrder()->firstOrFail();

        $newAppointmentData = [
            'patient_id' => $patient->id,
            'scheduled_at' => '2030-12-15T13:11',
            'duration' => '120',
            'modality' => 'in_person',
            'reason' => 'Cita médica...'
        ];

        $response = $this->from('/registrar-cita')->post('/store-appointment', $newAppointmentData);

        //$response->dump();

        $lastAppointment = Appointment::where('scheduled_at', $newAppointmentData['scheduled_at'])->firstOrFail();

        //dump($lastAppointment->toArray());

        $this->assertNotNull($lastAppointment);

        $response->assertStatus(302)
            ->assertRedirect('/query-appointment/' . $lastAppointment->id) // Valida que la ruta a la que redirige es la correcta.
            ->assertSessionHas('message', 'Cita creada exitosamente.')
            ->assertSessionHasNoErrors(); // Asegura que no hay errores en la sesión.

        // Seguir la redirección y validar la vista.
        $follow = $this->get('/query-appointment/' . $lastAppointment->id);

        $follow->assertOk()
            ->assertViewIs('psychologist.psycho_detalle_cita')
            ->assertViewHas('appointment', function ($appointment) use ($lastAppointment) {
                return $appointment->id == $lastAppointment->id;
            })
            ->assertSee("Detalle de la cita")
            ->assertSee($newAppointmentData['reason']);

        $this->assertDatabaseHas('appointments',  [
            'patient_id' => $newAppointmentData['patient_id'],
            'psychologist_id' => $psychologistUser->psychologist->id,
            'scheduled_at' => $newAppointmentData['scheduled_at'],
            'duration' => $newAppointmentData['duration'],
            'modality' => $newAppointmentData['modality'],
            'reason' => $newAppointmentData['reason']
        ]);
    }
}
