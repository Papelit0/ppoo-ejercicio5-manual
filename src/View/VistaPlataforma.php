<?php

namespace View;

use Model\Persona;

class VistaPlataforma
{
    public function mostrarLista(array $listas)
    {
        $resultado = "";

        foreach ($listas as $lista) {
            $resultado .= $lista->mostrarInfo() . "<br>";
        }

        return $resultado . "<br>";
    }

    public function mostrarTotal()
    {
        return "Total de personas registradas: " . Persona::getTotalPersonas() . "<br>";
    }
}
