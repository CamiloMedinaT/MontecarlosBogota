<?php
// Verificar si hay mensajes de éxito/error
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Inventario de Equipos</h5>
        <div>
            <a href="/equipos/agregar" class="btn btn-primary">
                <i class="fas fa-plus"></i> Agregar Equipo
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filtros de búsqueda -->
        <form method="GET" action="/equipos/buscar" class="mb-4">
            <div class="row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" placeholder="Buscar por serial, nombre o estado..." 
                               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="estado" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        <option value="ASIGNADO" <?= ($_GET['estado'] ?? '') == 'ASIGNADO' ? 'selected' : '' ?>>ASIGNADO</option>
                        <option value="DISPONIBLE" <?= ($_GET['estado'] ?? '') == 'DISPONIBLE' ? 'selected' : '' ?>>DISPONIBLE</option>
                        <option value="DEVUELTO" <?= ($_GET['estado'] ?? '') == 'DEVUELTO' ? 'selected' : '' ?>>DEVUELTO</option>
                    </select>
                </div>
            </div>
        </form>

        <!-- Tabla de equipos -->
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Serial</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($equipos)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No se encontraron equipos</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($equipos as $equipo): ?>
                        <tr>
                            <td><?= htmlspecialchars($equipo['serial']) ?></td>
                            <td><?= htmlspecialchars($equipo['nombre_apellidos']) ?></td>
                            <td><?= htmlspecialchars($equipo['tipo']) ?></td>
                            <td><?= htmlspecialchars($equipo['sede']) ?><br>
                                <small><?= htmlspecialchars($equipo['area_gestion']) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-<?= 
                                    $equipo['estado'] == 'ASIGNADO' ? 'success' : 
                                    ($equipo['estado'] == 'DEVUELTO' ? 'danger' : 'warning') ?>">
                                    <?= htmlspecialchars($equipo['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="/equipos/editar/<?= $equipo['id'] ?>" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <!-- Botón para cambiar estado con dropdown -->
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-bs-toggle="dropdown" 
                                                title="Cambiar estado">
                                            <i class="fas fa-exchange-alt"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="cambiarEstado(<?= $equipo['id'] ?>, 'ASIGNADO')">Marcar como ASIGNADO</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="cambiarEstado(<?= $equipo['id'] ?>, 'DISPONIBLE')">Marcar como DISPONIBLE</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="mostrarFormularioActa(<?= $equipo['id'] ?>)">Marcar como DEVUELTO</a></li>
                                        </ul>
                                    </div>
                                    
                                    <a href="/equipos/generarHojaVida/<?= $equipo['id'] ?>" class="btn btn-sm btn-secondary" title="Generar PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    
                                    <a href="/equipos/eliminar/<?= $equipo['id'] ?>" class="btn btn-sm btn-danger" 
                                       title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este equipo?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                                
                                <!-- Hoja de vida PDF (si existe) -->
                                <?php if (!empty($equipo['hoja_vida_pdf'])): ?>
                                    <a href="<?= htmlspecialchars($equipo['hoja_vida_pdf']) ?>" target="_blank" 
                                       class="btn btn-sm btn-link mt-1" title="Ver Hoja de Vida">
                                        <i class="fas fa-eye"></i> Hoja de Vida
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <?php if ($totalPaginas > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $paginaActual == 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?pagina=1" aria-label="First">
                        <span aria-hidden="true">&laquo;&laquo;</span>
                    </a>
                </li>
                <li class="page-item <?= $paginaActual == 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $paginaActual - 1 ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?= $paginaActual == $i ? 'active' : '' ?>">
                        <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                
                <li class="page-item <?= $paginaActual == $totalPaginas ? 'disabled' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $paginaActual + 1 ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
                <li class="page-item <?= $paginaActual == $totalPaginas ? 'disabled' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $totalPaginas ?>" aria-label="Last">
                        <span aria-hidden="true">&raquo;&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<!-- Modal para acta de devolución -->
<div class="modal fade" id="modalActaDevolucion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Acta de Devolución</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formActaDevolucion" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id" id="equipoId">
                    <input type="hidden" name="estado" value="DEVUELTO">
                    
                    <div class="mb-3">
                        <label for="acta_devolucion" class="form-label">Subir Acta de Devolución (PDF)</label>
                        <input type="file" class="form-control" id="acta_devolucion" name="acta_devolucion" accept=".pdf" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript para funcionalidades -->
<script>
// Función para cambiar estado (excepto DEVUELTO)
function cambiarEstado(id, estado) {
    if (confirm(`¿Cambiar estado a ${estado}?`)) {
        fetch(`/equipos/cambiarEstado/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `estado=${estado}`
        }).then(response => {
            if (response.ok) {
                location.reload();
            }
        });
    }
}

// Función para mostrar modal de acta de devolución
function mostrarFormularioActa(id) {
    document.getElementById('equipoId').value = id;
    const modal = new bootstrap.Modal(document.getElementById('modalActaDevolucion'));
    modal.show();
}

// Enviar formulario de acta de devolución
document.getElementById('formActaDevolucion').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch(`/equipos/cambiarEstado/${formData.get('id')}`, {
        method: 'POST',
        body: formData
    }).then(response => {
        if (response.ok) {
            location.reload();
        }
    });
});
</script>