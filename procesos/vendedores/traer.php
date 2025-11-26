<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Vendedor.php';

$id = $_GET['id_vendedor'];

$obj = new Vendedor();
echo $obj->traer($id);

?>