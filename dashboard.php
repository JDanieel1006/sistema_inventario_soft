<?php
// Incluir verificación de autenticación
require_once 'php/check_auth.php';

// Evitar caché para que no se pueda acceder con el botón atrás del navegador
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Fecha en el pasado

// Verificación adicional de seguridad
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // Si no hay ID de usuario, redirigir al login
    header('Location: login.html');
    exit;
}

// Verificar IP y User Agent para prevenir secuestro de sesión
if (isset($_SESSION['ip_address']) && $_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
    // IP diferente, posible secuestro de sesión
    session_unset();
    session_destroy();
    header('Location: login.html');
    exit;
}

if (isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
    // User Agent diferente, posible secuestro de sesión
    session_unset();
    session_destroy();
    header('Location: login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Navbar con información de usuario -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="bi bi-pc-display-horizontal me-2"></i>
                Sistema de Inventario
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            <span class="badge bg-info"><?php echo htmlspecialchars($_SESSION['user_role']); ?></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-1"></i> Configuración</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="php/logout.php"><i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" onclick="mostrarSeccion('activos')">
                                <i class="bi bi-cpu me-2"></i> Activos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="mostrarSeccion('proveedores')">
                                <i class="bi bi-building me-2"></i> Proveedores
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="mostrarSeccion('mantenimientos')">
                                <i class="bi bi-tools me-2"></i> Mantenimientos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="mostrarSeccion('incidentes')">
                                <i class="bi bi-shield-exclamation me-2"></i> Incidentes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="mostrarSeccion('cambios')">
                                <i class="bi bi-arrow-repeat me-2"></i> Cambios
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="mostrarSeccion('documentos')">
                                <i class="bi bi-file-earmark me-2"></i> Documentos
                            </a>
                        </li>
                        <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="mostrarSeccion('configuracion')">
                                <i class="bi bi-gear me-2"></i> Configuración
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

                <!-- Sección: Activos -->
                <div id="activos" class="content-section">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Gestión de Activos</h1>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            <?php if (isAdmin()): ?>
                            <button class="btn btn-primary me-2" onclick="mostrarFormularioActivo()">
                                <i class="bi bi-plus-circle me-1"></i> Nuevo Activo
                            </button>
                            <button class="btn btn-danger" onclick="exportarPDF()">
                                <i class="bi bi-filetype-pdf me-1"></i> Exportar PDF
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Formulario de Registro (solo visible para Admin) -->
                    <?php if (isAdmin()): ?>
                    <div id="formularioActivo" class="card mb-4" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Registro de Nuevo Activo</h5>
                        </div>
                        <div class="card-body">
                            <form id="formActivo" class="row g-3">
                                <input type="hidden" id="activo_id" name="activo_id">
                                <div class="col-md-6">
                                    <label class="form-label">Código Activo</label>
                                    <input type="text" class="form-control" id="codigo_activo" name="codigo_activo" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo Activo</label>
                                    <select class="form-select" id="tipo_activo" name="tipo_activo" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Servidor">Servidor</option>
                                        <option value="Router">Router</option>
                                        <option value="Switch">Switch</option>
                                        <option value="Estación de Trabajo">Estación de Trabajo</option>
                                        <option value="Almacenamiento">Almacenamiento</option>
                                        <option value="Dispositivo de Red">Dispositivo de Red</option>
                                        <option value="Software">Software</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Marca</label>
                                    <input type="text" class="form-control" id="marca" name="marca" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Modelo</label>
                                    <input type="text" class="form-control" id="modelo" name="modelo" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Número de Serie</label>
                                    <input type="text" class="form-control" id="numero_serie" name="numero_serie">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Ubicación Física</label>
                                    <input type="text" class="form-control" id="ubicacion_fisica" name="ubicacion_fisica">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select" id="estado" name="estado" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Operativo">Operativo</option>
                                        <option value="Mantenimiento">Mantenimiento</option>
                                        <option value="Dado de Baja">Dado de Baja</option>
                                        <option value="Reserva">Reserva</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha Adquisición</label>
                                    <input type="date" class="form-control" id="fecha_adquisicion" name="fecha_adquisicion" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha Fin Garantía</label>
                                    <input type="date" class="form-control" id="fecha_fin_garantia" name="fecha_fin_garantia">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Responsable</label>
                                    <select class="form-select" id="responsable_id" name="responsable_id" required>
                                        <option value="">Cargando...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Clasificación Info (ISO 27001)</label>
                                    <select class="form-select" id="clasificacion_info" name="clasificacion_info" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Pública">Pública</option>
                                        <option value="Interna">Interna</option>
                                        <option value="Confidencial">Confidencial</option>
                                        <option value="Restringida">Restringida</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Criticidad</label>
                                    <select class="form-select" id="criticidad" name="criticidad" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Baja">Baja</option>
                                        <option value="Media">Media</option>
                                        <option value="Alta">Alta</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Proveedor</label>
                                    <select class="form-select form-activo-proveedor" id="proveedor_id" name="proveedor_id">
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Costo</label>
                                    <input type="number" step="0.01" class="form-control" id="costo" name="costo">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Propietario</label>
                                    <input type="text" class="form-control" id="propietario" name="propietario">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha Última Revisión</label>
                                    <input type="date" class="form-control" id="fecha_ultima_revision" name="fecha_ultima_revision">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Próxima Revisión</label>
                                    <input type="date" class="form-control" id="proxima_revision" name="proxima_revision">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Guardar Activo
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="ocultarFormularioActivo()">
                                        <i class="bi bi-x-circle me-1"></i> Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Tabla de Activos -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Lista de Activos Registrados</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Código</th>
                                            <th>Tipo</th>
                                            <th>Marca</th>
                                            <th>Modelo</th>
                                            <th>Estado</th>
                                            <th>Clasificación</th>
                                            <th>Criticidad</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaActivos">
                                        <!-- Los datos se cargarán dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección: Proveedores -->
                <div id="proveedores" class="content-section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Gestión de Proveedores</h1>

                    <div class="btn-toolbar mb-2 mb-md-0">
                        <?php if (isAdmin()): ?>
                        <button class="btn btn-primary me-2" onclick="mostrarFormularioProveedor()">
                            <i class="bi bi-plus-circle me-1"></i> Nuevo Proveedor
                        </button>
                        <button class="btn btn-danger" onclick="exportarPDFProveedores()">
                            <i class="bi bi-filetype-pdf me-1"></i> Exportar PDF
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Formulario de Proveedor (solo visible para Admin) -->
                    <?php if (isAdmin()): ?>
                    <div id="formularioProveedor" class="card mb-4" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Registro de Proveedor</h5>
                        </div>
                        <div class="card-body">
                            <form id="formProveedor" class="row g-3">
                                <input type="hidden" class="form-control" id="id" name="id" value="">
                                <div class="col-md-6">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Contacto</label>
                                    <input type="text" class="form-control" id="contacto" name="contacto">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" class="form-control" id="telefono" name="telefono">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Dirección</label>
                                    <textarea class="form-control" id="direccion" name="direccion" rows="2"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo de Servicio</label>
                                    <select class="form-select" id="tipo_servicio" name="tipo_servicio" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Hardware">Hardware</option>
                                        <option value="Software">Software</option>
                                        <option value="Mantenimiento">Mantenimiento</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Certificaciones</label>
                                    <input type="text" class="form-control" id="certificaciones" name="certificaciones">
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="contrato_vigente" name="contrato_vigente">
                                        <label class="form-check-label" for="contrato_vigente">
                                            Contrato Vigente
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Guardar Proveedor
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="ocultarFormularioProveedor()">
                                        <i class="bi bi-x-circle me-1"></i> Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Tabla de Proveedores -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Lista de Proveedores</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Contacto</th>
                                            <th>Teléfono</th>
                                            <th>Email</th>
                                            <th>Tipo Servicio</th>
                                            <th>Contrato</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaProveedores">
                                        <!-- Los datos se cargarán dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección: Mantenimientos -->
                <div id="mantenimientos" class="content-section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Gestión de Mantenimientos</h1>

                        <div class="btn-toolbar mb-2 mb-md-0">
                            <?php if (isAdmin()): ?>
                            <button class="btn btn-primary me-2" onclick="mostrarFormularioMantenimiento()">
                                <i class="bi bi-plus-circle me-1"></i> Nuevo Mantenimiento
                            </button>
                            <button class="btn btn-danger" onclick="exportarPDFMantenimientos()">
                                <i class="bi bi-filetype-pdf me-1"></i> Exportar PDF
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Formulario de Mantenimiento (solo visible para Admin/Técnico) -->
                    <?php if (isTecnicoOrAdmin()): ?>
                    <div id="formularioMantenimiento" class="card mb-4" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Registro de Mantenimiento</h5>
                        </div>
                        <div class="card-body">
                            <form id="formMantenimiento" class="row g-3">
                                <input type="hidden" id="mantenimiento_id" name="mantenimiento_id">
                                <div class="col-md-6">
                                    <label class="form-label">Activo</label>
                                    <select class="form-select select__mantenimiento-activo-id" id="activo_id" name="activo_id" required>
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo de Mantenimiento</label>
                                    <select class="form-select" id="tipo_mantenimiento" name="tipo_mantenimiento" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Preventivo">Preventivo</option>
                                        <option value="Correctivo">Correctivo</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control text_area_mantenimientos_desipcion" id="descripcion" name="descripcion" rows="3" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Mantenimiento</label>
                                    <input type="date" class="form-control" id="fecha_mantenimiento" name="fecha_mantenimiento" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Técnico Responsable</label>
                                    <select class="form-select" id="tecnico_id" name="tecnico_id" required>
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Resultados</label>
                                    <textarea class="form-control" id="resultados" name="resultados" rows="2"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Próximo Mantenimiento</label>
                                    <input type="date" class="form-control" id="proximo_mantenimiento" name="proximo_mantenimiento">
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Guardar Mantenimiento
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="ocultarFormularioMantenimiento()">
                                        <i class="bi bi-x-circle me-1"></i> Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Tabla de Mantenimientos -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Lista de Mantenimientos</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Activo</th>
                                            <th>Equipo</th>
                                            <th>Tipo</th>
                                            <th>Descripción</th>
                                            <th>Fecha</th>
                                            <th>Técnico</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaMantenimientos">
                                        <!-- Los datos se cargarán dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección: Incidentes -->
                <div id="incidentes" class="content-section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Gestión de Incidentes</h1>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            <?php if (isAdmin()): ?>
                            <button class="btn btn-primary me-2" onclick="mostrarFormularioIncidente()">
                                <i class="bi bi-plus-circle me-1"></i> Nuevo Incidente
                            </button>
                            <button class="btn btn-danger" onclick="exportarPDFIncidentes()">
                                <i class="bi bi-filetype-pdf me-1"></i> Exportar PDF
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Formulario de Incidente (solo visible para Admin/Técnico) -->
                    <?php if (isTecnicoOrAdmin()): ?>
                    <div id="formularioIncidente" class="card mb-4" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Registro de Incidente</h5>
                        </div>
                        <div class="card-body">
                            <form id="formIncidente" class="row g-3">
                                <input type="hidden" id="incidente_id" name="incidente_id">
                                <div class="col-md-6">
                                    <label class="form-label">Activo Afectado</label>
                                    <select class="form-select select__incidentes-activo-id" id="activo_id" name="activo_id">
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo de Incidente</label>
                                    <select class="form-select" id="tipo_incidente" name="tipo_incidente" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Acceso no autorizado">Acceso no autorizado</option>
                                        <option value="Malware">Malware</option>
                                        <option value="Fallo hardware">Fallo hardware</option>
                                        <option value="Pérdida datos">Pérdida datos</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control textarea__incidentes-descripcion" id="descripcion" name="descripcion" rows="3" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha del Incidente</label>
                                    <input type="datetime-local" class="form-control" id="fecha_incidente" name="fecha_incidente" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Detección</label>
                                    <input type="datetime-local" class="form-control" id="fecha_deteccion" name="fecha_deteccion">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select select__incidente-estado" id="estado" name="estado" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Abierto">Abierto</option>
                                        <option value="En Proceso">En Proceso</option>
                                        <option value="Resuelto">Resuelto</option>
                                        <option value="Cerrado">Cerrado</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Impacto</label>
                                    <select class="form-select select__incidente-impacto" id="impacto" name="impacto" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Bajo">Bajo</option>
                                        <option value="Medio">Medio</option>
                                        <option value="Alto">Alto</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Responsable</label>
                                    <select class="form-select select__incidente-impacto-responsable" id="responsable_id" name="responsable_id">
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Resolución</label>
                                    <input type="datetime-local" class="form-control" id="fecha_resolucion" name="fecha_resolucion">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Acciones Tomadas</label>
                                    <textarea class="form-control" id="acciones_tomadas" name="acciones_tomadas" rows="3"></textarea>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Guardar Incidente
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="ocultarFormularioIncidente()">
                                        <i class="bi bi-x-circle me-1"></i> Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Tabla de Incidentes -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Lista de Incidentes</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Activo</th>
                                            <th>Tipo</th>
                                            <th>Descripción</th>
                                            <th>Fecha</th>
                                            <th>Estado</th>
                                            <th>Impacto</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaIncidentes">
                                        <!-- Los datos se cargarán dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección: Cambios -->
                <div id="cambios" class="content-section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Control de Cambios</h1>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            <?php if (isAdmin()): ?>
                            <button class="btn btn-primary me-2" onclick="mostrarFormularioCambio()">
                                <i class="bi bi-plus-circle me-1"></i> Nuevo Mantenimiento
                            </button>
                            <button class="btn btn-danger" onclick="exportarPDFCambios()">
                                <i class="bi bi-filetype-pdf me-1"></i> Exportar PDF
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Formulario de Cambio (solo visible para Admin/Técnico) -->
                    <?php if (isTecnicoOrAdmin()): ?>
                    <div id="formularioCambio" class="card mb-4" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Solicitud de Cambio</h5>
                        </div>
                        <div class="card-body">
                            <form id="formCambio" class="row g-3">
                                <input type="hidden" id="cambio_id" name="cambio_id">
                                <div class="col-md-6">
                                    <label class="form-label">Activo</label>
                                    <select class="form-select select__cambios-cambio" id="activo_id" name="activo_id" required>
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo de Cambio</label>
                                    <select class="form-select" id="tipo_cambio" name="tipo_cambio" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Actualización">Actualización</option>
                                        <option value="Reconfiguración">Reconfiguración</option>
                                        <option value="Reemplazo">Reemplazo</option>
                                        <option value="Instalación">Instalación</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control textarea__cambios-descripcion" id="descripcion" name="descripcion" rows="3" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Solicitud</label>
                                    <input type="date" class="form-control" id="fecha_solicitud" name="fecha_solicitud" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Solicitante</label>
                                    <select class="form-select" id="solicitante_id" name="solicitante_id" required>
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Aprobación</label>
                                    <input type="date" class="form-control" id="fecha_aprobacion" name="fecha_aprobacion">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Aprobador</label>
                                    <select class="form-select" id="aprobador_id" name="aprobador_id">
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Implementación</label>
                                    <input type="date" class="form-control" id="fecha_implementacion" name="fecha_implementacion">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Implementador</label>
                                    <select class="form-select select__cambios-implementador" id="implementador_id" name="implementador_id">
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select select__cambios-estado" id="estado" name="estado" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Solicitado">Solicitado</option>
                                        <option value="Aprobado">Aprobado</option>
                                        <option value="Implementado">Implementado</option>
                                        <option value="Rechazado">Rechazado</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Resultado</label>
                                    <textarea class="form-control" id="resultado" name="resultado" rows="3"></textarea>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Guardar Cambio
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="ocultarFormularioCambio()">
                                        <i class="bi bi-x-circle me-1"></i> Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Tabla de Cambios -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Lista de Cambios</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Activo</th>
                                            <th>Tipo</th>
                                            <th>Descripción</th>
                                            <th>Fecha Solicitud</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaCambios">
                                        <!-- Los datos se cargarán dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección: Documentos -->
                <div id="documentos" class="content-section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Gestión Documental</h1>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            <?php if (isAdmin()): ?>
                            <button class="btn btn-primary me-2" onclick="mostrarFormularioDocumento()">
                                <i class="bi bi-plus-circle me-1"></i> Nuevo Documento
                            </button>
                            <button class="btn btn-danger" onclick="expotarPDFDocumentos()">
                                <i class="bi bi-filetype-pdf me-1"></i> Exportar PDF
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Formulario de Documento (solo visible para Admin/Técnico) -->
                    <?php if (isTecnicoOrAdmin()): ?>
                    <div id="formularioDocumento" class="card mb-4" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Registro de Documento</h5>
                        </div>
                        <div class="card-body">
                            <form id="formDocumento" class="row g-3" enctype="multipart/form-data">
                                <input type="hidden" id="documento_id" name="documento_id">
                                <div class="col-md-6">
                                    <label class="form-label">Activo Asociado</label>
                                    <select class="form-select select__documentos-activo" id="activo_id" name="activo_id">
                                        <option value="">Seleccionar...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo de Documento</label>
                                    <select class="form-select" id="tipo_documento" name="tipo_documento" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Factura">Factura</option>
                                        <option value="Manual">Manual</option>
                                        <option value="Certificado">Certificado</option>
                                        <option value="Contrato">Contrato</option>
                                        <option value="Política">Política</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Título</label>
                                    <input type="text" class="form-control" id="titulo" name="titulo" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Versión</label>
                                    <input type="text" class="form-control" id="version" name="version">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control textarea__cambios-descripcion" id="descripcion" name="descripcion" rows="2"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Emisión</label>
                                    <input type="date" class="form-control" id="fecha_emision" name="fecha_emision" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Vencimiento</label>
                                    <input type="date" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Archivo</label>
                                    <input type="file" class="form-control" id="archivo" name="archivo">
                                    <div id="archivo_preview" class="mt-2"></div>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Guardar Documento
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="ocultarFormularioDocumento()">
                                        <i class="bi bi-x-circle me-1"></i> Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Tabla de Documentos -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Lista de Documentos</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Activo</th>
                                            <th>Tipo</th>
                                            <th>Título</th>
                                            <th>Fecha Emisión</th>
                                            <th>Fecha Vencimiento</th>
                                            <th>Versión</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaDocumentos">
                                        <!-- Los datos se cargarán dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección: Configuración (solo visible para Admin) -->
                <?php if (isAdmin()): ?>
                <div id="configuracion" class="content-section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Configuración del Sistema</h1>
                        <div class="btn-toolbar mb-2 mb-md-0">
                            <button class="btn btn-primary" onclick="mostrarFormularioUsuario()">
                                <i class="bi bi-person-plus me-1"></i> Nuevo Usuario
                            </button>
                        </div>
                    </div>

                    <!-- Formulario de Usuario -->
                    <div id="formularioUsuario" class="card mb-4" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0" id="tituloFormularioUsuario">Nuevo Usuario</h5>
                        </div>
                        <div class="card-body">
                            <form id="formUsuario" class="row g-3">
                                <input type="hidden" id="usuario_id" name="usuario_id">
                                <div class="col-md-6">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" class="form-control input__usuarios-nombre" id="nombre" name="nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Apellido</label>
                                    <input type="text" class="form-control input__usuarios-apellido" id="apellido" name="apellido" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control input__usuarios-email" id="email" name="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Departamento</label>
                                    <input type="text" class="form-control input__usuarios-departamento" id="departamento" name="departamento">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Rol</label>
                                    <select class="form-select" id="rol" name="rol" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Admin">Admin</option>
                                        <option value="Técnico">Técnico</option>
                                        <option value="Usuario">Usuario</option>
                                        <option value="Auditor">Auditor</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Dejar en blanco para mantener actual">
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Guardar Usuario
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="ocultarFormularioUsuario()">
                                        <i class="bi bi-x-circle me-1"></i> Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tabla de Usuarios -->
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Usuarios del Sistema</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Email</th>
                                            <th>Departamento</th>
                                            <th>Rol</th>
                                            <th>Último Acceso</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaUsuarios">
                                        <!-- Los datos se cargarán dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario para cambiar contraseña -->
                    <div class="card mt-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Cambiar Contraseña</h5>
                        </div>
                        <div class="card-body">
                            <form id="formPassword" class="row g-3">
                                <input type="hidden" id="password_usuario_id" value="<?php echo $_SESSION['user_id']; ?>">
                                <div class="col-md-6">
                                    <label class="form-label">Nueva Contraseña</label>
                                    <input type="password" class="form-control" id="nueva_password" required minlength="6">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirmar Contraseña</label>
                                    <input type="password" class="form-control" id="confirmar_password" required minlength="6">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-info">
                                        <i class="bi bi-key me-1"></i> Cambiar Contraseña
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">Sistema de Inventario - Centro de Cómputo &copy; 2023 | Cumple con ISO 27001 e ISO 9000</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Pasar el rol del usuario a JavaScript
        const userRole = '<?php echo $_SESSION['user_role']; ?>';
        
        // Datos del usuario actual
        const currentUser = {
            id: <?php echo $_SESSION['user_id']; ?>,
            name: '<?php echo $_SESSION['user_name']; ?>',
            email: '<?php echo $_SESSION['user_email']; ?>',
            role: '<?php echo $_SESSION['user_role']; ?>'
        };
    </script>
    <script src="js/script.js"></script>
</body>
</html>