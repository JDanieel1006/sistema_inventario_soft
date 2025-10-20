// Mostrar/ocultar secciones
function mostrarSeccion(seccion) {
    // Ocultar todas las secciones
    document.querySelectorAll('.content-section').forEach(section => {
        section.style.display = 'none';
    });
    
    // Mostrar la sección seleccionada
    document.getElementById(seccion).style.display = 'block';
    
    // Actualizar navegación
    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
        link.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Cargar datos específicos de la sección
    if (seccion === 'configuracion') {
        cargarUsuariosConfig();
    } else if (seccion === 'activos') {
        cargarActivos();
    } else if (seccion === 'proveedores') {
        cargarProveedores();
    } else if (seccion === 'mantenimientos') {
        cargarMantenimientos();
    } else if (seccion === 'incidentes') {
        cargarIncidentes();
    } else if (seccion === 'cambios') {
        cargarCambios();
    } else if (seccion === 'documentos') {
        cargarDocumentos();
    }
}

// Funciones para gestión de activos
function mostrarFormularioActivo(activo_id = null) {
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formulario = document.getElementById('formularioActivo');
    const titulo = formulario.querySelector('.card-header h5');
    
    // Limpiar formulario
    document.getElementById('formActivo').reset();
    
    if (activo_id) {
        // Modo edición
        titulo.textContent = 'Editar Activo';
        
        // Cargar datos del activo
        fetch(`php/gestion_activos.php?action=obtener&id=${activo_id}`)
            .then(response => response.json())
            .then(data => {
                if (data) {
                    document.getElementById('activo_id').value = data.id;
                    document.getElementById('codigo_activo').value = data.codigo_activo;
                    document.getElementById('tipo_activo').value = data.tipo_activo;
                    document.getElementById('marca').value = data.marca;
                    document.getElementById('modelo').value = data.modelo;
                    document.getElementById('numero_serie').value = data.numero_serie || '';
                    document.getElementById('ubicacion_fisica').value = data.ubicacion_fisica || '';
                    document.getElementById('estado').value = data.estado;
                    document.getElementById('fecha_adquisicion').value = data.fecha_adquisicion;
                    document.getElementById('fecha_fin_garantia').value = data.fecha_fin_garantia || '';
                    document.getElementById('responsable_id').value = data.responsable_id || '';
                    document.getElementById('clasificacion_info').value = data.clasificacion_info;
                    document.getElementById('criticidad').value = data.criticidad;
                    document.getElementById('proveedor_id').value = data.proveedor_id || '';
                    document.getElementById('costo').value = data.costo || '';
                    document.getElementById('propietario').value = data.propietario || '';
                    document.getElementById('descripcion').value = data.descripcion || '';
                    document.getElementById('fecha_ultima_revision').value = data.fecha_ultima_revision || '';
                    document.getElementById('proxima_revision').value = data.proxima_revision || '';
                }
            })
            .catch(error => console.error('Error al cargar activo:', error));
    } else {
        // Modo creación
        titulo.textContent = 'Nuevo Activo';
        document.getElementById('activo_id').value = '';
    }
    
    formulario.style.display = 'block';
    cargarUsuarios();
    cargarActivosProveedores();
}

function ocultarFormularioActivo() {
    document.getElementById('formularioActivo').style.display = 'none';
    document.getElementById('formActivo').reset();
}

function cargarUsuarios() {
    fetch('php/get_usuarios.php')
        .then(response => response.json())
        .then(data => {
            const selects = document.querySelectorAll('select[id="responsable_id"], select[id="tecnico_id"], select[id="solicitante_id"], select[id="aprobador_id"], select[id="implementador_id"], select[id="responsable_id"]');
            
            selects.forEach(select => {
                if (select) {
                    const currentValue = select.value;
                    select.innerHTML = '<option value="">Seleccionar...</option>';
                    
                    data.forEach(usuario => {
                        const option = document.createElement('option');
                        option.value = usuario.id;
                        option.textContent = `${usuario.nombre} ${usuario.apellido}`;
                        select.appendChild(option);
                    });
                    
                    // Restaurar el valor seleccionado
                    if (currentValue) {
                        select.value = currentValue;
                    }
                }
            });
        })
        .catch(error => console.error('Error al cargar usuarios:', error));
}

function cargarActivosProveedores() {
    fetch('php/listar_proveedor.php')
        .then(response => response.json())
        .then(data => {
            if (!Array.isArray(data)) {
                console.error("Respuesta inválida:", data);
                return;
            }

            const selects = document.querySelectorAll('.form-activo-proveedor'); 

            selects.forEach(select => {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Seleccionar...</option>';
                
                data.forEach(proveedor => {
                    const option = document.createElement('option');
                    option.value = proveedor.id;      // o proveedor.proveedor_id, según tu API
                    option.textContent = proveedor.nombre;
                    select.appendChild(option);
                });
                
                // Restaurar selección
                if (currentValue !== null && currentValue !== "") {
                    select.value = currentValue;
                }
            });
        })
        .catch(error => console.error('Error al cargar proveedores:', error));
}


// Guardar activo
document.getElementById('formActivo')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formData = new FormData(this);
    
    
    const activoId = document.getElementById('activo_id').value;
    console.log(activoId)
    if (!activoId) {
        fetch('php/guardar_activo.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                ocultarFormularioActivo();
                cargarActivos();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error al guardar activo:', error));
    } 
});

