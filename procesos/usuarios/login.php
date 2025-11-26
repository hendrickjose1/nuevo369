<?php
session_start();
require_once '../../clases/Usuario.php';
require_once '../../clases/Conexion.php';
$datos = [
    'usuario' => $_POST['inputEmail'],
    'password' => $_POST['inputPassword']
];
$obj = new Usuario();
echo $obj->login($datos);
