<!-- CREATE TABLE usuarios (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    nickname varchar(15) UNIQUE,
    pw VARCHAR(255) NOT NULL
); -->

<?php
    
    require __DIR__."/../config/configdb.php";

    Class M_Usuario extends Conexion{

        public function registrar($nickname, $password){
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conexion->prepare("INSERT INTO usuarios (nickname, pw) VALUES (?, ?)");
            $stmt->bind_param("ss", $nickname, $passwordHash);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function buscarUsuario($nickname){
            $stmt = $this->conexion->prepare("SELECT * FROM usuarios WHERE nickname = ?");
            $stmt->bind_param("s", $nickname);
            $stmt->execute();
            $resultado = $stmt->get_result();
            return $resultado->fetch_assoc();
        }

    }

?>