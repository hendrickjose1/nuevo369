<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Vendedor.php';

$datos = [
    'nombre' => $_POST['txtnom'],
    'direccion' => $_POST['txtdir'],
    'telefono' => $_POST['txttel'],
    'email' => $_POST['txtema'],
    'comision' => $_POST['txtcom'],
    'id' => $_POST['id_vendedor']
];

$obj = new Vendedor();
echo $obj->editar($datos);
