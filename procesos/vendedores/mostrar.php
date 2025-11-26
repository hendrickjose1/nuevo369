<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Vendedor.php';
$obj = new Vendedor();
$resultado = $obj->mostrar();

$datos = array();

while($fila = mysqli_fetch_object($resultado))
{
    $datos[] = $fila;
}

echo json_encode($datos);

?>