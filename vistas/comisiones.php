<?php
require 'header.php';

if(isset($_SESSION['usuario']))
{



?>

    <div class="content-page">

    <!-- Start content -->
    <div class="content">

        <div class="container-fluid">

                    <div class="row">
                                <div class="col-xl-12">
                                        <div class="breadcrumb-holder">
                                                <h1 class="main-title float-left">Cálculo de Comisiones</h1>
                                                <div class="clearfix">

                                                </div>
                                        </div>
                                </div>
                    </div>
                    <!-- end row -->
                    <form action="comisiones.php" method="post">
                    <div class="row">
                       <div class="col-lg-1"></div>
                        <div class="col-lg-4">
                            <label>Fecha de Inicio</label>
                            <input type="date"  class="form-control" name="txtfecha1" required/>
                        </div>
                        <div class="col-lg-4">
                            <label>Fecha de Fin</label>
                            <input type="date" class="form-control" name="txtfecha2" required/>
                        </div>
                        <div class="col-lg-3">
                            <label>´</label>
                            <input type="submit" value="Calcular" class="btn btn-primary form-control">
                        </div>
                    </div>
                    <hr>
                    </form>
                    <div class="row">
                       <!-- Button trigger modal -->




                        <div class="col-lg-12">


<?php
if(isset($_POST['txtfecha1']) and isset($_POST['txtfecha2']))
{
        require_once '../clases/Conexion.php';
        require_once '../clases/Comision.php';
        $obj = new Comision();
        $result = $obj->calcular_comisiones($_POST['txtfecha1'],$_POST['txtfecha2']);
?>

   <table id="dtcomisiones" class="table table-bordered table-hover table-condensed">
                    <thead>
                        <tr>
                            <td>Vendedor</td>
                            <td>Total Ventas</td>
                            <td>Comisión (%)</td>
                            <td>Total Comisión</td>
                        </tr>
                    </thead>
                    <tbody>
<?php
	while($fila=mysqli_fetch_row($result))
	{
 ?>

    <tr>
		<td><?php echo $fila[0] ?></td>
		<td>S/ <?php echo number_format($fila[1],2) ?></td>
		<td><?php echo $fila[2] ?> %</td>
		<td>S/ <?php echo number_format($fila[3],2) ?></td>
	</tr>
	<?php
}
                        }
                        else{
                        }?>

                    </tbody>
</table>
                        </div>

                    </div>



        </div>
        <!-- END container-fluid -->

    </div>
    <!-- END content -->

</div>
<!-- END content-page -->



<?php
require 'footer.php';
}
else {
	header("location:../index.php");
}

?>


<script>

$(document).ready(function(){
$('#dtcomisiones').dataTable({
        "ordering": false,
        "info":     false
});
});



</script>
