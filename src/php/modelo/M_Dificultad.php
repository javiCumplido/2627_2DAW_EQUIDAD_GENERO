<?php

require __DIR__ . "/../config/configdb.php";

class M_Dificultad extends Conexion
{
    // funciones de api js

    function obtenerTiempo(int $idDificultad)
    {
        $sql = "SELECT tiempo FROM Prueba_Cartas.Dificultad WHERE Dificultad.idDificultad = {$idDificultad}";
        try {
            $res = $this->conexion->query($sql);
            if ($res->num_rows) {
                return $res->fetch_array(MYSQLI_ASSOC);
            }
        } catch (mysqli_sql_exception $e) {
            echo "Error: " . $e->getMessage();
            die();
        }
    }
}
