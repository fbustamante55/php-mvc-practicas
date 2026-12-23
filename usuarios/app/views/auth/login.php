<?php require_once '../app/views/layouts/header.php'; ?>

<div class="login-wrapper">
    <div class="glass-card login-card">
        <h2 class="text-center mb-4">Iniciar Sesión</h2>
        <?php if(isset($data['error'])): ?>
            <div class="alert alert-danger"><?= $data['error'] ?></div>
        <?php endif; ?>
        
        <form action="<?= BASE_URL ?>/auth/login" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required placeholder="admin@example.com">
            </div>
            <div class="form-group mt-3">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required placeholder="admin123">
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-4">Ingresar al Sistema</button>
        </form>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
