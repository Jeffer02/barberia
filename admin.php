<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Barbería</title>
    <link rel="stylesheet" href="styleadmi.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
    <header class="header">
        <h1><i class="fas fa-chart-line"></i> Dashboard Barbería</h1>
        <a href="index.html" class="btn-logout" onclick="localStorage.clear()"><i class="fas fa-sign-out-alt"></i> Salir</a>
    </header>

    <div class="grid-stats">
        <div class="stat-card">
            <h3>Ganancia Hoy</h3>
            <p id="total-hoy">S/ 0.00</p>
        </div>
        <div class="stat-card">
            <h3>Ganancia del Mes</h3>
            <p id="total-mes">S/ 0.00</p>
        </div>
        <div class="stat-card">
            <h3>Citas Pendientes</h3>
            <p id="pendientes-count">0</p>
        </div>
    </div>

    <div style="text-align: right; margin-bottom: 20px;">
        <button class="btn-save" style="background:#f59e0b;" onclick="ejecutarCierreCaja()">
            <i class="fas fa-cash-register"></i> Realizar Cierre de Caja
        </button>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 30px;">
        
        <section class="card">
            <h2><i class="fas fa-cut"></i> Gestionar Servicios</h2>
            <form id="form-servicio" class="form-servicio" enctype="multipart/form-data">
                <input type="text" id="s-nombre" name="nombre" placeholder="Nombre del servicio" required>
                <input type="number" id="s-precio" name="precio" placeholder="Precio (S/)" step="0.01" required>
                <input type="file" id="s-foto" name="foto" accept="image/*" required>
                <button type="submit" class="btn-save">Agregar Servicio</button>
            </form>
            <div id="lista-servicios" class="grid-servicios"></div>
        </section>

        <section class="card">
            <h2><i class="fas fa-calendar-alt"></i> Agenda de Citas</h2>
            <div style="margin-bottom: 15px;">
                <label>Ver fecha:</label>
                <input type="date" id="fecha-agenda" onchange="cargarTodo()" style="background:#0f172a; color:white; border:1px solid #334155; padding:8px; border-radius:8px;">
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Hora</th>
                            <th>Cliente</th>
                            <th>Servicio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tabla-agenda">
                        </tbody>
                </table>
            </div>
        </section>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Establecer fecha de hoy por defecto
        document.getElementById('fecha-agenda').value = new Date().toISOString().split('T')[0];
        cargarTodo();
    });

    function cargarTodo() {
        cargarEstadisticas();
        cargarServicios();
        cargarAgenda();
    }

    // --- ESTADÍSTICAS ---
    function cargarEstadisticas() {
        fetch('estadisticas.php')
            .then(res => res.json())
            .then(data => {
                const fmt = new Intl.NumberFormat('es-PE', { style: 'currency', currency: 'PEN' });
                document.getElementById('total-hoy').innerText = fmt.format(data.total_dia);
                document.getElementById('total-mes').innerText = fmt.format(data.total_mes);
                document.getElementById('pendientes-count').innerText = data.pendientes;
            });
    }

    // --- GESTIÓN DE SERVICIOS ---
    document.getElementById('form-servicio').onsubmit = function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        fetch('gestion_servicios.php', { method: 'POST', body: formData })
            .then(() => { this.reset(); cargarServicios(); });
    };

    function cargarServicios() {
        fetch('gestion_servicios.php').then(r => r.json()).then(data => {
            let html = '';
            data.forEach(s => {
                html += `
                <div class="serv-item">
                    <img src="uploads/${s.foto}" onerror="this.src='https://via.placeholder.com/100'">
                    <p><strong>${s.nombre}</strong></p>
                    <p style="color:#d4af37">S/ ${s.precio}</p>
                </div>`;
            });
            document.getElementById('lista-servicios').innerHTML = html;
        });
    }

    // --- AGENDA Y ESTADOS ---
    function cargarAgenda() {
        let f = document.getElementById('fecha-agenda').value;
        fetch(`obtener_agenda.php?fecha=${f}`).then(r => r.json()).then(data => {
            let html = '';
            data.forEach(c => {
                html += `
                <tr>
                    <td>${c.fecha_hora.split(' ')[1].substring(0,5)}</td>
                    <td>${c.nombre_reserva}</td>
                    <td>${c.nombre_servicio}</td>
                    <td><span class="badge ${c.estado}">${c.estado}</span></td>
                    <td>
                        <select onchange="cambiarEstado(${c.id}, this.value)" style="background:#1e293b; color:white; border-radius:5px; padding:3px;">
                            <option value="">Cambiar...</option>
                            <option value="completada">Completada</option>
                            <option value="cancelada">Cancelada</option>
                        </select>
                        <button onclick="eliminarCita(${c.id})" style="background:transparent; color:#ef4444; border:none; cursor:pointer; margin-left:10px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>`;
            });
            document.getElementById('tabla-agenda').innerHTML = html || '<tr><td colspan="5" style="text-align:center;">No hay citas para este día</td></tr>';
        });
    }

    function cambiarEstado(id, nuevoEstado) {
        if(!nuevoEstado) return;
        fetch('actualizar_estado.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}&estado=${nuevoEstado}`
        }).then(() => cargarTodo());
    }

    function eliminarCita(id) {
        if(confirm("¿Eliminar esta cita permanentemente?")) {
            fetch('borrar_cita.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `id=${id}`
            }).then(() => cargarTodo());
        }
    }

    // --- CIERRE DE CAJA ---
    function ejecutarCierreCaja() {
        if(confirm("¿Cerrar caja? Las citas pendientes que ya pasaron se marcarán como 'No asistió'.")) {
            fetch('cierre_caja.php')
                .then(r => r.json())
                .then(d => {
                    alert(d.mensaje);
                    cargarTodo();
                });
        }
    }
</script>
</body>
</html>