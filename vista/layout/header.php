<?php
$accionActual = $_GET['accion'] ?? 'inicio';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Alumnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSS/styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php?accion=inicio">Sistema de Alumnos</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContenido">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContenido">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $accionActual === 'inicio' ? 'active' : '' ?>" href="index.php?accion=inicio">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $accionActual === 'unidades' ? 'active' : '' ?>" href="index.php?accion=unidades">Unidades</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $accionActual === 'contacto' ? 'active' : '' ?>" href="index.php?accion=contacto">Contacto</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php
function e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
?>

<main class="container py-5">
    <?php if (isset($seccionSeleccionada)): ?>
        <div class="alert alert-info">
            Se ha seleccionado la sección: <strong><?= e($seccionSeleccionada) ?></strong>
        </div>
    <?php endif; ?>
