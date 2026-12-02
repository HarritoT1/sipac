@extends('psychologist.psycho_layout')
@section('content')
    <script>
        document.querySelector('a[title="Registrar cita"]').classList.add('active');
    </script>

    <!-- Encabezado superior -->
    <div class="top-header">
        <h1 class="h3 mb-0 fw-bold text-dark">Registrar cita</h1>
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

    <div class="row justify-content-center mb-5">
        <div class="col-12 col-xl-10">
            <div class="custom-card px-4 py-5">

                <div class="mb-4">
                    <h2 class="h5 fw-bold text-dark mb-1">Programación de Consulta Médica</h2>
                    <p class="text-secondary small mb-0">Ingresa los detalles para programar una nueva cita con un paciente
                        registrado en SIPAC.</p>
                </div>

                <form id="registrarCitaForm" action="{{ route('store_appointment') }}" method="post"
                    class="needs-validation" novalidate autocomplete="off" enctype="application/x-www-form-urlencoded">
                    @csrf

                    <div class="mb-4">
                        <label for="patient_id" class="form-label">Paciente</label>
                        <select id="patient_id" name="patient_id" class="form-select" required>
                            <option value="">Selecciona un paciente...</option>
                            @if (!$patients->isEmpty())
                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                                        {{ $patient->user->full_name }}
                                        ({{ $patient->user->email }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        <div class="invalid-feedback">Selecciona un paciente existente.</div>
                    </div>

                    <!-- Fecha y Duración -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="scheduled_at" class="form-label">Fecha y hora de la Cita</label>
                            <input type="datetime-local" id="scheduled_at" name="scheduled_at"
                                value="{{ old('scheduled_at') }}" class="form-control text-uppercase" required />
                            <div class="invalid-feedback">Ingresa la fecha y hora de la cita.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="duration" class="form-label">Duración (minutos), determinará su
                                disponibilidad</label>
                            <input type="number" id="duration" name="duration" class="form-control"
                                value="{{ old('duration') }}" min="15" max="255" step="1" required />
                            <div class="invalid-feedback">Ingresa la duración de la cita (15 - 255 minutos).</div>
                        </div>
                    </div>

                    <!-- Modalidad -->
                    <div class="mb-4 text-center">
                        <label class="form-label d-block mb-3">Modalidad</label>
                        <div class="d-flex justify-content-center align-items-center gap-4">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input class="form-check-input" type="radio" name="modality" id="modalidadPresencial"
                                    @checked(old('modality') == 'in_person') value="in_person" required />
                                <label class="form-check-label text-dark small" for="modalidadPresencial">
                                    Presencial (Consultorio)
                                </label>
                            </div>
                            <div class="form-check d-flex align-items-center gap-2">
                                <input class="form-check-input" type="radio" name="modality" id="modalidadVirtual"
                                    @checked(old('modality') == 'online') value="online" />
                                <label class="form-check-label text-dark small" for="modalidadVirtual">
                                    Virtual (Videollamada)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Motivo de la Cita -->
                    <div>
                        <label for="reason" class="form-label">Motivo de la Cita</label>
                        <textarea id="reason" name="reason" class="form-control" rows="4"
                            placeholder="Escriba el motivo de la cita..." required minlength="5" maxlength="5000">{{ old('reason') }}</textarea>
                        <div class="invalid-feedback">Ingresa el motivo de la cita.</div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="form-actions border-top border-secondary pt-4">
                        <button type="submit" class="btn btn-custom-red px-4 py-2 rounded-3 shadow-sm">
                            Programar Cita
                        </button>
                    </div>

                </form>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
