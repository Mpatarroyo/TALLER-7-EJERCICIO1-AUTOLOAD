<?php

require __DIR__ . "/vendor/autoload.php";
use Views\VistaCita;
use Controllers\UsuarioController;


$vista = new VistaCita();
$controller = new UsuarioController($vista);

$controller->informacion();