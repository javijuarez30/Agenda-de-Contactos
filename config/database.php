<?php

class Database{

    private $host="localhost";
    private $db="agenda";
    private $user="root";
    private $pass="";

    public function connect(){

        $conexion = new mysqli($this->host,$this->user,$this->pass,$this->db);

        if($conexion->connect_error){
            die("Error de conexión");
        }

        return $conexion;
    }
}