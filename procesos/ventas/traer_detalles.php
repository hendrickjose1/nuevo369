<?php
require_once '../../clases/Conexion.php';
require_once '../../clases/Venta.php';

$obj = new Venta();
$result = $obj->traer_detalles($_POST['id_venta']);
?>
<table class="table table-hover table-condensed table-bordered" style="text-align: center;">

    <tr>
        <td>Producto</td>
        <td>Cantidad</td>
        <td>Precio</td>
        <td>Importe</td>
    </tr>
    <?php
    while ($ver = mysqli_fetch_row($result)) :
    ?>
        <tr>
            <td><?php echo $ver[1] ?></td>
            <td><?php echo $ver[0] ?></td>
            <td><?php echo $ver[2] ?></td>
            <td><?php echo $ver[3] ?></td>
        </tr>
    <?php endwhile; ?>
</table>
