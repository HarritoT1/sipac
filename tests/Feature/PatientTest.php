<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class PatientTest extends TestCase
{
    use DatabaseTransactions;

    public function test_creacion_paciente_exitoso(): void
    {
        //dd(config('database.connections.mysql.database'));

        // Apagar middlewares para token csrf y validación de email verificado.
        $this->withoutMiddleware([
            VerifyCsrfToken::class,
            EnsureEmailIsVerified::class
        ]);

        $psychologistUser = User::where('rol_id', '2')->inRandomOrder()->first();

        $this->actingAs($psychologistUser);

        $emergencyContactsString = '[{"id":1796709300124,"name":"María Elena Gómez","relationship":"madre","phone_number":"5512345678","email":"maria.gomez@example.com","is_primary":true},{"id":1796709300125,"name":"Carlos Alberto Pérez","relationship":"padre","phone_number":"5587654321","email":null,"is_primary":false}]';

        $newPatientData = [
            'full_name' => 'Test Patient',
            'name' => 'testPatient',
            'email' => 'testPatient@example.com',
            'phone_number' => '5555555555',
            'password' => 'password',
            'confirm_password' => 'password',
            'curp' => 'CATH025632HMCRRRA0',
            'home_address' => 'Calle 1',
            'birth_date' => '2003-12-15',
            'gender' => 'masculino',
            'emergency_contacts' => $emergencyContactsString
        ];

        $emergencyContacts = json_decode($emergencyContactsString, true);

        if (!is_array($emergencyContacts)) $this->fail('Esta prueba falló al deserializar el JSON.');

        $response = $this->from('/admin-registrar-paciente')->post('/store-patient', $newPatientData);

        //$response->dump();

        $lastPatient = User::with('patient')->where('curp', $newPatientData['curp'])->firstOrFail()->patient;

        //dump($lastPatient->toArray());

        $this->assertNotNull($lastPatient);

        $response->assertStatus(302)
            ->assertRedirect('/admin-detalle-usuario-paciente/' . $lastPatient->id) // Valida que la ruta a la que redirige es la correcta.
            ->assertSessionHas('message', 'Paciente registrado correctamente.')
            ->assertSessionHasNoErrors(); // Asegura que no hay errores en la sesión.

        // Seguir la redirección y validar la vista.
        $follow = $this->get('/admin-detalle-usuario-paciente/' . $lastPatient->id);

        $follow->assertOk()
            ->assertViewIs('psychologist.psycho_detalle_usuario_paciente')
            ->assertViewHas('patient', function ($patient) use ($lastPatient) {
                return $patient->id == $lastPatient->id;
            })
            ->assertSee("Detalle del paciente")
            ->assertSee($newPatientData['full_name']);

        $this->assertDatabaseHas('users', [
            'id'           => $lastPatient->user->id,
            'full_name'    => $newPatientData['full_name'],
            'name'         => $newPatientData['name'],
            'email'        => $newPatientData['email'],
            'phone_number' => $newPatientData['phone_number'],
            'curp'         => strtoupper($newPatientData['curp']),
            'home_address' => $newPatientData['home_address'],
            'avatar_url'   => 'UploadFiles/default-avatar.png',
            'rol_id'       => Role::where('slug', 'patient')->value('id') ?? 3,
        ]);

        $this->assertDatabaseHas('patients', [
            'user_id'    => $lastPatient->user_id,
            'birth_date' => $newPatientData['birth_date'],
            'gender'     => $newPatientData['gender'],
        ]);

        $this->assertDatabaseHas('emergency_contacts', [
            'patient_id'   => $lastPatient->id,
            'name'         => $emergencyContacts[0]['name'],
            'relationship' => $emergencyContacts[0]['relationship'],
            'phone_number' => $emergencyContacts[0]['phone_number'],
            'email'        => $emergencyContacts[0]['email'],
            'is_primary'   => $emergencyContacts[0]['is_primary'],
        ]);

        $this->assertDatabaseHas('emergency_contacts', [
            'patient_id'   => $lastPatient->id,
            'name'         => $emergencyContacts[1]['name'],
            'relationship' => $emergencyContacts[1]['relationship'],
            'phone_number' => $emergencyContacts[1]['phone_number'],
            'email'        => $emergencyContacts[1]['email'],
            'is_primary'   => $emergencyContacts[1]['is_primary'],
        ]);
    }
}
