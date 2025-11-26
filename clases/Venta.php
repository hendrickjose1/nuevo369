<?php
date_default_timezone_set("America/Lima");
class Venta{
    private $ccn;

    public function __construct()
    {
        $this->ccn = Conexion::conectar();
    }
            public function save($clientee,$total,$tipo,$numero,$vendedor_id,$distribuidor_id)
        {
			$cliente = $clientee;
            $fecha = date('Y-m-d');
			$sql = "INSERT INTO ventas(cliente,fecha,estado,total,tipo,numero,vendedor_id,distribuidor_id) values(?,?,?,?,?,?,?,?)";
            $stmt = mysqli_prepare($this->ccn, $sql);
            $estado = 'activo';
            mysqli_stmt_bind_param($stmt, "sssdssii", $cliente, $fecha, $estado, $total, $tipo, $numero, $vendedor_id, $distribuidor_id);
			$result = mysqli_stmt_execute($stmt);

            if ($result) {
                return mysqli_insert_id($this->ccn);
            }
            return false;
        }
            public function save_detalle($id_venta)
        {
            if(isset($_SESSION['tablaComprasTemp']))
            {
            $datos = $_SESSION['tablaComprasTemp'];
            $r=0;
            for($i=0;$i < count($datos);$i++)
            {
                $d = explode("||",$datos[$i]);
                $sql = "INSERT into detalle_ventas(id_ventas,id_productos,cantidad,precio,importe)
                values(?,?,?,?,?)";
                $stmt = mysqli_prepare($this->ccn, $sql);
                $importe = $d[2] * $d[3];
                mysqli_stmt_bind_param($stmt, "iiidd", $id_venta, $d[0], $d[3], $d[2], $importe);
                $this->baja_stock($d[3],$d[0]);
                $r = $r + $result = mysqli_stmt_execute($stmt);

            }
            return $r;
            }
                else{
                return "not";
            }

        }
            public function baja_stock($stock,$id)
            {
            $sql = "CALL baja_stock(?,?)";
            $stmt = mysqli_prepare($this->ccn, $sql);
            mysqli_stmt_bind_param($stmt, "ii", $stock, $id);
            $result= mysqli_stmt_execute($stmt);
            return $result;
            }
    public function mostrar()
    {
			$sql = "select * from ventas where estado = 'activo'";
			$result = mysqli_query($this->ccn,$sql);
            return $result;
    }
    public function mostrar_porid($id)
    {
			$sql = "select id_venta,cliente,fecha,total,tipo,numero from ventas where id_venta = ?";
            $stmt = mysqli_prepare($this->ccn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $ver = mysqli_fetch_row($result);
            $datos = array(
               "id_venta" =>$ver[0],
               "cliente" =>$ver[1],
               "fecha" =>$ver[2],
               "total" =>$ver[3],
               "tipo" =>$ver[4],
               "numero" =>$ver[5]
             );
            return $datos;
    }
    public function traer_detalles($id)
    {
			$sql = "select de.cantidad,p.nombre,de.precio,de.importe from detalle_ventas as de
            inner join productos as p on p.id_producto=de.id_productos where de.id_ventas = ?";
            $stmt = mysqli_prepare($this->ccn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);
            return $result;
    }
    public function marcar_venta($id)
    {
			$sql = "update ventas set estado = 'vista' where id_venta = ?";
            $stmt = mysqli_prepare($this->ccn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
			$result = mysqli_stmt_execute($stmt);
            return $result;
    }
            public function consultar_venta($f1,$f2)
    {
            $sql = "SELECT * FROM ventas WHERE fecha BETWEEN ? AND ?";
            $stmt = mysqli_prepare($this->ccn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $f1, $f2);
            mysqli_stmt_execute($stmt);
            $result= mysqli_stmt_get_result($stmt);

              return $result;
    }

    public function consultar_venta_vendedor($f1,$f2,$vendedor)
    {
            if($vendedor == 'todos')
            {
                $sql = "SELECT v.*,ve.nombre as vendedor FROM ventas v inner join vendedores ve on v.vendedor_id = ve.id_vendedor WHERE v.fecha BETWEEN ? AND ?";
                $stmt = mysqli_prepare($this->ccn, $sql);
                mysqli_stmt_bind_param($stmt, "ss", $f1, $f2);
            }
            else
            {
                $sql = "SELECT v.*,ve.nombre as vendedor FROM ventas v inner join vendedores ve on v.vendedor_id = ve.id_vendedor WHERE v.fecha BETWEEN ? AND ? AND v.vendedor_id = ?";
                $stmt = mysqli_prepare($this->ccn, $sql);
                mysqli_stmt_bind_param($stmt, "ssi", $f1, $f2, $vendedor);
            }

            mysqli_stmt_execute($stmt);
            $result= mysqli_stmt_get_result($stmt);

              return $result;
    }

    public function consultar_venta_distribuidor($f1,$f2,$distribuidor)
    {
            if($distribuidor == 'todos')
            {
                $sql = "SELECT v.*,d.nombre as distribuidor FROM ventas v inner join distribuidores d on v.distribuidor_id = d.id_distribuidor WHERE v.fecha BETWEEN ? AND ?";
                $stmt = mysqli_prepare($this->ccn, $sql);
                mysqli_stmt_bind_param($stmt, "ss", $f1, $f2);
            }
            else
            {
                $sql = "SELECT v.*,d.nombre as distribuidor FROM ventas v inner join distribuidores d on v.distribuidor_id = d.id_distribuidor WHERE v.fecha BETWEEN ? AND ? AND v.distribuidor_id = ?";
                $stmt = mysqli_prepare($this->ccn, $sql);
                mysqli_stmt_bind_param($stmt, "ssi", $f1, $f2, $distribuidor);
            }

            mysqli_stmt_execute($stmt);
            $result= mysqli_stmt_get_result($stmt);

              return $result;
    }
}
