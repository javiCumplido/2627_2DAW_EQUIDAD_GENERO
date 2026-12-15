<?php

    class C_Juego
    {
        public string $vista;

        function inicio()
        {
            $this->vista = __DIR__ . "/../vista/v_mostrarJuego.php";
        }
    }

?>