// Cargar lista de activos
function cargarActivos() {
    fetch('php/listar_activos.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('tablaActivos');
            if (tbody) {
                tbody.innerHTML = '';
                
                data.forEach(activo => {
                    const row = document.createElement('tr');
                    
                    // Determinar clase para estado
                    let estadoClass = '';
                    switch(activo.estado) {
                        case 'Operativo': estadoClass = 'bg-success'; break;
                        case 'Mantenimiento': estadoClass = 'bg-warning'; break;
                        case 'Dado de Baja': estadoClass = 'bg-danger'; break;
                        case 'Reserva': estadoClass = 'bg-info'; break;
                    }
                    
                    // Determinar clase para criticidad
                    let criticidadClass = '';
                    switch(activo.criticidad) {
                        case 'Alta': criticidadClass = 'bg-danger'; break;
                        case 'Media': criticidadClass = 'bg-warning'; break;
                        case 'Baja': criticidadClass = 'bg-success'; break;
                    }
                    
                    // Generar botones de acción según el rol
                    let acciones = '';
                    if (userRole === 'Admin') {
                        acciones = `
                            <button class="btn btn-sm btn-warning" onclick="mostrarFormularioActivo(${activo.id})" title="Editar"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarActivo(${activo.id})" title="Eliminar"><i class="bi bi-trash"></i></button>
                            <button class="btn btn-sm btn-secondary" onclick="exportarActivoPDF(this)">
                                <i class="bi bi-filetype-pdf"></i>
                            </button>
                        `;
                    } else {
                        acciones = `
                            <button class="btn btn-sm btn-info" title="Ver detalles"><i class="bi bi-eye"></i></button>
                        `;
                    }
                    
                    row.innerHTML = `
                        <td>${activo.codigo_activo}</td>
                        <td>${activo.tipo_activo}</td>
                        <td>${activo.marca}</td>
                        <td>${activo.modelo}</td>
                        <td><span class="badge ${estadoClass}">${activo.estado}</span></td>
                        <td>${activo.clasificacion_info}</td>
                        <td><span class="badge ${criticidadClass}">${activo.criticidad}</span></td>
                        <td>${acciones}</td>
                    `;
                    
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error al cargar activos:', error));
}
// Función para cargar activos en cualquier formulario
function cargarActivosEnSelect(selectId) {
    console.log('Cargando activos para select:', selectId);
    fetch('php/listar_activos.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            console.log('Activos recibidos:', data);
            const select = document.getElementById(selectId);
            if (select) {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Seleccionar...</option>';
                
                if (data && data.length > 0) {
                    data.forEach(activo => {
                        const option = document.createElement('option');
                        option.value = activo.id;
                        option.textContent = `${activo.codigo_activo} - ${activo.marca} ${activo.modelo}`;
                        select.appendChild(option);
                    });
                    
                    // Restaurar el valor seleccionado
                    if (currentValue) {
                        select.value = currentValue;
                    }
                } else {
                    console.warn('No se recibieron activos o la lista está vacía');
                }
            } else {
                console.error('No se encontró el select con id:', selectId);
            }
        })
        .catch(error => {
            console.error('Error al cargar activos:', error);
            const select = document.getElementById(selectId);
            if (select) {
                select.innerHTML = '<option value="">Error al cargar activos</option>';
            }
        });
}

// Modificar las funciones existentes para usar la nueva función
function cargarActivosMantenimiento() {
    cargarActivosEnSelect('activo_id');
}

function cargarActivosIncidente() {
    cargarActivosEnSelect('activo_id');
}

function cargarActivosCambio() {
    cargarActivosEnSelect('activo_id');
}

function cargarActivosDocumento() {
    cargarActivosEnSelect('activo_id');
}

function eliminarActivo(activo_id) {
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    if (confirm('¿Estás seguro de que deseas eliminar este activo? Esta acción no se puede deshacer.')) {
        fetch('php/gestion_activos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=eliminar&id=${activo_id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                cargarActivos();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error al eliminar activo:', error));
    }
}

function exportarPDF() {
    const element = document.querySelector('#tablaActivos').closest('.card');
    const opt = {
        margin:       0.5,
        filename:     'activos_registrados.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save();
}

async function exportarActivoPDF(boton) {
    const fila = boton.closest("tr");

    const codigo        = fila.cells[0].innerText;
    const tipo          = fila.cells[1].innerText;
    const marca         = fila.cells[2].innerText;
    const modelo        = fila.cells[3].innerText;
    const estado        = fila.cells[4].innerText;
    const clasificacion = fila.cells[5].innerText;
    const criticidad    = fila.cells[6].innerText;

    const logoIzquierdo = "img/logo1.jpg";
    const logoDerecho   = "img/logo2.jpg";

    const toBase64 = async (url) => {
        const response = await fetch(url);
        const blob = await response.blob();
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result);
            reader.readAsDataURL(blob);
        });
    };

    const imgLeft  = await toBase64(logoIzquierdo);
    const imgRight = await toBase64(logoDerecho);

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.addImage(imgLeft, "PNG", 10, 8, 25, 20);
    doc.addImage(imgRight, "PNG", 175, 8, 25, 20);

    doc.setFont("helvetica", "bold");
    doc.setFontSize(15);
    doc.text("SISTEMA DE INVENTARIO", 70, 15);

    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.text("Gestión de Activos", 85, 22);

    const fecha = new Date().toLocaleDateString();
    doc.setFontSize(10);
    doc.text(`Fecha: ${fecha}`, 95, 30);

    doc.line(10, 35, 200, 35);

    const datos = [
        ["Código del Activo", codigo],
        ["Tipo de Activo", tipo],
        ["Marca", marca],
        ["Modelo", modelo],
        ["Estado", estado],
        ["Clasificación", clasificacion],
        ["Criticidad", criticidad]
    ];

    let y = 45;
    datos.forEach((row, i) => {

        if (i % 2 === 0) doc.setFillColor(245, 245, 245);
        else doc.setFillColor(255, 255, 255);

        doc.rect(10, y - 5, 190, 8, "F");
        doc.setDrawColor(0, 0, 0);
        doc.rect(10, y - 5, 190, 8);

        doc.setFont("helvetica", "bold");
        doc.text(row[0] + ":", 12, y);
        doc.setFont("helvetica", "normal");
        doc.text(row[1], 70, y);

        y += 8;
    });

    y += 10;
    doc.setFont("helvetica", "bold");
    doc.text("OBSERVACIONES:", 10, y);
    y += 6;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y);

    doc.setFontSize(9);
    doc.text("Documento generado automáticamente – Gestión de Activos", 105, 290, { align: "center" });

    doc.save(`Activo_${codigo}.pdf`);
}

// ------------------------------------------------------
// -------- Funciones para gestión de proveedores -------
// ------------------------------------------------------
function mostrarFormularioProveedor(proveedor_id = null) {
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formulario = document.getElementById('formularioProveedor');
    const titulo = formulario.querySelector('.card-header h5');
    
    // Limpiar formulario
    document.getElementById('formProveedor').reset();
    
    if (proveedor_id) {
        // Modo edición
        titulo.textContent = 'Editar Proveedor';
        
        // Cargar datos del proveedor
        fetch(`php/gestion_proveedores.php?action=obtener&id=${proveedor_id}`)
            .then(response => response.json())
            .then(data => {
                if (data) {
                    document.getElementById('id').value = data.id;
                    document.getElementById('nombre').value = data.nombre;
                    document.getElementById('contacto').value = data.contacto || '';
                    document.getElementById('telefono').value = data.telefono || '';
                    document.getElementById('email').value = data.email || '';
                    document.getElementById('direccion').value = data.direccion || '';
                    document.getElementById('tipo_servicio').value = data.tipo_servicio;
                    document.getElementById('certificaciones').value = data.certificaciones || '';
                    document.getElementById('contrato_vigente').checked = data.contrato_vigente;
                }
            })
            .catch(error => console.error('Error al cargar proveedor:', error));
    } else {
        // Modo creación
        titulo.textContent = 'Nuevo Proveedor';
        document.getElementById('proveedor_id').value = '';
    }
    
    formulario.style.display = 'block';
}

function ocultarFormularioProveedor() {
    document.getElementById('formularioProveedor').style.display = 'none';
    document.getElementById('formProveedor').reset();
}

