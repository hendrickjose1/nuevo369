<?php
class Usuario{
    private $ccn;

    public function __construct()
    {
        $this->ccn = Conexion::conectar();
    }

		public function login($datos)
		{
			$usuario = $datos['usuario'];
            $password = $datos['password'];

			$sql = "SELECT * FROM usuarios WHERE usuario=?";
            $stmt = mysqli_prepare($this->ccn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $usuario);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

			if(mysqli_num_rows($result) > 0)
			{
                $usuario_db = $result->fetch_object();

                if (password_verify($password, $usuario_db->clave)) {
                    $_SESSION['usuario'] = $usuario;
                    $_SESSION['datos'] = $usuario_db;

                    if($usuario_db->tipo == 'vendedor')
                    {
                        $sql_vendedor = "SELECT id_vendedor FROM vendedores WHERE usuario_id = ?";
                        $stmt_vendedor = mysqli_prepare($this->ccn, $sql_vendedor);
                        mysqli_stmt_bind_param($stmt_vendedor, "i", $usuario_db->id_usuario);
                        mysqli_stmt_execute($stmt_vendedor);
                        $result_vendedor = mysqli_stmt_get_result($stmt_vendedor);

                        if(mysqli_num_rows($result_vendedor) > 0) {
                            $vendedor = mysqli_fetch_object($result_vendedor);
                            $_SESSION['datos']->id_vendedor = $vendedor->id_vendedor;
                        }
                        return 2;
                    }
                    return 1;
                }
			}

            return 0;
		}
        public function cambiarpass($passwords)
        {
			$password = password_hash($passwords, PASSWORD_DEFAULT);
            $usuario = $_SESSION['datos']->usuario;
			$sql = "UPDATE usuarios SET clave = ? WHERE usuario=?";
            $stmt = mysqli_prepare($this->ccn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $password, $usuario);
            $result = mysqli_stmt_execute($stmt);
            return $result;
        }
}
