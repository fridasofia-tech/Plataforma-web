<?php
   class Profesor{

     private $connection;

      public function __construct($connection){
        $this -> connection = $connection;
      }

      public function insertarUsuario($clave, $nombre, $apellidop, $apellidom, $genero, $especialidad,$correo, $username, $pass){

        $sql_statement = "INSERT INTO profesor (clave,nombre, apellidop, apellidom, genero, especialidad, correo, username, pass ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $statement = $this -> connection -> prepare($sql_statement);
        $statement -> bind_param("sssssssss", $clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username, $pass);

        return $statement -> execute();
      }
     
      public function consultarUsuarios(){
         $sql_statement = "SELECT * FROM profesor";

         $result = $this->connection -> query($sql_statement);
         
         return $result;
      }

      public function consultarPorID($id_browser){
         $sql_statement = "SELECT * FROM profesor WHERE id = ?";

         $statement = $this -> connection -> prepare($sql_statement);
         $statement -> bind_param("i", $id_browser);

         $statement -> execute();

         $result = $statement -> get_result();

         return $result -> fetch_assoc();
      }

      public function actualizar($id, $clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username){
         $statement = $this -> connection -> prepare( "UPDATE profesor SET clave = ?, nombre = ?, apellidop = ?, apellidom = ?, genero = ?, especialidad = ?, correo = ?, username = ? WHERE id = ?");
         
         $statement->bind_param("ssssssssi", $clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username, $id);
         
         return $statement->execute();
      }

      public function eliminar($id_browser) {
         $statement = $this -> connection -> prepare("DELETE FROM profesor WHERE id = ?");
         $statement->bind_param("i", $id_browser);
         $statement->execute();

         $filas_afectadas = $statement->affected_rows;

         $statement->close();

         return $filas_afectadas > 0;
      }

      public function consultarPorUsername($username){
         $sql_statement = "SELECT * FROM profesor WHERE username = ? LIMIT 1";

         $statement = $this->connection->prepare($sql_statement);
         $statement->bind_param("s", $username);
         $statement->execute();
         $result = $statement->get_result();

         return $result->fetch_assoc(); 
      }

      public function actualizarUsuario($id, $clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username){
         $statement = $this -> connection -> prepare( "UPDATE profesor SET clave = ?, nombre = ?, apellidop = ?, apellidom = ?, genero = ?, especialidad = ?, correo = ?, username = ? WHERE id = ?");
         
         $statement->bind_param("ssssssssi", $clave, $nombre, $apellidop, $apellidom, $genero, $especialidad, $correo, $username, $id);
         
         return $statement->execute();
      }
   }  