<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Distribuidor.php';

$id = $_GET['id_distribuidor'];

$obj = new Distribuidor();
echo $obj->traer($id);

?>