<?php

declare(strict_types=1);

class PaginaControlador
{
    public function inicio(): void
    {
        $seccionSeleccionada = 'Inicio';

        require_once __DIR__ . '/../vista/layout/header.php';
        require_once __DIR__ . '/../vista/inicio.php';
        require_once __DIR__ . '/../vista/layout/footer.php';
    }

    public function unidades(): void
    {
        $seccionSeleccionada = 'Unidades';

        require_once __DIR__ . '/../vista/layout/header.php';
        require_once __DIR__ . '/../vista/unidades.php';
        require_once __DIR__ . '/../vista/layout/footer.php';
    }
}
