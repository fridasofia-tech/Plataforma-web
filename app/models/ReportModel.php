<?php

class ReportModel {

    private $connection;

    public function __construct($connection){
        $this->connection = $connection;
    }

    // Top 3 actividades por promedio
public function topActividades() {
    $sql = "SELECT nombre_actividad, AVG(puntuacion) AS promedio, COUNT(id_alumno) AS total_alumnos
            FROM calificacion
            GROUP BY nombre_actividad
            ORDER BY promedio DESC
            LIMIT 3";
    $result = $this->connection->query($sql);

    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    return $data;
}


    // Cantidad de actividades por género
public function generoActividades() {
    $sql = "SELECT a.genero, COUNT(*) AS total
            FROM calificacion c
            JOIN alumno a ON c.id_alumno = a.id
            GROUP BY a.genero";
    $result = $this->connection->query($sql);

    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = [$row['genero'], (int)$row['total']];
    }
    return $data;
}

}
