<!-- CREATE TABLE usuarios (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    nombre varchar(15) UNIQUE,
    pw VARCHAR(255) NOT NULL
); -->

<?php
    
    require __DIR__."/../config/configdb.php";

    Class M_Usuario extends Conexion{

        public function registrar($email, $nombre, $password){
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conexion->prepare("INSERT INTO usuarios (email, nombre, pw) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $email, $nombre, $passwordHash);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function buscarUsuario($email){
            $stmt = $this->conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $resultado = $stmt->get_result();
            return $resultado->fetch_assoc();
        }

    }

?>