<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Vendedor.php';

$id = $_POST['id'];

$obj = new Vendedor();
echo $obj->eliminar($id);

?>