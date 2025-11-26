<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Distribuidor.php';

$datos = [
    'nombre' => $_POST['txtnom'],
    'direccion' => $_POST['txtdir'],
    'telefono' => $_POST['txttel'],
    'email' => $_POST['txtema'],
    'id' => $_POST['id_distribuidor']
];

$obj = new Distribuidor();
echo $obj->editar($datos);
