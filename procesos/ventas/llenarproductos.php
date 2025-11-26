<?php
	require_once "../../clases/Conexion.php";
	$conexion=Conexion::conectar();

	$id=$_POST['idproducto'];

	$sql="SELECT precio_venta,stock from productos where id_producto=?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);

	$ver=mysqli_fetch_row($result);

	$datos=array(
			'precio_venta' => $ver[0],
			'stock' => $ver[1]
				);
	echo json_encode($datos);
 ?>