function cargarProveedores() {
    fetch('php/listar_proveedor.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('tablaProveedores');
            if (tbody) {
                tbody.innerHTML = '';
                
                data.forEach(proveedor => {
                    const row = document.createElement('tr');
                    
                    // Determinar clase para tipo de servicio
                    let servicioClass = '';
                    switch(proveedor.tipo_servicio) {
                        case 'Hardware': servicioClass = 'bg-primary'; break;
                        case 'Software': servicioClass = 'bg-info'; break;
                        case 'Mantenimiento': servicioClass = 'bg-warning'; break;
                    }
                    
                    // Generar botones de acción
                    let acciones = '';
                    if (userRole === 'Admin') {
                        acciones = `
                            <button class="btn btn-sm btn-info" onclick="mostrarFormularioProveedor(${proveedor.id})" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarProveedor(${proveedor.id})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn btn-sm btn-secondary" onclick="exportarProveedorPDF(this)">
                                <i class="bi bi-filetype-pdf"></i>
                            </button>
                        `;
                    } else {
                        acciones = `
                            <button class="btn btn-sm btn-info" title="Ver detalles"><i class="bi bi-eye"></i></button>
                        `;
                    }
                    
                    row.innerHTML = `
                        <td>${proveedor.nombre}</td>
                        <td>${proveedor.contacto || '-'}</td>
                        <td>${proveedor.telefono || '-'}</td>
                        <td>${proveedor.email || '-'}</td>
                        <td><span class="badge ${servicioClass}">${proveedor.tipo_servicio}</span></td>
                        <td>${proveedor.contrato_vigente ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-danger"></i>'}</td>
                        <td>${acciones}</td>
                    `;
                    
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error al cargar proveedores:', error));
}

function eliminarProveedor(proveedor_id) {
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    if (confirm('¿Estás seguro de que deseas eliminar este proveedor? Esta acción no se puede deshacer.')) {
        fetch('php/gestion_proveedores.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=eliminar&id=${proveedor_id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                cargarProveedores();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error al eliminar proveedor:', error));
    }
}

// Event listener para el formulario de proveedor
document.getElementById('formProveedor')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formData = new FormData(this);
    formData.append('action', 'guardar');
    
    fetch('php/guardar_proveedores.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            ocultarFormularioProveedor();
            cargarProveedores();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error al guardar proveedor:', error));
});

async function exportarPDFProveedores() {

    const element = document.querySelector('#tablaProveedores').closest('.card');
    const opt = {
        margin:       0.5,
        filename:     'proveedores_registrados.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save();
}

async function exportarProveedorPDF(boton) {
    const fila = boton.closest("tr");

    const nombre = fila.cells[0].innerText;
    const contacto = fila.cells[1].innerText;
    const telefono = fila.cells[2].innerText;
    const email = fila.cells[3].innerText;
    const tipoServicio = fila.cells[4].innerText;

    const logoIzquierdo = "img/logo1.jpg";
    const logoDerecho = "img/logo2.jpg";

    const toBase64 = async (url) => {
        const response = await fetch(url);
        const blob = await response.blob();
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result);
            reader.readAsDataURL(blob);
        });
    };

    const imgLeft = await toBase64(logoIzquierdo);
    const imgRight = await toBase64(logoDerecho);

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.addImage(imgLeft, "PNG", 10, 8, 25, 20);
    doc.addImage(imgRight, "PNG", 175, 8, 25, 20);

    doc.setFont("helvetica", "bold");
    doc.setFontSize(15);
    doc.text("SISTEMA DE INVENTARIO", 65, 15);

    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.text("Gestión de Proveedores", 80, 22);

    const fecha = new Date().toLocaleDateString();
    doc.setFontSize(10);
    doc.text(`Fecha: ${fecha}`, 95, 30);

    doc.line(10, 35, 200, 35);

    const datos = [
        ["Nombre del Proveedor", nombre],
        ["Contacto", contacto],
        ["Teléfono", telefono],
        ["Email", email],
        ["Tipo de Servicio", tipoServicio]
    ];

    let y = 45;
    datos.forEach((row, i) => {
        if (i % 2 === 0) doc.setFillColor(245, 245, 245);
        else doc.setFillColor(255, 255, 255);

        doc.rect(10, y - 5, 190, 8, "F");
        doc.setDrawColor(0, 0, 0);
        doc.rect(10, y - 5, 190, 8);

        doc.setFont("helvetica", "bold");
        doc.text(row[0] + ":", 12, y);
        doc.setFont("helvetica", "normal");
        doc.text(row[1], 70, y);

        y += 8;
    });

    y += 10;
    doc.setFont("helvetica", "bold");
    doc.text("OBSERVACIONES:", 10, y);
    y += 6;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y);

    doc.setFontSize(9);
    doc.text("Documento generado automáticamente – Gestión de Proveedores", 105, 290, { align: "center" });

    doc.save(`Proveedor_${nombre}.pdf`);
}


