<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Distribuidor.php';
$obj = new Distribuidor();
$resultado = $obj->mostrar();

$datos = array();

while($fila = mysqli_fetch_object($resultado))
{
    $datos[] = $fila;
}

echo json_encode($datos);

?>