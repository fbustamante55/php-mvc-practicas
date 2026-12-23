<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GestorMVC - Aplicación Moderna</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body data-base-url="<?= BASE_URL ?>">
    <?php if(isset($_SESSION['user_id'])): ?>
    <nav class="navbar">
        <div class="nav-brand">GestorMVC</div>
        <div class="nav-menu">
            <a href="<?= BASE_URL ?>/naves/index" class="btn btn-sm btn-secondary">Consulta de Naves</a>
            <a href="<?= BASE_URL ?>/naves/asignar" class="btn btn-sm btn-secondary">Asignar Misión</a>
            <span class="nav-user">Hola, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-danger btn-sm">Cerrar Sesión</a>
        </div>
    </nav>
    <?php endif; ?>
    <div class="container">
