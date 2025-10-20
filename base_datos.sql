-- Crear base de datos
CREATE DATABASE IF NOT EXISTS inventario_centro_computo;
USE inventario_centro_computo;

-- Tabla de usuarios
CREATE TABLE Usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    departamento VARCHAR(50),
    rol ENUM('Admin', 'Técnico', 'Usuario', 'Auditor') NOT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso DATETIME,
    password_hash VARCHAR(255) NOT NULL
);

-- Tabla de proveedores
CREATE TABLE Proveedores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    tipo_servicio ENUM('Hardware', 'Software', 'Mantenimiento') NOT NULL,
    certificaciones TEXT,
    contrato_vigente BOOLEAN DEFAULT TRUE
);

-- Tabla principal de activos
CREATE TABLE Activos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo_activo VARCHAR(20) UNIQUE NOT NULL,
    tipo_activo ENUM('Servidor', 'Router', 'Switch', 'Estación de Trabajo', 'Almacenamiento', 'Dispositivo de Red', 'Software') NOT NULL,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    numero_serie VARCHAR(50) UNIQUE,
    ubicacion_fisica VARCHAR(100),
    estado ENUM('Operativo', 'Mantenimiento', 'Dado de Baja', 'Reserva') NOT NULL,
    fecha_adquisicion DATE NOT NULL,
    fecha_fin_garantia DATE,
    responsable_id INT,
    clasificacion_info ENUM('Pública', 'Interna', 'Confidencial', 'Restringida') NOT NULL,
    criticidad ENUM('Baja', 'Media', 'Alta') NOT NULL,
    proveedor_id INT,
    costo DECIMAL(10,2),
    propietario VARCHAR(50),
    descripcion TEXT,
    fecha_ultima_revision DATE,
    proxima_revision DATE,
    FOREIGN KEY (responsable_id) REFERENCES Usuarios(id),
    FOREIGN KEY (proveedor_id) REFERENCES Proveedores(id)
);

-- Tabla de mantenimientos
CREATE TABLE Mantenimientos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    activo_id INT NOT NULL,
    tipo_mantenimiento ENUM('Preventivo', 'Correctivo') NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_mantenimiento DATE NOT NULL,
    tecnico_id INT NOT NULL,
    resultados TEXT,
    proximo_mantenimiento DATE,
    FOREIGN KEY (activo_id) REFERENCES Activos(id),
    FOREIGN KEY (tecnico_id) REFERENCES Usuarios(id)
);

-- Tabla de incidentes
CREATE TABLE Incidentes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    activo_id INT,
    tipo_incidente ENUM('Acceso no autorizado', 'Malware', 'Fallo hardware', 'Pérdida datos', 'Otro') NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_incidente DATETIME NOT NULL,
    fecha_deteccion DATETIME,
    estado ENUM('Abierto', 'En Proceso', 'Resuelto', 'Cerrado') NOT NULL,
    impacto ENUM('Bajo', 'Medio', 'Alto') NOT NULL,
    acciones_tomadas TEXT,
    responsable_id INT,
    fecha_resolucion DATETIME,
    FOREIGN KEY (activo_id) REFERENCES Activos(id),
    FOREIGN KEY (responsable_id) REFERENCES Usuarios(id)
);

-- Tabla de cambios
CREATE TABLE Cambios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    activo_id INT NOT NULL,
    tipo_cambio ENUM('Actualización', 'Reconfiguración', 'Reemplazo', 'Instalación') NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_solicitud DATE NOT NULL,
    fecha_aprobacion DATE,
    fecha_implementacion DATE,
    solicitante_id INT NOT NULL,
    aprobador_id INT,
    implementador_id INT,
    resultado TEXT,
    estado ENUM('Solicitado', 'Aprobado', 'Implementado', 'Rechazado') NOT NULL,
    FOREIGN KEY (activo_id) REFERENCES Activos(id),
    FOREIGN KEY (solicitante_id) REFERENCES Usuarios(id),
    FOREIGN KEY (aprobador_id) REFERENCES Usuarios(id),
    FOREIGN KEY (implementador_id) REFERENCES Usuarios(id)
);

-- Tabla de documentos
CREATE TABLE Documentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    activo_id INT,
    tipo_documento ENUM('Factura', 'Manual', 'Certificado', 'Contrato', 'Política') NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_emision DATE NOT NULL,
    fecha_vencimiento DATE,
    archivo VARCHAR(255) NOT NULL,
    version VARCHAR(10),
    FOREIGN KEY (activo_id) REFERENCES Activos(id)
);

-- Insertar usuarios de ejemplo
INSERT INTO Usuarios (nombre, apellido, email, departamento, rol, password_hash) 
VALUES 
('Admin', 'Sistema', 'admin@inventario.com', 'TI', 'Admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Juan', 'Pérez', 'juan.perez@inventario.com', 'Soporte', 'Técnico', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('María', 'García', 'maria.garcia@inventario.com', 'Operaciones', 'Usuario', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Carlos', 'López', 'carlos.lopez@inventario.com', 'Auditoría', 'Auditor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insertar proveedores de ejemplo
INSERT INTO Proveedores (nombre, contacto, telefono, email, tipo_servicio) VALUES
('Tech Solutions', 'Juan Pérez', '123456789', 'contacto@techsolutions.com', 'Hardware'),
('Global IT', 'María García', '987654321', 'info@globalit.com', 'Software'),
('Data Systems', 'Carlos López', '456789123', 'ventas@datasystems.com', 'Mantenimiento');