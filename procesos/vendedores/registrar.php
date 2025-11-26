<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Vendedor.php';

$datos = [
    'nombre' => $_POST['txtnombre'],
    'direccion' => $_POST['txtdireccion'],
    'telefono' => $_POST['txttelefono'],
    'email' => $_POST['txtemail'],
    'comision' => $_POST['txtcomision'],
    'password' => $_POST['txtpassword']
];

$obj = new Vendedor();
echo $obj->registrar($datos);
