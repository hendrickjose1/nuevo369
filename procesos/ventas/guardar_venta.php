<?php
session_start();
require_once "../../clases/Conexion.php";
require_once "../../clases/Venta.php";
$obj = new Venta();

$nombre = $_POST['txtcliente'];
$tipo = $_POST['txttipo'];
$numero = $_POST['txtnumero'];
$distribuidor = $_POST['txtdistribuidor'];
$vendedor = $_POST['txtvendedor'];

if($tipo=="orden")
{
    $tipo = "orden de compra";
}
$total = $_POST['txttotal'];

if(empty($nombre))
{
  echo "v";

}
else {
    if(isset($_SESSION['tablaComprasTemp']))
    {


    if(count(@$_SESSION['tablaComprasTemp']) == 0)
    {
        echo "tablav";
    }
        else {

        try{

            if ($_SESSION['datos']->tipo == 'admin') {
                $vendedor_id = $vendedor;
            } else if (isset($_SESSION['datos']->id_vendedor)) {
                $vendedor_id = $_SESSION['datos']->id_vendedor;
            } else {

                throw new Exception("No se pudo determinar el ID del vendedor para esta venta.");
            }

            $id_venta = $obj->save($nombre,$total,$tipo,$numero,$vendedor_id,$distribuidor);
            if ($id_venta) {
                $obj->save_detalle($id_venta);
                echo "ok";
                unset($_SESSION['tablaComprasTemp']);
            } else {
                throw new Exception("Error al guardar la venta.");
            }

        }catch(Exception $ex){

            echo "Error al guardar la venta: " . $ex->getMessage();
        }
      }
    }
    else
    {
        echo "tablav";
    }

}
