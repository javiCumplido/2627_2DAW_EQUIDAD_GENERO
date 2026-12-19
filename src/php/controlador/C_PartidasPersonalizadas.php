<?php

require_once __DIR__ . "/../config/configdb.php";

class C_PartidasPersonalizadas extends Conexion
{
    public string $vista;

    public function __construct()
    {
        
    }

    public function mostrarListarPartidasPersonalizadas()
    {
        $this->vista = __DIR__ . "/../vista/v_listarPartidasPersonalizadas.php";
        $this->conexion->query("select * from ");
    }
}
