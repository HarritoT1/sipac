@extends('patient.patient_layout')
@section('content')
    <script>
        document.querySelector('a[title="Mis citas"]').classList.add('active');
    </script>

    <!-- Encabezado superior -->
    <div class="top-header">
        <h1 class="h3 mb-0 fw-bold text-dark">Detalle de la Sesión Clínica</h1>
        <a class="profile-section text-dark logout-link"
            href="{{ route('admin_detalle_usuario_paciente', $userAuth->patient->id) }}" title="{{ $userAuth->name }}"
            target="_self">
            <img src="{{ asset('storage/' . $userAuth->avatar_url) }}" alt="{{ $userAuth->name }}"
                class="profile-avatar shadow-sm image-responsive" />
            <div class="d-flex flex-column lh-1">
                <span class="fw-bold" style="font-size: 0.9rem;">{{ $userAuth->name }}</span>
                <span class="text-secondary" style="font-size: 0.8rem;">Paciente</span>
            </div>
        </a>
    </div>

    <div class="d-flex flex-column gap-4 mb-5">

        <div class="custom-card p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex gap-3 align-items-center">
                <div class="rounded-3 d-flex align-items-center justify-content-center text-white"
                    style="background-color: var(--main-color); width: 48px; height: 48px;">
                    <i class="bi bi-journal-text fs-5" style='transform: translate(-3px, -7px)'></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-1">Sesión Clínica #{{ $patientSessionNumber }} -
                        {{ $sessionRecord->appointment->patient->user->full_name }}</h5>
                    <span class="text-secondary small">Cita del
                        {{ $sessionRecord->appointment->scheduled_at->locale('es')->isoFormat('DD MMM, YYYY') }} ·
                        {{ $sessionRecord->appointment->scheduled_at->locale('es')->isoFormat('HH:mm') }}</span>
                </div>
            </div>

            <div class="text-center">
                <span class="field-label mb-0">Duración</span>
                <span class="field-value d-block">{{ $sessionRecord->appointment->duration }} minutos</span>
            </div>
            <span
                class="type-badge {{ $modalityColors[$sessionRecord->appointment->modality] }} px-3 py-1">{{ $modality[$sessionRecord->appointment->modality] }}</span>
        </div>

        <div class="row g-4">

            <!-- Diagnóstico principal -->
            <div class="col-12 col-md-6">
                <div class="custom-card p-4 h-100">
                    <h6 class="fw-bold text-dark mb-3">Diagnóstico principal</h6>
                    <p class="text-secondary small mb-0 lh-base">
                        {{ $sessionRecord->diagnosis }}
                    </p>
                </div>
            </div>

            <!-- Historial clínico -->
            <div class="col-12 col-md-6">
                <div class="custom-card p-4 h-100">
                    <h6 class="fw-bold text-dark mb-3">Historial clínico</h6>
                    <p class="text-secondary small mb-0 lh-base">
                        {{ $sessionRecord->clinical_history ?? 'Sin historial clínico.' }}
                    </p>
                </div>
            </div>

            <!-- Tratamiento asignado -->
            <div class="col-12 col-md-6">
                <div class="custom-card p-4 h-100">
                    <h6 class="fw-bold text-dark mb-3">Tratamiento asignado</h6>
                    <p class="text-secondary small mb-0 lh-base">
                        {{ $sessionRecord->treatment ?? 'Sin tratamiento asignado.' }}
                    </p>
                </div>
            </div>

            <!-- Medicamentos incluidos en el tratamiento asignado -->
            <div class="col-12 col-md-6">
                <div class="custom-card p-4 h-100">
                    <h6 class="fw-bold text-dark mb-3">Medicamentos incluidos en el tratamiento asignado</h6>
                    <p class="text-secondary small mb-0 lh-base">
                        {{ $sessionRecord->medications ?? 'Sin medicamentos asignados.' }}
                    </p>
                </div>
            </div>

            <!-- Evaluación psicológica final -->
            <div class="col-12 col-md-6">
                <div class="custom-card p-4 h-100">
                    <h6 class="fw-bold text-dark mb-3">Evaluación psicológica final</h6>
                    <p class="text-secondary small mb-0 lh-base">
                        {{ $sessionRecord->psychological_evaluation }}
                    </p>
                </div>
            </div>

            <!-- Notas de la sesión -->
            <div class="col-12 col-md-6">
                <div class="rounded-4 p-4 shadow-sm h-100 border-0" style="background-color: #fce7b8;">
                    <h6 class="fw-bold mb-3" style="color: #b45309;">Notas de la sesión</h6>
                    <p class="mb-0 small lh-base" style="color: #78350f;">
                        {{ $sessionRecord->therapy_notes ?? 'Sin notas de la sesión.' }}
                    </p>
                </div>
            </div>

        </div>

    </div>
@endsection