// ------------------------------------------------------
// -------- Funciones para gestión de mantenimientos ----
// ------------------------------------------------------
function mostrarFormularioMantenimiento(mantenimiento_id = null) {
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }

    const formulario = document.getElementById('formularioMantenimiento');
    const titulo = formulario.querySelector('.card-header h5');

    // Limpiar formulario
    document.getElementById('formMantenimiento').reset();

    if (mantenimiento_id) {
        titulo.textContent = 'Editar Mantenimiento';

        
        fetch(`php/gestion_mantenimientos.php?action=obtener&id=${mantenimiento_id}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                document.getElementById('mantenimiento_id').value = data.id;
                document.getElementById('activo_id').value = data.activo_id;
                document.getElementById('tipo_mantenimiento').value = data.tipo_mantenimiento;
                document.getElementById('descripcion').value = data.descripcion;
                document.getElementById('fecha_mantenimiento').value = data.fecha_mantenimiento;
                document.getElementById('tecnico_id').value = data.tecnico_id;
                document.getElementById('resultados').value = data.resultados || '';
                document.getElementById('proximo_mantenimiento').value = data.proximo_mantenimiento || '';
            }
        });
    } else {
        titulo.textContent = 'Nuevo Mantenimiento';
        document.getElementById('mantenimiento_id').value = '';
    }
    cargarActivosMantenimiento();
    cargarTecnicos();
    formulario.style.display = 'block';
}

function ocultarFormularioMantenimiento() {
    document.getElementById('formularioMantenimiento').style.display = 'none';
    document.getElementById('formMantenimiento').reset();
}

function cargarActivosMantenimiento() {
    fetch('php/listar_activos.php')
        .then(response => response.json())
        .then(data => {
            const select = document.querySelector('.select__mantenimiento-activo-id');
            if (select) {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Seleccionar...</option>';
                
                data.forEach(activo => {
                    console.log(activo);
                    const option = document.createElement('option');
                    option.value = activo.id;
                    option.textContent = `${activo.codigo_activo} - ${activo.marca} ${activo.modelo}`;
                    select.appendChild(option);
                });
                
                // Restaurar el valor seleccionado
                if (currentValue) {
                    select.value = currentValue;
                }
            }
        })
        .catch(error => console.error('Error al cargar activos:', error));
}

function cargarTecnicos() {
    cargarUsuarios(); // Reutilizamos la función de cargar usuarios
}

function cargarMantenimientos() {
    fetch('php/listar_mantenimientos.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('tablaMantenimientos');
            if (tbody) {
                tbody.innerHTML = '';
                
                data.forEach(mantenimiento => {
                    const row = document.createElement('tr');
                    
                    // Determinar clase para tipo de mantenimiento
                    let tipoClass = '';
                    switch(mantenimiento.tipo_mantenimiento) {
                        case 'Preventivo': tipoClass = 'bg-info'; break;
                        case 'Correctivo': tipoClass = 'bg-warning'; break;
                    }
                    
                    // Generar botones de acción
                    let acciones = '';
                    if (isTecnicoOrAdmin()) {
                        acciones = `
                            <button class="btn btn-sm btn-info" onclick="mostrarFormularioMantenimiento(${mantenimiento.id})" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarMantenimiento(${mantenimiento.id})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn btn-sm btn-secondary" onclick="exportarMantenimientoPDF(this)">
                                <i class="bi bi-filetype-pdf"></i>
                            </button>
                        `;
                    } else {
                        acciones = `
                            <button class="btn btn-sm btn-info" title="Ver detalles"><i class="bi bi-eye"></i></button>
                        `;
                    }
                    
                    row.innerHTML = `
                        <td>${mantenimiento.codigo_activo}</td>
                        <td>${mantenimiento.marca} ${mantenimiento.modelo}</td>
                        <td><span class="badge ${tipoClass}">${mantenimiento.tipo_mantenimiento}</span></td>
                        <td>${mantenimiento.descripcion}</td>
                        <td>${mantenimiento.fecha_mantenimiento}</td>
                        <td>${mantenimiento.tecnico_nombre} ${mantenimiento.tecnico_apellido}</td>
                        <td>${acciones}</td>
                    `;
                    
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error al cargar mantenimientos:', error));
}

function eliminarMantenimiento(mantenimiento_id) {
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    if (confirm('¿Estás seguro de que deseas eliminar este mantenimiento? Esta acción no se puede deshacer.')) {
        fetch('php/gestion_mantenimientos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=eliminar&id=${mantenimiento_id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                cargarMantenimientos();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error al eliminar mantenimiento:', error));
    }
}

// Event listener para el formulario de mantenimiento
document.getElementById('formMantenimiento')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formData = new FormData(this);
    
    fetch('php/guardar_mantenimiento.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            ocultarFormularioMantenimiento();
            cargarMantenimientos();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error al guardar mantenimiento:', error));
});

function exportarPDFMantenimientos() {

    const element = document.querySelector('#tablaMantenimientos').closest('.card');
    const opt = {
        margin:       0.5,
        filename:     'mantenimientos_registrados.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save();
}

async function exportarMantenimientoPDF(boton) {
    const fila = boton.closest("tr");
    const activo = fila.cells[0].innerText;
    const equipo = fila.cells[1].innerText;
    const tipo = fila.cells[2].innerText;
    const descripcion = fila.cells[3].innerText;
    const fechaMtto = fila.cells[4].innerText;
    const tecnico = fila.cells[5].innerText;

    const logoIzquierdo = "img/logo1.jpg";
    const logoDerecho = "img/logo2.jpg";

    const toBase64 = async (url) => {
        const response = await fetch(url);
        const blob = await response.blob();
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result);
            reader.readAsDataURL(blob);
        });
    };

    const imgLeft = await toBase64(logoIzquierdo);
    const imgRight = await toBase64(logoDerecho);

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.addImage(imgLeft, "JPEG", 10, 8, 25, 20);
    doc.addImage(imgRight, "JPEG", 175, 8, 25, 20);
    doc.setFont("helvetica", "bold");
    doc.setFontSize(15);
    doc.text("SISTEMA DE INVENTARIO", 65, 15);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.text("Gestión de Mantenimiento", 80, 22);
    const fechaHoy = new Date().toLocaleDateString();
    doc.setFontSize(10);
    doc.text(`Fecha: ${fechaHoy}`, 95, 30);
    doc.line(10, 35, 200, 35);

    const datos = [
        ["Activo", activo],
        ["Equipo", equipo],
        ["Tipo de Mantenimiento", tipo],
        ["Descripción", descripcion],
        ["Fecha de Servicio", fechaMtto],
        ["Técnico Responsable", tecnico]
    ];

    let y = 45;
    datos.forEach((row, i) => {
        if (i % 2 === 0) doc.setFillColor(245, 245, 245);
        else doc.setFillColor(255, 255, 255);
        doc.rect(10, y - 5, 190, 8, "F");
        doc.setDrawColor(0, 0, 0);
        doc.rect(10, y - 5, 190, 8);
        doc.setFont("helvetica", "bold");
        doc.text(row[0] + ":", 12, y);
        doc.setFont("helvetica", "normal");
        doc.text(row[1], 70, y);
        y += 8;
    });

    y += 10;
    doc.setFont("helvetica", "bold");
    doc.text("OBSERVACIONES:", 10, y);
    y += 6;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y);

    doc.setFontSize(9);
    doc.text("Documento generado automáticamente – Gestión de Mantenimiento", 105, 290, { align: "center" });

    doc.save(`Mantenimiento_${activo}.pdf`);
}

// ------------------------------------------------------
// -------- Funciones para gestión de incidentes     ----
// ------------------------------------------------------

function mostrarFormularioIncidente(incidente_id = null) {
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formulario = document.getElementById('formularioIncidente');
    const titulo = formulario.querySelector('.card-header h5');
    
    // Limpiar formulario
    document.getElementById('formIncidente').reset();
    
    if (incidente_id) {

        titulo.textContent = 'Editar Incidente';
        
        fetch(`php/gestion_incidentes.php?action=obtener&id=${incidente_id}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                document.getElementById('incidente_id').value = data.id;
                document.querySelector('.select__incidentes-activo-id').value = data.activo_id || '';
                document.getElementById('tipo_incidente').value = data.tipo_incidente;
                document.querySelector('.textarea__incidentes-descripcion').value = data.descripcion;
                document.getElementById('fecha_incidente').value = data.fecha_incidente
                    ? data.fecha_incidente.replace(' ', 'T').substring(0, 16)
                    : '';
                document.getElementById('fecha_deteccion').value = data.fecha_deteccion
                    ? data.fecha_deteccion.replace(' ', 'T').substring(0, 16)
                    : '';
                document.querySelector('.select__incidente-estado').value = data.estado;
                document.querySelector('.select__incidente-impacto').value = data.impacto;
                document.getElementById('acciones_tomadas').value = data.acciones_tomadas || '';
                document.querySelector('.select__incidente-impacto-responsable').value = data.responsable_id || '';
                document.getElementById('fecha_resolucion').value = (data.fecha_resolucion && data.fecha_resolucion !== "0000-00-00 00:00:00")
                    ? data.fecha_resolucion.replace(' ', 'T').substring(0, 16)
                    : '';
            }
        })
        .catch(error => console.error('Error al cargar incidente:', error));
    } else {
        titulo.textContent = 'Nuevo Incidente';
        document.getElementById('incidente_id').value = '';
        const now = new Date();
        const formattedDate = now.toISOString().slice(0, 16);
        document.getElementById('fecha_incidente').value = formattedDate;
    }
    
    formulario.style.display = 'block';
    cargarActivosIncidente();
    cargarResponsables();
}

function ocultarFormularioIncidente() {
    document.getElementById('formularioIncidente').style.display = 'none';
    document.getElementById('formIncidente').reset();
}

function cargarActivosIncidente() {
    fetch('php/listar_activos.php')
        .then(response => response.json())
        .then(data => {
            const select = document.querySelector('.select__incidentes-activo-id');
            if (select) {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Seleccionar...</option>';
                
                data.forEach(activo => {
                    const option = document.createElement('option');
                    option.value = activo.id;
                    option.textContent = `${activo.codigo_activo} - ${activo.marca} ${activo.modelo}`;
                    select.appendChild(option);
                });
                
                // Restaurar el valor seleccionado
                if (currentValue) {
                    select.value = currentValue;
                }
            }
        })
        .catch(error => console.error('Error al cargar activos:', error));
}

