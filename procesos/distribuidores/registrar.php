<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Distribuidor.php';

$datos = [
    'nombre' => $_POST['txtnombre'],
    'direccion' => $_POST['txtdireccion'],
    'telefono' => $_POST['txttelefono'],
    'email' => $_POST['txtemail']
];

$obj = new Distribuidor();
echo $obj->registrar($datos);
