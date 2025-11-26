<?php
class Comision{
    private $ccn;

    public function __construct()
    {
        $this->ccn = Conexion::conectar();
    }

    public function calcular_comisiones($f1,$f2)
    {
        $sql = "SELECT
                    v.nombre as vendedor,
                    SUM(ve.total) as total_ventas,
                    v.comision_porcentaje,
                    (SUM(ve.total) * v.comision_porcentaje / 100) as total_comision
                FROM ventas ve
                INNER JOIN vendedores v ON ve.vendedor_id = v.id_vendedor
                WHERE ve.fecha BETWEEN ? AND ?
                GROUP BY v.id_vendedor";
        $stmt = mysqli_prepare($this->ccn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $f1, $f2);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return $result;
    }
}
