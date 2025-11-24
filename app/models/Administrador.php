<?php

class Administrador{

   private $connection;

   public function __construct($connection){
      $this -> connection = $connection;
   }

   public function insertar($nombre, $apellidop, $apellidom, $correo, $username, $pass){

      $sql_statement = "INSERT INTO administrador (nombre, apellidop, apellidom, correo, username, pass ) VALUES (?, ?, ?, ?, ?, ?)";

      $statement = $this -> connection -> prepare($sql_statement);
      $statement -> bind_param("ssssss", $nombre, $apellidop, $apellidom, $correo, $username, $pass);

     return $statement -> execute();
   }
     
   public function consultarUsuarios(){
      $sql_statement = "SELECT * FROM administrador";

      $result = $this -> connection -> query($sql_statement);
      return $result;
   }

   public function consultarPorID($id_browser){
      $sql_statement = "SELECT * FROM administrador WHERE id = ?";

      $statement = $this -> connection -> prepare($sql_statement);
      $statement -> bind_param("i", $id_browser);

      $statement -> execute();

      $result = $statement -> get_result();

      return $result -> fetch_assoc();
   }

   public function actualizar($id, $nombre, $apellidop, $apellidom, $correo, $username){
      $statement = $this -> connection -> prepare( "UPDATE administrador SET nombre = ?, apellidop = ?, apellidom = ?, correo = ?, username = ? WHERE id = ?");
       
      $statement->bind_param("sssssi", $nombre, $apellidop, $apellidom, $correo, $username, $id);
      
      return $statement->execute();
   }

   public function eliminar($id_browser) {
      $statement = $this -> connection -> prepare("DELETE FROM administrador WHERE id = ?");
      $statement->bind_param("i", $id_browser);
      $statement->execute();

      $filas_afectadas = $statement->affected_rows;

      $statement->close();
      return $filas_afectadas > 0;
   }
}