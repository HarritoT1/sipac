@extends('psychologist.psycho_layout')
@section('content')
    <script>
        document.querySelector('a[title="Mis citas"]').classList.add('active');
    </script>

    <!-- Encabezado superior -->
    <div class="top-header">
        <h1 class="h3 mb-0 fw-bold text-dark">Registrar Nueva Sesión Clínica</h1>
        <a class="profile-section text-dark logout-link"
            href="{{ route('admin_detalle_usuario_psicologo', $userAuth->psychologist->id) }}" title="{{ $userAuth->name }}"
            target="_self">
            <img src="{{ asset('storage/' . $userAuth->avatar_url) }}" alt="{{ $userAuth->name }}"
                class="profile-avatar shadow-sm image-responsive" />
            <div class="d-flex flex-column lh-1">
                <span class="fw-bold" style="font-size: 0.9rem;">{{ $userAuth->name }}</span>
                <span class="text-secondary" style="font-size: 0.8rem;">Psicólog@</span>
            </div>
        </a>
    </div>

    <div class="form-card-full p-4 p-md-5 mb-5">

        <div class="mb-4">
            <h2 class="h5 fw-bold text-dark mb-1">Formulario de Historial Clínico</h2>
            <p class="text-secondary small mb-0">Complete los campos profesionales para registrar la evolución terapéutica
                del paciente tras cada cita.</p>
        </div>

        <div class="card border-2 rounded-4 p-4 mb-4 bg-white shadow-none" style="border-color: #e0e0e0 !important;">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('storage/' . $appointment->patient->user->avatar_url) }}"
                    alt="{{ $appointment->patient->user->name }}" class="profile-avatar shadow-sm image-responsive mx-0" />
                <div>
                    <h5 class="fw-bold text-dark mb-0 fs-5">{{ $appointment->patient->user->full_name }}</h5>
                    <span class="text-secondary small">{{ $appointment->patient->user->email }}</span>
                </div>
            </div>

            <hr class="border-secondary-subtle opacity-25 my-4">

            <div class="row text-center g-2">
                <div class="col-4">
                    <span class="text-secondary d-block small mb-1">Genero</span>
                    <span class="fw-bold text-dark fs-6 text-capitalize">{{ $appointment->patient->gender }}</span>
                </div>
                <div class="col-4">
                    <span class="text-secondary d-block small mb-1">Fecha nacimiento</span>
                    <span
                        class="fw-bold text-dark fs-6">{{ $appointment->patient->birth_date->locale('es')->isoFormat('DD \d\e MMMM \d\e\l YYYY') }}</span>
                </div>
                <div class="col-4">
                    <span class="text-secondary d-block small mb-1">CURP</span>
                    <span class="fw-bold text-dark fs-6">{{ $appointment->patient->user->curp }}</span>
                </div>
            </div>
        </div>

        <form id="sessionForm" class="needs-validation" novalidate method="post" action="{{ route('store_session') }}"
            enctype="application/x-www-form-urlencoded" autocomplete="off">
            @csrf
            <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

            <!-- Diagnóstico principal -->
            <div class="mb-4">
                <label for="diagnosis" class="custom-label">Diagnóstico principal</label>
                <textarea id="diagnosis" name="diagnosis" class="form-control" rows="5" placeholder="El paciente..." required
                    maxlength="2000">{{ old('diagnosis') }}</textarea>
                <div class="invalid-feedback">Ingresa el diagnóstico principal.</div>
            </div>

            <!-- Historial clínico -->
            <div class="mb-4">
                <label for="clinical_history" class="custom-label">Historial clínico</label>
                <textarea id="clinical_history" name="clinical_history" class="form-control" rows="5"
                    placeholder="El paciente en sesiones pasadas..." maxlength="2000">{{ old('clinical_history') }}</textarea>
                <div class="invalid-feedback">Ingresa el historial clínico.</div>
            </div>

            <!-- Tratamiento asignado -->
            <div class="mb-4">
                <label for="treatment" class="custom-label">Tratamiento asignado</label>
                <textarea id="treatment" name="treatment" class="form-control" rows="5"
                    placeholder="Escribe aquí el tratamiento asignado..." maxlength="2000">{{ old('treatment') }}</textarea>
                <div class="invalid-feedback">Ingresa el tratamiento asignado.</div>
            </div>

            <!-- Medicamentos incluidos en el tratamiento asignado -->
            <div class="mb-4">
                <label for="medications" class="custom-label">Medicamentos incluidos en el tratamiento asignado</label>
                <textarea id="medications" name="medications" class="form-control" rows="5"
                    placeholder="Escribe los medicamentos y dosis asignadas..." maxlength="2000">{{ old('medications') }}</textarea>
                <div class="invalid-feedback">Ingresa los medicamentos y dosis asignadas.</div>
            </div>

            <!-- Evaluación psicológica final -->
            <div class="mb-4">
                <label for="psychological_evaluation" class="custom-label">Evaluación psicológica final</label>
                <textarea id="psychological_evaluation" name="psychological_evaluation" class="form-control" rows="5"
                    placeholder="Escribe aquí tu conclusión..." required maxlength="2000">{{ old('psychological_evaluation') }}</textarea>
                <div class="invalid-feedback">Ingresa la evaluación psicológica final.</div>
            </div>

            <!-- Notas de la sesión -->
            <div class="mb-4">
                <label for="therapy_notes" class="custom-label">Notas de la sesión</label>
                <textarea id="therapy_notes" name="therapy_notes" class="form-control" rows="5"
                    placeholder="Apuntes de observación de comportamiento, modulación emocional..." maxlength="2000">{{ old('therapy_notes') }}</textarea>
                <div class="invalid-feedback">Ingresa las notas de la sesión.</div>
            </div>

            <div class="form-actions border-top pt-4 mt-5">
                <a href="{{ route('query_appointment', ['appointment' => $appointment->id]) }}" class="btn btn-cancel"
                    target="_self">Cancelar</a>
                <button type="submit" class="btn btn-custom-red px-4 py-2 rounded-3 shadow-sm">
                    Registrar Sesión
                </button>
            </div>

        </form>

        @if ($errors->any())
            <div class="alert alert-danger mt-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
