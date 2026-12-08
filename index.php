<?php

use Controller\PlataformaController;
use View\VistaPlataforma;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . ".php";
    $path = 'src/' . $path;
    require $path;
});

$vista = new VistaPlataforma();
$controller = new PlataformaController($vista);

echo $controller->mostrarPlataforma();
