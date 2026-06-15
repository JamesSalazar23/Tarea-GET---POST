<?php

declare(strict_types=1);

class ContactoModelo
{
    private string $nombre;
    private string $correo;

    public function __construct(string $nombre, string $correo)
    {
        $this->nombre = trim($nombre);
        $this->correo = trim($correo);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getCorreo(): string
    {
        return $this->correo;
    }
}
