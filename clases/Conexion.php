<?php
require_once __DIR__ . '/../config.php';

class Conexion{
    private static $instancia = null;
    private $ccn;

    private function __construct()
    {
        $this->ccn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    }

    public static function conectar()
    {
        if (self::$instancia == null) {
            self::$instancia = new Conexion();
        }
        return self::$instancia->ccn;
    }
}
