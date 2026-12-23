<?php require_once '../app/views/layouts/header.php'; ?>

<div class="page-header">
    <h2>Asignación de Misión</h2>
    <a href="<?= BASE_URL ?>/naves/index" class="btn btn-secondary">Volver a Consulta</a>
</div>

<div id="mensajeAsignar" class="alert" style="display:none;"></div>

<div class="glass-card mt-4 max-w-md mx-auto">
    <?php if (empty($data['naves'])): ?>
        <p>No hay naves disponibles actualmente para asignar una misión.</p>
    <?php else: ?>
    <form id="formAsignar" novalidate>
        <div class="form-group mb-3">
            <label for="idNave">Nave</label>
            <select id="idNave" name="idNave" class="form-control" required>
                <option value="">Seleccione una nave</option>
                <?php foreach ($data['naves'] as $nave): ?>
                <option value="<?= (int) $nave['IDNAVE'] ?>">
                    <?= htmlspecialchars($nave['NOMBRENAVE']) ?> (<?= htmlspecialchars($nave['MODELO']) ?>, cap. <?= (int) $nave['CAPACIDAD'] ?>)
                </option>
                <?php endforeach; ?>
            </select>
            <small class="field-error" data-error-for="idNave"></small>
        </div>
        <div class="form-group mb-3">
            <label for="piloto">Piloto</label>
            <input type="text" id="piloto" name="piloto" class="form-control" maxlength="50" required placeholder="Nombre del piloto">
            <small class="field-error" data-error-for="piloto"></small>
        </div>
        <div class="form-group mb-3">
            <label for="destino">Destino</label>
            <input type="text" id="destino" name="destino" class="form-control" maxlength="50" required placeholder="Ej: Estación Andrómeda">
            <small class="field-error" data-error-for="destino"></small>
        </div>
        <div class="form-group mb-4">
            <label>Fecha actual del sistema</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['fecha']) ?>" disabled>
        </div>
        <div class="d-flex justify-content-between">
            <a href="<?= BASE_URL ?>/naves/index" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary" id="btnAsignar">Asignar Misión</button>
        </div>
    </form>
    <?php endif; ?>
</div>

<script src="<?= BASE_URL ?>/js/asignar.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
