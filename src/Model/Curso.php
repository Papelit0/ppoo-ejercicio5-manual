<?php

namespace Model;

class Curso
{
    private string $nombre;
    private $docente;
    private array $estudiantes = [];
    private array $notas = [];

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function asignarDocente(Docente $docente)
    {
        $this->docente = $docente;
    }

    public function getDocente()
    {
        return $this->docente;
    }

    public function agregarEstudiante(Estudiante $estudiante)
    {
        $this->estudiantes[] = $estudiante;
        $this->notas[$estudiante->getDocumento()] = [];
    }

    public function getEstudiantes()
    {
        return $this->estudiantes;
    }

    public function agregarNota(Estudiante $estudiante, float $nota)
    {
        $doc = $estudiante->getDocumento();
        $this->notas[$doc][] = $nota;
    }

    public function calcularPromedio(Estudiante $estudiante)
    {
        $doc = $estudiante->getDocumento();
        $listaNotas = $this->notas[$doc];
        $cantidad = count($listaNotas);

        if ($cantidad === 0) {
            return 0;
        }

        $suma = 0;
        foreach ($listaNotas as $nota) {
            $suma += $nota;
        }

        return $suma / $cantidad;
    }

    public function mostrarInfo()
    {
        $resultado = "Curso: " . $this->nombre . " | Docente: " . $this->docente->getNombre() . "<br>";
        foreach ($this->estudiantes as $est) {
            $resultado .= "- " . $est->getNombre() . " | Promedio: " . $this->calcularPromedio($est) . "<br>";
        }
        return $resultado;
    }
}
