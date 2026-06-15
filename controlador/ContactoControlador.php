<?php

declare(strict_types=1);

require_once __DIR__ . '/../modelo/ContactoModelo.php';

class ContactoControlador
{
    public function index(): void
    {
        $seccionSeleccionada = 'Contacto';
        $contacto = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contacto = new ContactoModelo(
                $_POST['nombre'] ?? '',
                $_POST['correo'] ?? ''
            );
        }

        require_once __DIR__ . '/../vista/layout/header.php';
        require_once __DIR__ . '/../vista/contacto.php';
        require_once __DIR__ . '/../vista/layout/footer.php';
    }
}