function cargarResponsables() {
    cargarUsuarios(); // Reutilizamos la función de cargar usuarios
}

function cargarIncidentes() {
    fetch('php/listar_incidentes.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('tablaIncidentes');
            if (tbody) {
                tbody.innerHTML = '';
                
                data.forEach(incidente => {
                    const row = document.createElement('tr');
                    
                    // Determinar clase para tipo de incidente
                    let tipoClass = '';
                    switch(incidente.tipo_incidente) {
                        case 'Acceso no autorizado': tipoClass = 'bg-danger'; break;
                        case 'Malware': tipoClass = 'bg-warning'; break;
                        case 'Fallo hardware': tipoClass = 'bg-info'; break;
                        case 'Pérdida datos': tipoClass = 'bg-danger'; break;
                        case 'Otro': tipoClass = 'bg-secondary'; break;
                    }
                    
                    // Determinar clase para estado
                    let estadoClass = '';
                    switch(incidente.estado) {
                        case 'Abierto': estadoClass = 'bg-danger'; break;
                        case 'En Proceso': estadoClass = 'bg-warning'; break;
                        case 'Resuelto': estadoClass = 'bg-success'; break;
                        case 'Cerrado': estadoClass = 'bg-secondary'; break;
                    }
                    
                    // Determinar clase para impacto
                    let impactoClass = '';
                    switch(incidente.impacto) {
                        case 'Alto': impactoClass = 'bg-danger'; break;
                        case 'Medio': impactoClass = 'bg-warning'; break;
                        case 'Bajo': impactoClass = 'bg-info'; break;
                    }
                    
                    // Generar botones de acción
                    let acciones = '';
                    if (isTecnicoOrAdmin()) {
                        acciones = `
                            <button class="btn btn-sm btn-info" onclick="mostrarFormularioIncidente(${incidente.id})" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarIncidente(${incidente.id})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn btn-sm btn-secondary" onclick="exportarIncidentePDF(this)">
                                <i class="bi bi-filetype-pdf"></i>
                            </button>
                        `;
                    } else {
                        acciones = `
                            <button class="btn btn-sm btn-info" title="Ver detalles"><i class="bi bi-eye"></i></button>
                        `;
                    }
                    
                    row.innerHTML = `
                        <td>${incidente.codigo_activo || 'N/A'}</td>
                        <td><span class="badge ${tipoClass}">${incidente.tipo_incidente}</span></td>
                        <td>${incidente.descripcion.substring(0, 50)}${incidente.descripcion.length > 50 ? '...' : ''}</td>
                        <td>${incidente.fecha_incidente}</td>
                        <td><span class="badge ${estadoClass}">${incidente.estado}</span></td>
                        <td><span class="badge ${impactoClass}">${incidente.impacto}</span></td>
                        <td>${acciones}</td>
                    `;
                    
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error al cargar incidentes:', error));
}

function eliminarIncidente(incidente_id) {
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    if (confirm('¿Estás seguro de que deseas eliminar este incidente? Esta acción no se puede deshacer.')) {
        fetch('php/gestion_incidentes.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=eliminar&id=${incidente_id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                cargarIncidentes();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error al eliminar incidente:', error));
    }
}

// Event listener para el formulario de incidente
document.getElementById('formIncidente')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formData = new FormData(this);
    
    fetch('php/guardar_incidente.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            ocultarFormularioIncidente();
            cargarIncidentes();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error al guardar incidente:', error));
});

function exportarPDFIncidentes() {

    const element = document.querySelector('#tablaIncidentes').closest('.card');
    const opt = {
        margin:       0.5,
        filename:     'incidentes_registrados.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save();
}

async function exportarIncidentePDF(boton) {
    const fila = boton.closest("tr");
    const activo = fila.cells[0].innerText;
    const tipo = fila.cells[1].innerText;
    const descripcion = fila.cells[2].innerText;
    const fecha = fila.cells[3].innerText;
    const estado = fila.cells[4].innerText;
    const impacto = fila.cells[5].innerText;

    const logoIzquierdo = "img/logo1.jpg";
    const logoDerecho = "img/logo2.jpg";

    const toBase64 = async (url) => {
        const response = await fetch(url);
        const blob = await response.blob();
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result);
            reader.readAsDataURL(blob);
        });
    };

    const imgLeft = await toBase64(logoIzquierdo);
    const imgRight = await toBase64(logoDerecho);

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.addImage(imgLeft, "JPEG", 10, 8, 25, 20);
    doc.addImage(imgRight, "JPEG", 175, 8, 25, 20);
    doc.setFont("helvetica", "bold");
    doc.setFontSize(15);
    doc.text("SISTEMA DE INVENTARIO", 65, 15);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.text("Gestión de Incidentes", 82, 22);
    const fechaHoy = new Date().toLocaleDateString();
    doc.setFontSize(10);
    doc.text(`Fecha: ${fechaHoy}`, 95, 30);
    doc.line(10, 35, 200, 35);

    const datos = [
        ["Activo", activo],
        ["Tipo de Incidente", tipo],
        ["Descripción", descripcion],
        ["Fecha de Registro", fecha],
        ["Estado", estado],
        ["Impacto", impacto]
    ];

    let y = 45;
    datos.forEach((row, i) => {
        if (i % 2 === 0) doc.setFillColor(245, 245, 245);
        else doc.setFillColor(255, 255, 255);
        doc.rect(10, y - 5, 190, 8, "F");
        doc.setDrawColor(0, 0, 0);
        doc.rect(10, y - 5, 190, 8);
        doc.setFont("helvetica", "bold");
        doc.text(row[0] + ":", 12, y);
        doc.setFont("helvetica", "normal");
        doc.text(row[1], 70, y);
        y += 8;
    });

    y += 10;
    doc.setFont("helvetica", "bold");
    doc.text("OBSERVACIONES:", 10, y);
    y += 6;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y);

    doc.setFontSize(9);
    doc.text("Documento generado automáticamente – Gestión de Incidentes", 105, 290, { align: "center" });

    doc.save(`Incidente_${activo}.pdf`);
}


// ------------------------------------------------------
// -------- Funciones para gestión de cambios   ---------
// ------------------------------------------------------
function mostrarFormularioCambio(cambio_id = null) {

        cargarActivosCambio();
    cargarSolicitantes();
    cargarAprobadores();
    cargarImplementadores();

    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formulario = document.getElementById('formularioCambio');
    const titulo = formulario.querySelector('.card-header h5');
    
    // Limpiar formulario
    document.getElementById('formCambio').reset();
    
    if (cambio_id) {
        // Modo edición
        titulo.textContent = 'Editar Cambio';
        
        // Cargar datos del cambio
        fetch(`php/gestion_cambios.php?action=obtener&id=${cambio_id}`)
            .then(response => response.json())
            .then(data => {
                if (data) {
                    document.getElementById('cambio_id').value = data.id;
                    document.getElementById('activo_id').value = data.activo_id;
                    document.getElementById('tipo_cambio').value = data.tipo_cambio;
                    document.querySelector('.textarea__cambios-descripcion').value = data.descripcion;
                    document.getElementById('fecha_solicitud').value = data.fecha_solicitud;
                    document.getElementById('fecha_aprobacion').value = data.fecha_aprobacion || '';
                    document.getElementById('fecha_implementacion').value = data.fecha_implementacion || '';
                    document.getElementById('solicitante_id').value = data.solicitante_id;
                    document.getElementById('aprobador_id').value = data.aprobador_id || '';
                    document.querySelector('.select__cambios-implementador').value = data.implementador_id || '';
                    document.getElementById('resultado').value = data.resultado || '';
                    document.querySelector('.select__cambios-estado').value = data.estado;
                }
            })
            .catch(error => console.error('Error al cargar cambio:', error));
    } else {
        // Modo creación
        titulo.textContent = 'Nuevo Cambio';
        document.getElementById('cambio_id').value = '';
        // Establecer fecha actual por defecto
        const now = new Date();
        const formattedDate = now.toISOString().slice(0, 10);
        document.getElementById('fecha_solicitud').value = formattedDate;
        // Establecer solicitante actual por defecto
        document.getElementById('solicitante_id').value = currentUser.id;
    }
    
    formulario.style.display = 'block';

}

