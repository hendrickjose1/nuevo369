<?php
class Distribuidor{
    private $ccn;

    public function __construct()
    {
        $this->ccn = Conexion::conectar();
    }

    public function registrar($datos)
    {
        $sql = "INSERT INTO distribuidores (nombre, direccion, telefono, email, estado) VALUES (?, ?, ?, ?, 'A')";
        $stmt = mysqli_prepare($this->ccn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $datos['nombre'], $datos['direccion'], $datos['telefono'], $datos['email']);
        return mysqli_stmt_execute($stmt);
    }

    public function traer($id)
    {
        $sql = "SELECT * FROM distribuidores WHERE id_distribuidor=?";
        $stmt = mysqli_prepare($this->ccn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $ver = mysqli_fetch_object($result);
        return json_encode($ver);
    }

    public function editar($datos)
    {
        $sql = "UPDATE distribuidores SET nombre=?, direccion=?, telefono=?, email=? WHERE id_distribuidor=?";
        $stmt = mysqli_prepare($this->ccn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $datos['nombre'], $datos['direccion'], $datos['telefono'], $datos['email'], $datos['id']);
        return mysqli_stmt_execute($stmt);
    }

    public function eliminar($id)
    {
        $sql = "UPDATE distribuidores SET estado='I' WHERE id_distribuidor=?";
        $stmt = mysqli_prepare($this->ccn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function mostrar()
    {
        $sql = "SELECT * FROM distribuidores WHERE estado='A'";
        $result = mysqli_query($this->ccn,$sql);
        return $result;
    }
}
