<?php

class Login {

    private $connection;

    public function __construct($connection){
        $this->connection = $connection;
    }

    public function loginAlumno($username, $password){
        $sql = "SELECT * FROM alumno WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($this->connection, $sql);

        if(mysqli_num_rows($result) == 1){
            $user = mysqli_fetch_assoc($result);

            if(password_verify($password, $user['pass'])){
                return $user;
            }
        }
        return false;
    }

    public function loginProfesor($username, $password){
        $sql = "SELECT * FROM profesor WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($this->connection, $sql);

        if(mysqli_num_rows($result) == 1){
            $user = mysqli_fetch_assoc($result);

            if(password_verify($password, $user['pass'])){
                return $user;
            }
        }
        return false;
    }

    public function loginAdministrador($username, $password){
        $sql = "SELECT * FROM administrador WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($this->connection, $sql);

        if(mysqli_num_rows($result) == 1){
            $user = mysqli_fetch_assoc($result);

            if(password_verify($password, $user['pass'])){
                return $user;
            }
        }
        return false;
    }
}





