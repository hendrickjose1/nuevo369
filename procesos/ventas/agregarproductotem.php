<?php
	session_start();
	$idproducto=$_POST['idproducto'];
	$cantidad=$_POST['cantidad'];

	require_once "../../clases/Conexion.php";
	$conexion=Conexion::conectar();

	$sql="SELECT nombre,precio_venta from productos where id_producto=?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idproducto);
    mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);

	$ver=mysqli_fetch_row($result);


	$articulo=$idproducto."||".
				$ver[0]."||".
				$ver[1]."||".
				$cantidad;

	$_SESSION['tablaComprasTemp'][]=$articulo;

	echo 1;
 ?>
