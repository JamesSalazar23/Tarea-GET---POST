<?php

declare(strict_types=1);

require_once __DIR__ . '/controlador/PaginaControlador.php';
require_once __DIR__ . '/controlador/ContactoControlador.php';

$accion = $_GET['accion'] ?? 'inicio';

$paginaControlador = new PaginaControlador();
$contactoControlador = new ContactoControlador();

switch ($accion) {
    case 'inicio':
        $paginaControlador->inicio();
        break;

    case 'unidades':
        $paginaControlador->unidades();
        break;

    case 'contacto':
        $contactoControlador->index();
        break;

    default:
        $paginaControlador->inicio();
        break;
}
