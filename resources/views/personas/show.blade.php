@extends('layouts.app')

@section('content')
<div class="container-fluid d-flex align-items-center justify-content-center min-vh-100">
    <div class="row justify-content-center w-100">
        <div class="col-xl-4 col-lg-5 col-md-6">
            <!-- Card Principal Centrada -->
            <div class="card shadow-lg border-0 rounded-3">
                <!-- Header con degradado -->
                <div class="card-header bg-gradient-primary text-white py-4 rounded-top-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-2 me-3">
                                <i class="fas fa-user-circle fs-4"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold">Detalles de Persona</h4>
                                <small class="opacity-75">Información completa del registro</small>
                            </div>
                        </div>
                        <span class="badge bg-white text-primary fs-6 px-3 py-2">ID #{{ $persona->id }}</span>
                    </div>
                </div>

                <!-- Body de la Card -->
                <div class="card-body p-4">
                    <!-- Avatar y Nombre Principal -->
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 100px; height: 100px;">
                            <i class="fas fa-user text-primary fs-1"></i>
                        </div>
                        <h3 class="h4 fw-bold text-dark mb-1">{{ $persona->nombre }} {{ $persona->apellido }}</h3>
                        <p class="text-muted">Registro en el sistema</p>
                    </div>

                    <!-- Información en cuadros -->
                    <div class="row g-3">
                        <!-- Nombre -->
                        <div class="col-12">
                            <div class="info-box p-3 rounded-2">
                                <div class="d-flex align-items-center">
                                    <div class="icon-container bg-primary bg-opacity-10 rounded-circle me-3">
                                        <i class="fas fa-signature text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Nombre</small>
                                        <strong class="fs-6">{{ $persona->nombre }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Apellido -->
                        <div class="col-12">
                            <div class="info-box p-3 rounded-2">
                                <div class="d-flex align-items-center">
                                    <div class="icon-container bg-success bg-opacity-10 rounded-circle me-3">
                                        <i class="fas fa-text-height text-success"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Apellido</small>
                                        <strong class="fs-6">{{ $persona->apellido }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fecha de Creación -->
                        <div class="col-12">
                            <div class="info-box p-3 rounded-2">
                                <div class="d-flex align-items-center">
                                    <div class="icon-container bg-info bg-opacity-10 rounded-circle me-3">
                                        <i class="fas fa-calendar-plus text-info"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Fecha de Creación</small>
                                        <strong class="fs-6">{{ $persona->created_at->format('d/m/Y H:i') }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Última Actualización -->
                        <div class="col-12">
                            <div class="info-box p-3 rounded-2">
                                <div class="d-flex align-items-center">
                                    <div class="icon-container bg-warning bg-opacity-10 rounded-circle me-3">
                                        <i class="fas fa-edit text-warning"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Última Actualización</small>
                                        <strong class="fs-6">{{ $persona->updated_at->format('d/m/Y H:i') }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="d-grid gap-2 d-md-flex justify-content-center mt-4 pt-3">
                        <a href="{{ route('personas.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="fas fa-arrow-left me-2"></i>Volver al Listado
                        </a>
                        <a href="{{ route('personas.edit', $persona) }}" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-edit me-2"></i>Editar Persona
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.min-vh-100 {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.info-box {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.info-box:hover {
    background: #ffffff;
    border-color: #007bff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.icon-container {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.card {
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95);
}

.rounded-top-3 {
    border-top-left-radius: 1rem !important;
    border-top-right-radius: 1rem !important;
}

.btn-lg {
    border-radius: 0.75rem;
    font-weight: 500;
}
</style>
@endsection