function ocultarFormularioCambio() {
    document.getElementById('formularioCambio').style.display = 'none';
    document.getElementById('formCambio').reset();
}

function cargarActivosCambio() {
    fetch('php/listar_activos.php')
        .then(response => response.json())
        .then(data => {
            const select = document.querySelector('.select__cambios-cambio');
            if (select) {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Seleccionar...</option>';
                
                data.forEach(activo => {
                    const option = document.createElement('option');
                    option.value = activo.id;
                    option.textContent = `${activo.codigo_activo} - ${activo.marca} ${activo.modelo}`;
                    select.appendChild(option);
                });
                
                // Restaurar el valor seleccionado
                if (currentValue) {
                    select.value = currentValue;
                }
            }
        })
        .catch(error => console.error('Error al cargar activos:', error));
}

function cargarSolicitantes() {
    cargarUsuarios(); // Reutilizamos la función de cargar usuarios
}

function cargarAprobadores() {
    cargarUsuarios(); // Reutilizamos la función de cargar usuarios
}

function cargarImplementadores() {
    cargarUsuarios(); // Reutilizamos la función de cargar usuarios
}

function cargarCambios() {
    fetch('php/listar_cambios.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('tablaCambios');
            if (tbody) {
                tbody.innerHTML = '';
                
                data.forEach(cambio => {
                    const row = document.createElement('tr');
                    
                    // Determinar clase para tipo de cambio
                    let tipoClass = '';
                    switch(cambio.tipo_cambio) {
                        case 'Actualización': tipoClass = 'bg-primary'; break;
                        case 'Reconfiguración': tipoClass = 'bg-info'; break;
                        case 'Reemplazo': tipoClass = 'bg-warning'; break;
                        case 'Instalación': tipoClass = 'bg-success'; break;
                    }
                    
                    // Determinar clase para estado
                    let estadoClass = '';
                    switch(cambio.estado) {
                        case 'Solicitado': estadoClass = 'bg-secondary'; break;
                        case 'Aprobado': estadoClass = 'bg-info'; break;
                        case 'Implementado': estadoClass = 'bg-success'; break;
                        case 'Rechazado': estadoClass = 'bg-danger'; break;
                    }
                    
                    // Generar botones de acción
                    let acciones = '';
                    if (isTecnicoOrAdmin()) {
                        acciones = `
                            <button class="btn btn-sm btn-info" onclick="mostrarFormularioCambio(${cambio.id})" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarCambio(${cambio.id})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn btn-sm btn-secondary" onclick="exportarCambioPDF(this)">
                                <i class="bi bi-filetype-pdf"></i>
                            </button>
                        `;
                    } else {
                        acciones = `
                            <button class="btn btn-sm btn-info" title="Ver detalles"><i class="bi bi-eye"></i></button>
                        `;
                    }
                    
                    row.innerHTML = `
                        <td>${cambio.codigo_activo}</td>
                        <td><span class="badge ${tipoClass}">${cambio.tipo_cambio}</span></td>
                        <td>${cambio.descripcion.substring(0, 50)}${cambio.descripcion.length > 50 ? '...' : ''}</td>
                        <td>${cambio.fecha_solicitud}</td>
                        <td><span class="badge ${estadoClass}">${cambio.estado}</span></td>
                        <td>${acciones}</td>
                    `;
                    
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error al cargar cambios:', error));
}

function eliminarCambio(cambio_id) {
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    if (confirm('¿Estás seguro de que deseas eliminar este cambio? Esta acción no se puede deshacer.')) {
        fetch('php/gestion_cambios.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=eliminar&id=${cambio_id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                cargarCambios();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error al eliminar cambio:', error));
    }
}

// Event listener para el formulario de cambio
document.getElementById('formCambio')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formData = new FormData(this);
    
    fetch('php/guardar_cambios.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            ocultarFormularioCambio();
            cargarCambios();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error al guardar cambio:', error));
});

function exportarPDFCambios() {

    const element = document.querySelector('#tablaCambios').closest('.card');
    const opt = {
        margin:       0.5,
        filename:     'cambios_registrados.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save();
}

async function exportarCambioPDF(boton) {
    const fila = boton.closest("tr");
    const activo = fila.cells[0].innerText;
    const tipo = fila.cells[1].innerText;
    const descripcion = fila.cells[2].innerText;
    const fechaSolicitud = fila.cells[3].innerText;
    const estado = fila.cells[4].innerText;

    const logoIzquierdo = "img/logo1.jpg";
    const logoDerecho = "img/logo2.jpg";

    const toBase64 = async (url) => {
        const response = await fetch(url);
        const blob = await response.blob();
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result);
            reader.readAsDataURL(blob);
        });
    };

    const imgLeft = await toBase64(logoIzquierdo);
    const imgRight = await toBase64(logoDerecho);

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.addImage(imgLeft, "JPEG", 10, 8, 25, 20);
    doc.addImage(imgRight, "JPEG", 175, 8, 25, 20);
    doc.setFont("helvetica", "bold");
    doc.setFontSize(15);
    doc.text("SISTEMA DE INVENTARIO", 65, 15);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.text("Gestión de Cambios", 85, 22);
    const fechaHoy = new Date().toLocaleDateString();
    doc.setFontSize(10);
    doc.text(`Fecha: ${fechaHoy}`, 95, 30);
    doc.line(10, 35, 200, 35);

    const datos = [
        ["Activo", activo],
        ["Tipo de Cambio", tipo],
        ["Descripción", descripcion],
        ["Fecha de Solicitud", fechaSolicitud],
        ["Estado", estado]
    ];

    let y = 45;
    datos.forEach((row, i) => {
        if (i % 2 === 0) doc.setFillColor(245, 245, 245);
        else doc.setFillColor(255, 255, 255);
        doc.rect(10, y - 5, 190, 8, "F");
        doc.setDrawColor(0, 0, 0);
        doc.rect(10, y - 5, 190, 8);
        doc.setFont("helvetica", "bold");
        doc.text(row[0] + ":", 12, y);
        doc.setFont("helvetica", "normal");
        doc.text(row[1], 70, y);
        y += 8;
    });

    y += 10;
    doc.setFont("helvetica", "bold");
    doc.text("OBSERVACIONES:", 10, y);
    y += 6;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y);

    doc.setFontSize(9);
    doc.text("Documento generado automáticamente – Gestión de Cambios", 105, 290, { align: "center" });

    doc.save(`Cambio_${activo}.pdf`);
}


