<?php
 
 class DataBase 
 {
  private $host = "shinkansen.proxy.rlwy.net";
    private $database = "dbpm01";
    private $username = "root";
    private $password = "mAVYzCSpjpuBFWZfdPZXqRPmprluWXfq";
    private $port = "24507";

    public $conexion;

    // Funcion de conexion a la base de datos

    public function getConnection()
    {
        $this->conexion = null;

        try
        {
            $this->conexion = new PDO("mysql:host={$this->host};port={$this->port};dbname={$this->database}", $this->username, $this->password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
        );
            $this->conexion->exec("set names utf8");

            //echo " Conectado a la base de datos " ;
        }
        catch(PDOException $exception)
        {
            echo "No se pudo conectar al a base datos: " . $exception->getMessage();
        }
        return $this->conexion;

    }

 }

?>