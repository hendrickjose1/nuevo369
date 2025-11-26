<?php
require 'header.php';

if(isset($_SESSION['usuario']))
{



?>



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Registrar Vendedor</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <label>Nombre</label>
                <input type="text" class="form-control" id="txtnombre" name="txtnombre">
            </div>
            <div class="col-md-12">
                <label>Dirección</label>
                <input type="text" class="form-control" id="txtdireccion" name="txtdireccion">
            </div>
            <div class="col-md-12">
                <label>Teléfono</label>
                <input type="text" class="form-control" id="txttelefono" name="txttelefono">
            </div>
            <div class="col-md-12">
                <label>Email</label>
                <input type="email" class="form-control" id="txtemail" name="txtemail">
            </div>
            <div class="col-md-12">
                <label>Contraseña</label>
                <input type="password" class="form-control" id="txtpassword" name="txtpassword">
            </div>
            <div class="col-md-12">
                <label>Porcentaje de Comisión</label>
                <input type="number" class="form-control" id="txtcomision" name="txtcomision">
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="btnregistrar">Guardar</button>
      </div>
    </div>
  </div>
</div>




<!-- Modal -->
<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar Vendedor</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <label>Nombre</label>
                <input type="text" class="form-control" id="txtnombree" name="txtnombree">
            </div>
            <div class="col-md-12">
                <label>Dirección</label>
                <input type="text" class="form-control" id="txtdireccione" name="txtdireccione">
            </div>
            <div class="col-md-12">
                <label>Teléfono</label>
                <input type="text" class="form-control" id="txttelefonoe" name="txttelefonoe">
            </div>
            <div class="col-md-12">
                <label>Email</label>
                <input type="email" class="form-control" id="txtemaile" name="txtemaile">
            </div>
            <div class="col-md-12">
                <label>Porcentaje de Comisión</label>
                <input type="number" class="form-control" id="txtcomisione" name="txtcomisione">
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" id="btneditar" class="btn btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>



    <div class="content-page">

    <!-- Start content -->
    <div class="content">

        <div class="container-fluid">

                    <div class="row">
                                <div class="col-xl-12">
                                        <div class="breadcrumb-holder">
                                                <h1 class="main-title float-left">Vendedores</h1>
                                                 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button type="button"  class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                                                 Registrar
                                                </button>
                                                <div class="clearfix">

                                                </div>
                                        </div>
                                </div>
                    </div>
                    <!-- end row -->
                    <div class="row">
                       <!-- Button trigger modal -->

                        <div class="col-lg-12">
                        <table  id="myTable" class="table">
                            <thead>
                                <tr>
                                    <td>#</td>
                                    <td>Nombre</td>
                                    <td>Dirección</td>
                                    <td>Teléfono</td>
                                    <td>Email</td>
                                    <td>Comisión (%)</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </thead>
                            <tbody>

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

    var table = $('#myTable').DataTable({
        "ajax":{
            "url":"../procesos/vendedores/mostrar.php",
            "type":"GET"
        },
        "columns":[
            {
                "data":"id_vendedor"
            },
            {

                "data":"nombre"
            },
            {

                "data":"direccion"
            },
            {

                "data":"telefono"
            },
            {

                "data":"email"
            },
            {

                "data":"comision_porcentaje"
            },
            {
                sTitle: "Eliminar",
                mDataProp: "id_vendedor",
                sWidth: '7%',
                orderable: false,
                render: function(data) {
                    acciones = `<button id="` + data + `" value="Eliminar"  type="button" class="fa fa-times btn btn-danger accionesTabla" >

                                </button>`;
                    return acciones
                }
            },
            {
                sTitle: "Editar",
                mDataProp: "id_vendedor",
                sWidth: '7%',
                orderable: false,
                render: function(data) {
                    acciones = `<button id="` + data + `" value="Traer" class="fa fa-pencil-square-o btn btn-primary accionesTabla" data-toggle="modal" data-target="#exampleModal2" type="button"  >

                                </button>`;
                    return acciones
                }
            }
        ],
        responsive:true,
                "ordering": false


    });

$(document).on('click', '.accionesTabla', function() {
    var id = this.id;
    var val = this.value;

    switch (val) {
        case "Traer":
                    $.ajax({
                        method : "GET",
                        url : "../procesos/vendedores/traer.php",
                        data:'id_vendedor='+id
                    }).done(function(msg) {
                        var dato=JSON.parse(msg);

				        $('#txtnombree').val(dato['nombre']);
                        $('#txtdireccione').val(dato['direccion']);
                        $('#txttelefonoe').val(dato['telefono']);
                        $('#txtemaile').val(dato['email']);
                        $('#txtcomisione').val(dato['comision_porcentaje']);

                        $('#btneditar').unbind().click(function(){

                            noma = $("#txtnombree").val();
                            dira = $("#txtdireccione").val();
                            tela = $("#txttelefonoe").val();
                            emaa = $("#txtemaile").val();
                            coma = $("#txtcomisione").val();

                            if(noma.length != 0)
                                {
                             oka = {
						                "txtnom" : noma,
                                        "txtdir" : dira,
                                        "txttel" : tela,
                                        "txtema" : emaa,
                                        "txtcom" : coma,
                                        "id_vendedor" : id
                                };
                            $.ajax({
                                method : "POST",
                                url : "../procesos/vendedores/editar.php",
                                data : oka
                                }).done(function(msg) {
                                alertify.success("Vendedor Editado Correctamente!");
                                table.ajax.reload();
                                });

                                }
                            else{
                                alertify.error("Complete los datos");
                            }

                        });
                    });
            break;
        case "Eliminar":

            alertify.confirm('Vendedor', '¿Esta seguro que desea eliminar este vendedor?', function()
                {
                        $.ajax({
                                type:"POST",
                                url : "../procesos/vendedores/eliminar.php",
                                data : "id="+id
                            }).done(function(msg) {
                                alertify.success("Vendedor Eliminado Correctamente");
                                table.ajax.reload();
                            });
                }
                , function(){

                });




                    break;
        default:
            alert("No existe el valor");
            break;
    }
    });



    $('#btnregistrar').click(function(){
       nom = $('#txtnombre').val();
       dir = $('#txtdireccion').val();
       tel = $('#txttelefono').val();
       ema = $('#txtemail').val();
       com = $('#txtcomision').val();
       pass = $('#txtpassword').val();

        if(nom.length != 0 )
            {
            $.ajax({
               type:'post',
                url:'../procesos/vendedores/registrar.php',
                data:'txtnombre='+nom+'&txtdireccion='+dir+'&txttelefono='+tel+'&txtemail='+ema+'&txtcomision='+com+'&txtpassword='+pass,
                success:function(r)
                {

                    if(r==1)
                        {
                            alertify.success("Vendedor Registrado Correcamente");
                            table.ajax.reload();
                        }
                    else if(r==0)
                        {
                            alertify.error("No se pudo registrar");
                        }
                    else
                        {
                            alert(r);
                        }
                }
            });
            }
        else{
            alertify.error("Complete los datos");
        }
    });
});
</script>