// ------------------------------------------------------
// -------- Funciones para gestión de documentos --------
// ------------------------------------------------------
function mostrarFormularioDocumento(documento_id = null) {
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formulario = document.getElementById('formularioDocumento');
    const titulo = formulario.querySelector('.card-header h5');
    
    // Limpiar formulario
    document.getElementById('formDocumento').reset();
    
    if (documento_id) {
        // Modo edición
        titulo.textContent = 'Editar Documento';
        
        // Cargar datos del documento
        fetch(`php/gestion_documentos.php?action=obtener&id=${documento_id}`)
            .then(response => response.json())
            .then(data => {
                if (data.id) {
                    document.getElementById('documento_id').value = data.id;
                    document.querySelector('.select__documentos-activo').value = data.activo_id || '';
                    document.getElementById('tipo_documento').value = data.tipo_documento;
                    document.getElementById('titulo').value = data.titulo;
                    document.querySelector('textarea__cambios-descripcion').value = data.descripcion || '';
                    document.getElementById('fecha_emision').value = data.fecha_emision;
                    document.getElementById('fecha_vencimiento').value = data.fecha_vencimiento || '';
                    document.getElementById('version').value = data.version || '';
                    
                    // Mostrar vista previa del archivo actual
                    const preview = document.getElementById('archivo_preview');
                    if (preview && data.archivo) {
                        const fileExtension = data.archivo.split('.').pop().toLowerCase();
                        const isImage = ['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension);
                        const isPdf = fileExtension === 'pdf';
                        
                        if (isImage) {
                            preview.innerHTML = `<img src="${data.archivo}" class="document-preview" alt="Vista previa">`;
                        } else if (isPdf) {
                            preview.innerHTML = `<embed src="${data.archivo}" type="application/pdf" width="100%" height="200px" />`;
                        } else {
                            preview.innerHTML = `<div class="document-preview"><i class="bi bi-file-earmark-text display-4"></i><p>${data.archivo.split('/').pop()}</p></div>`;
                        }
                    }
                }
            })
            .catch(error => console.error('Error al cargar documento:', error));
    } else {
        // Modo creación
        titulo.textContent = 'Nuevo Documento';
        document.getElementById('documento_id').value = '';
        // Establecer fecha actual por defecto
        const now = new Date();
        const formattedDate = now.toISOString().slice(0, 10);
        document.getElementById('fecha_emision').value = formattedDate;
        
        // Limpiar vista previa
        const preview = document.getElementById('archivo_preview');
        if (preview) {
            preview.innerHTML = '';
        }
    }
    
    formulario.style.display = 'block';
    cargarActivosDocumento();
}

function ocultarFormularioDocumento() {
    document.getElementById('formularioDocumento').style.display = 'none';
    document.getElementById('formDocumento').reset();
    
    // Limpiar vista previa
    const preview = document.getElementById('archivo_preview');
    if (preview) {
        preview.innerHTML = '';
    }
}

function cargarActivosDocumento() {
    fetch('php/listar_activos.php')
        .then(response => response.json())
        .then(data => {
            const select = document.querySelector('.select__documentos-activo');
            if (select) {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Seleccionar...</option>';
                
                data.forEach(activo => {
                    const option = document.createElement('option');
                    option.value = activo.id;
                    option.textContent = `${activo.codigo_activo} - ${activo.marca} ${activo.modelo}`;
                    select.appendChild(option);
                });
                
                // Restaurar el valor seleccionado
                if (currentValue) {
                    select.value = currentValue;
                }
            }
        })
        .catch(error => console.error('Error al cargar activos:', error));
}

function cargarDocumentos() {
    fetch('php/listar_documentos.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('tablaDocumentos');
            if (tbody) {
                tbody.innerHTML = '';
                
                data.forEach(documento => {
                    const row = document.createElement('tr');
                    
                    // Determinar clase para tipo de documento
                    let tipoClass = '';
                    switch(documento.tipo_documento) {
                        case 'Factura': tipoClass = 'bg-primary'; break;
                        case 'Manual': tipoClass = 'bg-info'; break;
                        case 'Certificado': tipoClass = 'bg-success'; break;
                        case 'Contrato': tipoClass = 'bg-warning'; break;
                        case 'Política': tipoClass = 'bg-danger'; break;
                    }
                    
                    // Generar botones de acción
                    let acciones = '';
                    if (isTecnicoOrAdmin()) {
                        acciones = `
                            <button class="btn btn-sm btn-info" onclick="mostrarFormularioDocumento(${documento.id})" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarDocumento(${documento.id})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn btn-sm btn-secondary" onclick="exportarDocumentoPDF(this)">
                                <i class="bi bi-filetype-pdf"></i>
                            </button>
                            <a href="${documento.archivo}" class="btn btn-sm btn-primary" title="Descargar" download>
                                <i class="bi bi-download"></i>
                            </a>
                        `;
                    } else {
                        acciones = `
                            <button class="btn btn-sm btn-info" title="Ver detalles"><i class="bi bi-eye"></i></button>
                            <a href="${documento.archivo}" class="btn btn-sm btn-primary" title="Descargar" download>
                                <i class="bi bi-download"></i>
                            </a>
                        `;
                    }
                    
                    // Fila
                    row.innerHTML = `
                        <td>${documento.codigo_activo || 'N/A'}</td>
                        <td><span class="badge ${tipoClass}">${documento.tipo_documento}</span></td>
                        <td>${documento.titulo}</td>
                        <td>${documento.fecha_emision}</td>
                        <td>${documento.fecha_vencimiento || 'N/A'}</td>
                        <td>${documento.version || 'N/A'}</td>
                        <td>${acciones}</td>
                    `;
                    
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error al cargar documentos:', error));
}

function eliminarDocumento(documento_id) {
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    if (confirm('¿Estás seguro de que deseas eliminar este documento? Esta acción no se puede deshacer.')) {
        fetch('php/gestion_documentos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=eliminar&id=${documento_id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                cargarDocumentos();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error al eliminar documento:', error));
    }
}

// Event listener para el formulario de documento
document.getElementById('formDocumento')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!isTecnicoOrAdmin()) {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formData = new FormData(this);
    
    fetch('php/guardar_documento.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            ocultarFormularioDocumento();
            cargarDocumentos();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error al guardar documento:', error));
});

// Vista previa de archivo al seleccionarlo
document.getElementById('archivo')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('archivo_preview');
    
    if (file && preview) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const fileType = file.type;
            
            if (fileType.startsWith('image/')) {
                preview.innerHTML = `<img src="${e.target.result}" class="document-preview" alt="Vista previa">`;
            } else if (fileType === 'application/pdf') {
                preview.innerHTML = `<embed src="${e.target.result}" type="application/pdf" width="100%" height="200px" />`;
            } else {
                preview.innerHTML = `<div class="document-preview"><i class="bi bi-file-earmark-text display-4"></i><p>${file.name}</p></div>`;
            }
        };
        
        reader.readAsDataURL(file);
    }
});

