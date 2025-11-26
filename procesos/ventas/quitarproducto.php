<?php
	session_start();
	$index=$_POST['ind'];
	unset($_SESSION['tablaComprasTemp'][$index]);
	$datos=$_SESSION['tablaComprasTemp'];
	unset($_SESSION['tablaComprasTemp']);
	$i=0;
	foreach ($datos as $key => $value) {
		$_SESSION['tablaComprasTemp'][$i]=$value;
		$i++;
	}
 ?>
