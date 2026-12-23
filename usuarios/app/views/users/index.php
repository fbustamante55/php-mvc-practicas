<?php require_once '../app/views/layouts/header.php'; ?>
<div class="page-header mt-4">
    <h2>Gestión de Usuarios</h2>
    <button class="btn btn-primary" id="btnNuevoUsuario">Nuevo Usuario</button>
</div>
<div class="glass-card p-0 mt-3">
    <div id="tableLoader" class="loader-container">
        <div class="spinner"></div>
    </div>
    <table class="table hidden" id="usersTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Fecha de Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="usersTbody">
            <!-- Los datos se cargarán aquí por JS -->
        </tbody>
    </table>
</div>

<!-- Modal para Nuevo/Editar Usuario -->
<div class="modal-overlay" id="userModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Nuevo Usuario</h3>
            <button class="modal-close" id="closeModal">&times;</button>
        </div>
        <form id="userForm">
            <input type="hidden" id="userId" name="id">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" id="userName" name="name" class="form-control" required placeholder="Ej: Juan Pérez">
            </div>
            <div class="form-group mt-3">
                <label>Email</label>
                <input type="email" id="userEmail" name="email" class="form-control" required placeholder="juan@ejemplo.com">
            </div>
            <div class="form-group mt-3">
                <label>Contraseña</label>
                <input type="password" id="userPassword" name="password" class="form-control" placeholder="Dejar en blanco para no cambiar (solo edición)">
                <small class="text-muted" id="passwordHelp" style="display: none;">Dejar en blanco para mantener la contraseña actual.</small>
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-4" id="btnSave">Guardar Usuario</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const BASE_URL = "<?= BASE_URL ?>";
    const CURRENT_USER_ID = <?= (int) $_SESSION['user_id'] ?>;
</script>
<script src="<?= BASE_URL ?>/js/users.js"></script>
<?php require_once '../app/views/layouts/footer.php'; ?>