function expotarPDFDocumentos() {

    const element = document.querySelector('#tablaDocumentos').closest('.card');
    const opt = {
        margin:       0.5,
        filename:     'documentos_registrados.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save();
}

async function exportarDocumentoPDF(boton) {
    const fila = boton.closest("tr");
    const activo = fila.cells[0].innerText;
    const tipo = fila.cells[1].innerText;
    const titulo = fila.cells[2].innerText;
    const fechaEmision = fila.cells[3].innerText;
    const fechaVencimiento = fila.cells[4].innerText;
    const version = fila.cells[5].innerText;

    const logoIzquierdo = "img/logo1.jpg";
    const logoDerecho = "img/logo2.jpg";

    const toBase64 = async (url) => {
        const response = await fetch(url);
        const blob = await response.blob();
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result);
            reader.readAsDataURL(blob);
        });
    };

    const imgLeft = await toBase64(logoIzquierdo);
    const imgRight = await toBase64(logoDerecho);

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.addImage(imgLeft, "JPEG", 10, 8, 25, 20);
    doc.addImage(imgRight, "JPEG", 175, 8, 25, 20);
    doc.setFont("helvetica", "bold");
    doc.setFontSize(15);
    doc.text("SISTEMA DE INVENTARIO", 65, 15);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.text("Gestión de Documentos", 83, 22);
    const fechaHoy = new Date().toLocaleDateString();
    doc.setFontSize(10);
    doc.text(`Fecha: ${fechaHoy}`, 95, 30);
    doc.line(10, 35, 200, 35);

    const datos = [
        ["Activo", activo],
        ["Tipo de Documento", tipo],
        ["Título", titulo],
        ["Fecha de Emisión", fechaEmision],
        ["Fecha de Vencimiento", fechaVencimiento],
        ["Versión", version]
    ];

    let y = 45;
    datos.forEach((row, i) => {
        if (i % 2 === 0) doc.setFillColor(245, 245, 245);
        else doc.setFillColor(255, 255, 255);
        doc.rect(10, y - 5, 190, 8, "F");
        doc.setDrawColor(0, 0, 0);
        doc.rect(10, y - 5, 190, 8);
        doc.setFont("helvetica", "bold");
        doc.text(row[0] + ":", 12, y);
        doc.setFont("helvetica", "normal");
        doc.text(row[1], 70, y);
        y += 8;
    });

    y += 10;
    doc.setFont("helvetica", "bold");
    doc.text("OBSERVACIONES:", 10, y);
    y += 6;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y); y += 8;
    doc.line(10, y, 200, y);

    doc.setFontSize(9);
    doc.text("Documento generado automáticamente – Gestión de Documentos", 105, 290, { align: "center" });

    doc.save(`Documento_${activo}.pdf`);
}


// ------------------------------------------------------
// -------- Funciones para gestión de usuarios       ----
// ------------------------------------------------------

function mostrarFormularioUsuario(usuario_id = null) {
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formulario = document.getElementById('formularioUsuario');
    const titulo = document.getElementById('tituloFormularioUsuario');
    
    // Limpiar formulario
    document.getElementById('formUsuario').reset();
    document.getElementById('usuario_id').value = '';
    
    if (usuario_id) {
        // Modo edición
        titulo.textContent = 'Editar Usuario';
        
        // Cargar datos del usuario
        fetch(`php/gestion_usuarios.php?action=obtener&id=${usuario_id}`)
            .then(response => response.json())
            .then(data => {
                if (data.id) {
                    document.getElementById('usuario_id').value = data.id;
                    document.querySelector('.input__usuarios-nombre').value = data.nombre;
                    document.querySelector('.input__usuarios-apellido').value = data.apellido;
                    document.querySelector('.input__usuarios-email').value = data.email;
                    document.querySelector('.input__usuarios-departamento').value = data.departamento || '';
                    document.getElementById('rol').value = data.rol;
                }
            })
            .catch(error => console.error('Error al cargar usuario:', error));
    } else {
        // Modo creación
        titulo.textContent = 'Nuevo Usuario';
    }
    
    formulario.style.display = 'block';
}

function ocultarFormularioUsuario() {
    document.getElementById('formularioUsuario').style.display = 'none';
    document.getElementById('formUsuario').reset();
}

function cargarUsuariosConfig() {
    fetch('php/gestion_usuarios.php?action=listar')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('tablaUsuarios');
            if (tbody) {
                tbody.innerHTML = '';
                
                data.forEach(usuario => {
                    const row = document.createElement('tr');
                    
                    // Determinar clase para rol
                    let rolClass = '';
                    switch(usuario.rol) {
                        case 'Admin': rolClass = 'bg-danger'; break;
                        case 'Técnico': rolClass = 'bg-warning'; break;
                        case 'Auditor': rolClass = 'bg-info'; break;
                        case 'Usuario': rolClass = 'bg-secondary'; break;
                    }
                    
                    // Generar botones de acción
                    let acciones = `
                        <button class="btn btn-sm btn-info" onclick="mostrarFormularioUsuario(${usuario.id})" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="eliminarUsuario(${usuario.id})" title="Eliminar">
                            <i class="bi bi-trash"></i>
                        </button>
                    `;
                    
                    row.innerHTML = `
                        <td>${usuario.id}</td>
                        <td>${usuario.nombre} ${usuario.apellido}</td>
                        <td>${usuario.email}</td>
                        <td>${usuario.departamento || '-'}</td>
                        <td><span class="badge ${rolClass}">${usuario.rol}</span></td>
                        <td>${usuario.ultimo_acceso || 'Nunca'}</td>
                        <td>${acciones}</td>
                    `;
                    
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error al cargar usuarios:', error));
}

function eliminarUsuario(usuario_id) {
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    if (confirm('¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer.')) {
        fetch('php/gestion_usuarios.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=eliminar&id=${usuario_id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                cargarUsuariosConfig();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error al eliminar usuario:', error));
    }
}

// Event listener para el formulario de usuario
document.getElementById('formUsuario')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (userRole !== 'Admin') {
        alert('No tienes permisos para realizar esta acción.');
        return;
    }
    
    const formData = new FormData(this);
    formData.append('action', 'guardar');
    
    fetch('php/gestion_usuarios.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            ocultarFormularioUsuario();
            cargarUsuariosConfig();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error al guardar usuario:', error));
});

// Event listener para el formulario de cambio de contraseña
document.getElementById('formPassword')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const nuevaPassword = document.getElementById('nueva_password').value;
    const confirmarPassword = document.getElementById('confirmar_password').value;
    
    if (nuevaPassword !== confirmarPassword) {
        alert('Las contraseñas no coinciden.');
        return;
    }
    
    if (nuevaPassword.length < 6) {
        alert('La contraseña debe tener al menos 6 caracteres.');
        return;
    }
    
    const formData = new FormData();
    formData.append('usuario_id', document.getElementById('password_usuario_id').value);
    formData.append('nueva_password', nuevaPassword);
    
    fetch('php/cambiar_password.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            document.getElementById('formPassword').reset();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error al cambiar contraseña:', error));
});

// Función para verificar si el usuario es técnico o administrador
function isTecnicoOrAdmin() {
    return userRole === 'Admin' || userRole === 'Técnico';
}

// Inicializar carga de activos al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    cargarActivos();
});