<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\SessionRecord;
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Support\Facades\Hash;

class SessionRecordTest extends TestCase
{
    use DatabaseTransactions;

    public function test_creacion_session_terapeutica_exitosa(): void
    {
        //dd(config('database.connections.mysql.database'));

        // Apagar middlewares para token csrf y validación de email verificado.
        $this->withoutMiddleware([
            VerifyCsrfToken::class,
            EnsureEmailIsVerified::class
        ]);

        $psychologistUser = User::with('psychologist')->where('rol_id', '2')->inRandomOrder()->firstOrFail();

        $this->actingAs($psychologistUser);

        $appointment = Appointment::factory()->count(1)->state([
            'psychologist_id' => $psychologistUser->psychologist->id,
            "status" => "completed"
        ])->create()[0];

        //dd($appointment);

        $newSessionRecordData = [
            'appointment_id' => $appointment->id,
            'diagnosis' => 'Texto de prueba...',
            'clinical_history' => 'Texto de prueba...',
            'treatment' => 'Texto de prueba...',
            'medications' => 'Texto de prueba...',
            'psychological_evaluation' => 'Texto de prueba...',
            'therapy_notes' => 'Texto de prueba...',
        ];

        $response = $this->from('/registrar-session/' . $appointment->id)->post('/store-session', $newSessionRecordData);

        //$response->dump();

        $lastSessionRecord = SessionRecord::where('psychological_evaluation', $newSessionRecordData['psychological_evaluation'])->firstOrFail();

        //dump($lastSession->toArray());

        $this->assertNotNull($lastSessionRecord);

        $response->assertStatus(302)
            ->assertRedirect('/query-session/' . $lastSessionRecord->id) // Valida que la ruta a la que redirige es la correcta.
            ->assertSessionHas('success', 'Registro de sesión terapéutica exitoso.')
            ->assertSessionHasNoErrors(); // Asegura que no hay errores en la sesión.

        // Seguir la redirección y validar la vista.
        $follow = $this->get('/query-session/' . $lastSessionRecord->id);

        $follow->assertOk()
            ->assertViewIs('psychologist.psycho_detalle_session')
            ->assertViewHas('sessionRecord', function ($sessionRecord) use ($lastSessionRecord) {
                return $sessionRecord->id == $lastSessionRecord->id;
            })
            ->assertSee("Detalle de la Sesión Clínica")
            ->assertSee($newSessionRecordData['psychological_evaluation']);

        $this->assertDatabaseHas('session_records',  [
            'id' => $lastSessionRecord->id,
            'appointment_id' => $appointment->id,
            'diagnosis' => $newSessionRecordData['diagnosis'],
            'clinical_history' => $newSessionRecordData['clinical_history'],
            'treatment' => $newSessionRecordData['treatment'],
            'medications' => $newSessionRecordData['medications'],
            'psychological_evaluation' => $newSessionRecordData['psychological_evaluation'],
            'therapy_notes' => $newSessionRecordData['therapy_notes'],
        ]);
    }
}
