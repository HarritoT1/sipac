<?php

namespace Tests\Feature;

use App\Models\Psychologist;
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class PsychologistTest extends TestCase
{
    use DatabaseTransactions;

    public function test_creacion_psicologo_exitoso(): void
    {
        //dd(config('database.connections.mysql.database'));

        // Apagar middlewares para token csrf.
        $this->withoutMiddleware([
            VerifyCsrfToken::class,
        ]);

        $adminUser = User::where('rol_id', '1')->first();

        $this->actingAs($adminUser);

        $newPsychologistData = [
            'full_name' => 'Test Psichologist',
            'name' => 'testPsycho',
            'email' => 'testPsycho@example.com',
            'phone_number' => '558585858585',
            'password' => 'password',
            'confirm_password' => 'password',
            'specialty' => ['ansiedad', 'depresión'],
            'professional_license' => 'CATH5414D',
            'curp' => 'CATH025632HMCRRRA5',
            'home_address' => 'Calle 1',
            'years_experience' => '5',
            'consultation_fee' => '250.00',
            'professional_bio' => 'Nada que compartir...',
        ];

        $response = $this->from('/admin-registrar-psicologo')->post('/store-psychologist', $newPsychologistData);

        $lastPsychologist = Psychologist::where('professional_license', $newPsychologistData['professional_license'])->first();

        $this->assertNotNull($lastPsychologist);

        //dd($lastPsychologist);

        $response->assertStatus(302)
            ->assertRedirect('/admin-detalle-usuario-psicologo/' . $lastPsychologist->id) // Valida que la ruta a la que redirige es la correcta.
            ->assertSessionHas('message', 'Psicólogo registrado correctamente.')
            ->assertSessionHasNoErrors(); // Asegura que no hay errores en la sesión.

        // Seguir la redirección y validar la vista.
        $follow = $this->get('/admin-detalle-usuario-psicologo/' . $lastPsychologist->id);

        $follow->assertOk()
            ->assertViewIs('admin.admin_detalle_usuario_psicologo')
            ->assertViewHas('psychologist', function ($psychologist) use ($lastPsychologist) {
                return $psychologist->id == $lastPsychologist->id;
            })
            ->assertSee("Detalle del psicólogo")
            ->assertSee($newPsychologistData['full_name']);

        $this->assertDatabaseHas('users', [
            'id'           => $lastPsychologist->user->id,
            'full_name'    => $newPsychologistData['full_name'],
            'name'         => $newPsychologistData['name'],
            'email'        => $newPsychologistData['email'],
            'phone_number' => $newPsychologistData['phone_number'],
            'curp'         => strtoupper($newPsychologistData['curp']),
            'home_address' => $newPsychologistData['home_address'],
            'avatar_url'   => 'UploadFiles/default-avatar.png',
            'rol_id'       => Role::where('slug', 'psychologist')->value('id') ?? 2,
        ]);

        $this->assertDatabaseHas('psychologists', [
            'user_id'              => $lastPsychologist->user_id,
            'professional_license' => strtoupper($newPsychologistData['professional_license']),
            'years_experience'     => $newPsychologistData['years_experience'],
            'consultation_fee'     => $newPsychologistData['consultation_fee'],
            'professional_bio'     => $newPsychologistData['professional_bio'],
            'specialty'            => implode(',', $newPsychologistData['specialty']),
        ]);
    }
}
