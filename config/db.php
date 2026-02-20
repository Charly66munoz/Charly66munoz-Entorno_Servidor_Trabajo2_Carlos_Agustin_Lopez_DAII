<?php
//Clase creada para separar la conexion a la bd
class DataBaseConexion{

    public  $conexion;

    public function __construct()
    {
        $this->conexion = new mysqli("db","db","db","db");

    }

    public function getConexion() {
        if (!$this->conexion) {
            die("Conexión fallida: " . mysqli_connect_error());
        }

        return $this->conexion;
    }

}




