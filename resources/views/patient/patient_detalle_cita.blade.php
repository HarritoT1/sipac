@extends('patient.patient_layout')
@section('content')
    <script>
        document.querySelector('a[title="Mis citas"]').classList.add('active');
    </script>

    <!-- Encabezado superior -->
    <div class="top-header">
        <h1 class="h3 mb-0 fw-bold text-dark">Detalle de la cita</h1>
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

    @if ($errors->any())
        <div class="alert alert-danger mt-3" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex flex-column gap-4 mb-5">

        <!-- Tarjeta 1: Información del Psicólogo Responsable -->
        <div class="custom-card p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('storage/' . $appointment->psychologist->user->avatar_url) }}"
                    alt="{{ $appointment->psychologist->user->name }}" class="profile-avatar shadow-sm image-responsive"
                    style="width: 50px; height: 50px;">
                <div class="d-flex flex-column">
                    <a href="{{ route('admin_detalle_usuario_psicologo', $appointment->psychologist->id) }}"
                        class="fw-bold link-detail" style="font-size: 1.3rem;" target="_self">
                        {{ $appointment->psychologist->user->full_name }}
                    </a>
                    <span class="text-secondary small">{{ $appointment->psychologist->user->email }}</span>
                </div>
            </div>
            <span class="fw-bold" style="color: var(--main-color);">Psicólog@</span>
        </div>

        <!-- Tarjeta 2: Información del Paciente y Horarios -->
        <div class="custom-card p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('storage/' . $appointment->patient->user->avatar_url) }}"
                        alt="{{ $appointment->patient->user->name }}" class="profile-avatar shadow-sm image-responsive"
                        style="width: 50px; height: 50px;">
                    <div class="d-flex flex-column">
                        <a href="{{ route('admin_detalle_usuario_paciente', $appointment->patient->id) }}"
                            class="link-detail fw-bold" style="font-size: 1rem; color: black !important;" target="_self">
                            {{ $appointment->patient->user->full_name }}
                        </a>
                        <span class="text-secondary small">{{ $appointment->patient->user->email }}</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span
                        class="badge-custom {{ $modalityColors[$appointment->modality] }}">{{ $modality[$appointment->modality] }}</span>
                    <span
                        class="badge-custom {{ $statusColors[$appointment->status] }}">{{ $status[$appointment->status] }}</span>
                </div>
            </div>

            <!-- Datos de Fecha, Hora y Duración -->
            <div class="row g-4">
                <div class="col-6 col-md-4 text-center">
                    <div class="field-label">Fecha programada de la Cita</div>
                    <div class="field-value">
                        {{ $appointment->scheduled_at->locale('es')->isoFormat('dddd, D \d\e MMMM \d\e\l YYYY') }}
                    </div>
                </div>
                <div class="col-6 col-md-2 text-center">
                    <div class="field-label">Hora</div>
                    <div class="field-value">{{ $appointment->scheduled_at->locale('es')->isoFormat('H:mm') }}</div>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="field-label">Duración Aprox. (minutos)</div>
                    <div class="field-value">{{ $appointment->duration }}</div>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="field-label">Fecha y hora de creación</div>
                    <div class="field-value">
                        {{ $appointment->created_at->locale('es')->isoFormat('YYYY-MM-DD H:m:ss') }}
                    </div>
                </div>
            </div>

        </div>

        <!-- Tarjeta 3: Motivo de la Cita -->
        <div class="custom-card p-4">
            <h2 class="section-title mb-2">Motivo de la Cita</h2>
            <p class="text-secondary mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                {{ $appointment->reason }}
            </p>
        </div>


        <div class="d-flex justify-content-end align-items-center gap-3 pt-2">
            @if ($appointment->status === 'completed' && $appointment->session_record)
                <a href="{{ route('query_session', $appointment->session_record->id) }}" class="link-detail"
                    style="width: auto;" target="_self">
                    Ir al registro de la sesión clinica
                </a>
            @endif

            @if ($appointment->status === 'scheduled')
                <a href="{{ route('reporte_cita', $appointment->id) }}" class="btn btn-custom-red px-4 py-2"
                    style="width: auto;" target="_blank">Generar comprobante de la cita (.pdf)</a></a>
            @endif
        </div>
    </div>
@endsection
