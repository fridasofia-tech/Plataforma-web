<?php

  $server = "localhost";
  $user = "root";
  $password = "";
  $db = "mindfulness";

  $connection = new mysqli($server, $user, $password, $db);

  if($connection -> connect_errno){
       die("Error en la conexion: " . $connection -> connect_error);
  }
?>