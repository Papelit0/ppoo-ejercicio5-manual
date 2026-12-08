<?php

namespace Model;

class Administrativo extends Persona
{
    private string $cargo;

    public function __construct(string $nombre, string $documento, string $correo, string $cargo)
    {
        parent::__construct($nombre, $documento, $correo);
        $this->cargo = $cargo;
    }

    public function gestionarProceso(string $proceso)
    {
        return $this->nombre . " (" . $this->cargo . ") gestionó: " . $proceso;
    }

    public function mostrarInfo()
    {
        return "Administrativo: " . $this->nombre . " | Cargo: " . $this->cargo . " | Doc: " . $this->documento . " | Correo: " . $this->correo;
    }
}
