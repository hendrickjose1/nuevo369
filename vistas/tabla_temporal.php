<?php
session_start();
?>
<h4>Hacer venta</h4>
<table class="table table-bordered table-hover table-condensed" style="text-align: center;">
    <caption>
        <span class="btn btn-success" onclick="crearVenta()"> Generar venta
            <span class="glyphicon glyphicon-usd"></span>
        </span>
    </caption>
    <tr>
        <td>Nombre</td>
        <td>Precio</td>
        <td>Cantidad</td>
        <td>Quitar</td>
    </tr>
    <?php
    $total = 0; //total de productos
    if (isset($_SESSION['tablaComprasTemp'])) :
        $i = 0;
        foreach (@$_SESSION['tablaComprasTemp'] as $key) {
            $d = explode("||", @$key);
    ?>
    <tr>
        <td><?php echo $d[1] ?></td>
        <td><?php echo $d[2] ?></td>
        <td><?php echo $d[3] ?></td>
        <td>
            <span class="btn btn-danger btn-xs" onclick="quitarp('<?php echo $i; ?>')">
                <span class="glyphicon glyphicon-remove"></span>
            </span>
        </td>
    </tr>
    <?php
            $total = $total + $d[2] * $d[3];
            $i++;
        }
    endif;
    ?>
    <tr>
        <td colspan="3">Total de venta: <?php echo "S/." . $total; ?></td>
    </tr>
</table>
