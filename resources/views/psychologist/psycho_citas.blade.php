@extends('psychologist.psycho_layout')
@section('content')
    <script>
        document.querySelector('a[title="Mis citas"]').classList.add('active');
    </script>

    <!-- Encabezado superior -->
    <div class="top-header">
        <h1 class="h3 mb-0 fw-bold text-dark">Mis citas</h1>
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

    <div class="d-flex justify-content-between align-items-center mb-4 gap-4">
        <div style="width: 60%;">
            <h2 class="h5 fw-bold mb-1 text-dark">Historial y Agenda de Citas</h2>
            <p class="text-secondary mb-0 small">Gestiona las citas en diferentes estados y modalidades de todos los
                pacientes.</p>
        </div>
        <a class="btn btn-custom-red px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2" target="_self"
            href="{{ route('registrar_cita') }}" title="Registrar cita">
            <i class="bi bi-plus-lg text-white" style="transform: translate(-1px, -2px);"></i> Registrar Cita
        </a>
    </div>

    <!-- Filtros y Búsqueda -->
    <form id="filterForm" action="{{ route('psycho_citas') }}" method="get" enctype="application/x-www-form-urlencoded"
        novalidate autocomplete="off" class="needs-validation">
        @csrf
        <input id="page" type="hidden" name="page" value="{{ $appointments->currentPage() }}" />

        <div class="p-3 mb-4 bg-white rounded-3 shadow-sm border border-light">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-secondary border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" data-bs-theme="light" class="form-control border-start-0 border-secondary"
                            name="nameOrEmail" id="nameOrEmail" placeholder="Buscar por nombre o email..." maxlength="255"
                            value="{{ request('nameOrEmail', '') }}" />
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-secondary border-end-0 small">Fecha programada:</span>
                        <input
                            class="form-control border-start-0 text-secondary ps-1 border-secondary text-start text-uppercase"
                            name="scheduled_at" id="scheduled_at" type="date" placeholder="Fecha programada"
                            value="{{ request('scheduled_at', '') }}" />
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-secondary border-end-0 small">Modalidad:</span>
                        <select class="form-select border-start-0 text-secondary ps-1 border-secondary" name="modality"
                            id="modality" style="cursor: pointer;">
                            <option value="">Ambas</option>
                            <option value="online" @selected(request('modality') === 'online')>Virtual</option>
                            <option value="in_person" @selected(request('modality') === 'in_person')>Presencial</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-secondary border-end-0 small">Estado:</span>
                        <select class="form-select border-start-0 text-secondary ps-1 border-secondary" name="status"
                            id="status" style="cursor: pointer;">
                            <option value="">Todos</option>
                            <option value="scheduled" @selected(request('status') === 'scheduled')>Programada</option>
                            <option value="completed" @selected(request('status') === 'completed')>Completada</option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelada</option>
                            <option value="absent" @selected(request('status') === 'absent')>Inasistencia</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <button type="button" class="btn btn-custom-red w-100 shadow-sm fw-bold"
                        onclick="document.getElementById('page').value = 1; document.getElementById('filterForm').requestSubmit();">Buscar</button>
                </div>
            </div>
        </div>
    </form>

    @if (session('message'))
        <div class="alert alert-success mt-3" role="alert">
            {{ session('message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mt-3" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @empty($appointments->items())
        <div class="alert alert-info" role="alert">
            No se encontraron usuarios que coincidan con los criterios de búsqueda.
        </div>
    @else
        <div class="table-card mb-5">
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0" data-bs-theme="light" id="usersTable">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 70px;">Avatar</th>
                            <th scope="col">Paciente</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Hora</th>
                            <th scope="col" class="text-center">Modalidad</th>
                            <th scope="col" class="text-center">Estado</th>
                            <th scope="col" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointments as $appointment)
                            <tr>
                                <td>
                                    <img class="bg-secondary rounded-circle image-responsive"
                                        src="{{ asset('storage/' . $appointment->avatar_url) }}"
                                        alt="{{ $appointment->full_name }}" style="width: 36px; height: 36px;" />
                                </td>
                                <td class="fw-bold">{{ $appointment->full_name }}</td>
                                <td class="text-secondary">
                                    {{ $appointment->scheduled_at->locale('es')->isoFormat('D/MM/YYYY') }}</td>
                                <td class="text-secondary">{{ $appointment->scheduled_at->locale('es')->isoFormat('HH:mm') }}
                                </td>
                                <td class="text-secondary text-center">
                                    <span class="status-badge {{ $modalityColors[$appointment->modality] }}">
                                        {{ $modality[$appointment->modality] }}
                                    </span>
                                </td>
                                <td class="text-center"><span class="status-badge {{ $statusColors[$appointment->status] }}">
                                        {{ $status[$appointment->status] }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-center row row-cols-1 row-cols-md-2 justify-content-center g-1">
                                        <a class="btn btn-sm btn-light text-secondary" title="Ver detalle"
                                            href="{{ route('query_appointment', $appointment->id) }}" target="_self"><i
                                                class="bi bi-eye-fill"></i></a>
                                        <form id="destroy_{{ $appointment->id }}" method="POST"
                                            action="{{ route('delete_appointment', $appointment->id) }}"
                                            enctype="application/x-www-form-urlencoded" class="needs-validation" novalidate
                                            autocomplete="off">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-light text-danger w-100" title="Eliminar"
                                                type="button"
                                                onclick="askBeforeDelete('destroy_{{ $appointment->id }}', '¿Seguro que desea eliminar esta cita? Esta acción no se puede deshacer.')"><i
                                                    class="bi bi-trash-fill"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-between align-items-center p-3 border-top flex-wrap gap-3">
                <span class="text-secondary small">Mostrando {{ ($appointments->currentPage() - 1) * 6 + 1 }} a
                    {{ $appointments->currentPage() * 6 > $appointments->total() ? $appointments->total() : $appointments->currentPage() * 6 }}
                    de
                    {{ $appointments->total() }}
                    usuarios resultantes</span>
                <div class="btn-group">
                    <button onclick="changePage(-1, {{ $appointments->lastPage() }})" type="button"
                        class="btn btn-sm btn-outline-secondary px-3 bg-white" @disabled($appointments->onFirstPage())>Anterior</button>
                    <button onclick="changePage(1, {{ $appointments->lastPage() }})" type="button"
                        class="btn btn-sm btn-outline-secondary px-3 bg-white" @disabled(!$appointments->hasMorePages())>Siguiente</button>
                </div>
            </div>
        </div>
    @endempty

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const tabla = document.getElementById('usersTable');

            if (tabla) {
                tabla.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        })
    </script>
@endsection
