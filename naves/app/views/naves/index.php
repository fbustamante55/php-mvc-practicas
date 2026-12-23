<?php require_once '../app/views/layouts/header.php'; ?>

<div class="page-header">
    <h2>Consulta de Naves</h2>
    <a href="<?= BASE_URL ?>/naves/asignar" class="btn btn-primary">Asignar Misión</a>
</div>

<div class="glass-card mt-4">
    <div class="filters-bar">
        <div class="form-group">
            <label for="filtroEstado">Filtrar por estado</label>
            <select id="filtroEstado" class="form-control">
                <option value="">Todas</option>
                <option value="Disponible">Disponible</option>
                <option value="En misión">En misión</option>
                <option value="Mantenimiento">Mantenimiento</option>
            </select>
        </div>
        <div class="form-group">
            <label for="buscarNombre">Buscar por nombre</label>
            <input type="text" id="buscarNombre" class="form-control" placeholder="Ej: Nebula" autocomplete="off">
        </div>
    </div>
</div>

<div id="mensajeNaves" class="alert" style="display:none;"></div>

<div class="glass-card mt-4 p-0">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Modelo</th>
                <th>Capacidad</th>
                <th>Estado</th>
                <th>Piloto</th>
                <th>Destino</th>
                <th>Fecha Salida</th>
            </tr>
        </thead>
        <tbody id="tablaNaves">
            <?php foreach ($data['naves'] as $nave): ?>
            <tr>
                <td><?= htmlspecialchars($nave['NOMBRENAVE']) ?></td>
                <td><?= htmlspecialchars($nave['MODELO']) ?></td>
                <td><?= (int) $nave['CAPACIDAD'] ?></td>
                <td><span class="badge badge-<?= $nave['ESTADO'] === 'Disponible' ? 'success' : ($nave['ESTADO'] === 'En misión' ? 'warning' : 'secondary') ?>"><?= htmlspecialchars($nave['ESTADO']) ?></span></td>
                <td><?= $nave['PILOTOASIGNADO'] ? htmlspecialchars($nave['PILOTOASIGNADO']) : '—' ?></td>
                <td><?= $nave['DESTINO'] ? htmlspecialchars($nave['DESTINO']) : '—' ?></td>
                <td><?= $nave['FECHASALIDA'] ? htmlspecialchars($nave['FECHASALIDA']) : '—' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p id="sinResultados" class="empty-state" style="<?= empty($data['naves']) ? '' : 'display:none;' ?>">
        No se encontraron naves con esos criterios.
    </p>
</div>

<script src="<?= BASE_URL ?>/js/naves.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
