<?php
require_once 'php/check_auth.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="mostrarSeccion('proveedores')">
                                <i class="bi bi-building me-2"></i> Proveedores
                            </a>
                        </li>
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
                            <button class="btn btn-primary" onclick="mostrarFormularioActivo()">
                                <i class="bi bi-plus-circle me-1"></i> Nuevo Activo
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
                                <!-- Campos del formulario (igual que antes) -->
                                <div class="col-md-6">
                                    <label class="form-label">Código Activo</label>
                                    <input type="text" class="form-control" id="codigo_activo" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo Activo</label>
                                    <select class="form-select" id="tipo_activo" required>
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
                                <!-- ... (resto de campos del formulario) ... -->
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

                <!-- Otras secciones (Mantenimientos, Incidentes, etc.) -->
                <div id="mantenimientos" class="content-section" style="display: none;">
                    <h2>Gestión de Mantenimientos</h2>
                    <p>Contenido de la sección de mantenimientos...</p>
                </div>

                <div id="incidentes" class="content-section" style="display: none;">
                    <h2>Gestión de Incidentes</h2>
                    <p>Contenido de la sección de incidentes...</p>
                </div>

                <div id="cambios" class="content-section" style="display: none;">
                    <h2>Control de Cambios</h2>
                    <p>Contenido de la sección de cambios...</p>
                </div>

                <div id="documentos" class="content-section" style="display: none;">
                    <h2>Gestión Documental</h2>
                    <p>Contenido de la sección de documentos...</p>
                </div>

                <div id="proveedores" class="content-section" style="display: none;">
                    <h2>Gestión de Proveedores</h2>
                    <p>Contenido de la sección de proveedores...</p>
                </div>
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
    </script>
    <script src="js/script.js"></script>
</body>
</html>