<?php

namespace Model;

class Docente extends Persona
{
    public function registrarNota(Curso $curso, Estudiante $estudiante, float $nota)
    {
        $curso->agregarNota($estudiante, $nota);
    }

    public function mostrarInfo()
    {
        return "Docente: " . $this->nombre . " | Doc: " . $this->documento . " | Correo: " . $this->correo;
    }
}
