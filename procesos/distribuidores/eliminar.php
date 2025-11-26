<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Distribuidor.php';

$id = $_POST['id'];

$obj = new Distribuidor();
echo $obj->eliminar($id);

?>