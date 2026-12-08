<?php

namespace Model;

class Estudiante extends Persona
{
    public function inscribirseCurso(Curso $curso)
    {
        $curso->agregarEstudiante($this);
    }

    public function mostrarInfo()
    {
        return "Estudiante: " . $this->nombre . " | Doc: " . $this->documento . " | Correo: " . $this->correo;
    }
}
