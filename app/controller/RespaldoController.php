<?php

include_once "app/models/Respaldo.php";
include_once "config/db_connection.php";

class RespaldoController {
    private $model;

    public function __construct($connection) {
        $this->model = new Respaldo($connection);
    }

    //método para realizar el respaldo
    public function realizarRespaldoBD(){
        $server = "localhost";
        $user= "root";
        $password = "";
        $db = "mindfulness";

        $backup = $this -> model -> backup_tables($server, $user, $password, $db);

        echo $backup;

        $fecha = date("Y-m-d");
        //función que permite crear y nombrar el archivo
        header("Content-disposition: attachment; filename-db-backup".$fecha."sql");
        //permite que el archivo se descargue y no se ejecute
        header("Content-type: MINE");
        //leer el archivo del script y mandarlo con descarga al navegador
        readfile("config/backups/db-backup-".$fecha .".sql");
    }   
       
    //método para la restauración
    public function restaurarBD(){
        $fecha= date("Y-m-d");

        $ruta = "config/backups/db-backup-" . $fecha .".sql";

        $restore = $this -> model -> restaurarBD($ruta);
        include_once "app/Views/Administrador/index.php";

    }
}