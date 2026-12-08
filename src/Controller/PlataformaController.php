<?php

namespace Controller;

use Model\Administrativo;
use Model\Curso;
use Model\Docente;
use Model\Estudiante;
use View\VistaPlataforma;

class PlataformaController
{
    private VistaPlataforma $vista;

    public function __construct(VistaPlataforma $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarPlataforma()
    {
        $estudiantes = [
            new Estudiante("Daniel S.", "1001234567", "dana@gmail.com"),
            new Estudiante("Camila T.", "10098A6543", "cama@gmail.com"),
            new Estudiante("Alfonso O.", "1023456789", "lucia_sin_arroba")
        ];

        $docentes = [
            new Docente("Pedro Sánchez", "80123456", "pedro@titi.edu"),
            new Docente("Marta López", "52987654", "marta@titi.edu")
        ];

        $administrativos = [
            new Administrativo("Laura Méndez", "41654321", "laura@titi.edu", "Coordinadora")
        ];
        $curso1 = new Curso("Programación C#");
        $curso1->asignarDocente($docentes[0]);

        $curso2 = new Curso("Bases de Datos");
        $curso2->asignarDocente($docentes[1]);

        $estudiantes[0]->inscribirseCurso($curso1);
        $estudiantes[1]->inscribirseCurso($curso1);
        $estudiantes[2]->inscribirseCurso($curso2);

        $docentes[0]->registrarNota($curso1, $estudiantes[0], 4.5);
        $docentes[0]->registrarNota($curso1, $estudiantes[0], 4.0);
        $docentes[0]->registrarNota($curso1, $estudiantes[0], 5.0);

        $docentes[0]->registrarNota($curso1, $estudiantes[1], 3.5);
        $docentes[0]->registrarNota($curso1, $estudiantes[1], 3.0);
        $docentes[0]->registrarNota($curso1, $estudiantes[1], 4.0);

        $docentes[1]->registrarNota($curso2, $estudiantes[2], 4.8);
        $docentes[1]->registrarNota($curso2, $estudiantes[2], 4.2);
        $docentes[1]->registrarNota($curso2, $estudiantes[2], 4.5);

        $cursos = [$curso1, $curso2];

        $resultado = "";
        $resultado .= $this->vista->mostrarLista($estudiantes);
        $resultado .= $this->vista->mostrarLista($docentes);
        $resultado .= $this->vista->mostrarLista($administrativos);
        $resultado .= $this->vista->mostrarLista($cursos);
        $resultado .= $this->vista->mostrarTotal();

        return $resultado;
    }
}
