<?php
class Vendedor{
    private $ccn;

    public function __construct()
    {
        $this->ccn = Conexion::conectar();
    }

    public function registrar($datos)
    {
        // Crear el usuario
        $sql_usuario = "INSERT INTO usuarios (usuario, clave, tipo, estado) VALUES (?, ?, 'vendedor', 'A')";
        $stmt_usuario = mysqli_prepare($this->ccn, $sql_usuario);
        $password = password_hash($datos['password'], PASSWORD_DEFAULT);
        mysqli_stmt_bind_param($stmt_usuario, "ss", $datos['email'], $password);
        $result_usuario = mysqli_stmt_execute($stmt_usuario);

        if ($result_usuario) {
            $id_usuario = mysqli_insert_id($this->ccn);

            // Crear el vendedor
            $sql_vendedor = "INSERT INTO vendedores (nombre, direccion, telefono, email, comision_porcentaje, usuario_id, estado) VALUES (?, ?, ?, ?, ?, ?, 'A')";
            $stmt_vendedor = mysqli_prepare($this->ccn, $sql_vendedor);
            mysqli_stmt_bind_param($stmt_vendedor, "ssssdi", $datos['nombre'], $datos['direccion'], $datos['telefono'], $datos['email'], $datos['comision'], $id_usuario);
            return mysqli_stmt_execute($stmt_vendedor);
        }

        return false;
    }

    public function traer($id)
    {
        $sql = "SELECT * FROM vendedores WHERE id_vendedor=?";
        $stmt = mysqli_prepare($this->ccn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $ver = mysqli_fetch_object($result);
        return json_encode($ver);
    }

    public function editar($datos)
    {
        $sql = "UPDATE vendedores SET nombre=?, direccion=?, telefono=?, email=?, comision_porcentaje=? WHERE id_vendedor=?";
        $stmt = mysqli_prepare($this->ccn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssdi", $datos['nombre'], $datos['direccion'], $datos['telefono'], $datos['email'], $datos['comision'], $datos['id']);
        return mysqli_stmt_execute($stmt);
    }

    public function eliminar($id)
    {
        $sql = "UPDATE vendedores SET estado='I' WHERE id_vendedor=?";
        $stmt = mysqli_prepare($this->ccn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function mostrar()
    {
        $sql = "SELECT * FROM vendedores WHERE estado='A'";
        $result = mysqli_query($this->ccn,$sql);
        return $result;
    }
}
