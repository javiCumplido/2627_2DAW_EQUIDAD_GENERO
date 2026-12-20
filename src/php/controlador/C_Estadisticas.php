<?php

require_once __DIR__ . "/../modelo/M_Sala.php";

class C_Estadisticas
{
    public $vista;
    private $modeloSala;

    public function __construct()
    {
        $this->modeloSala = new M_Sala();
    }

    public function mostrarEstadisticasGrupos()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SESSION['admin'] ?? false) === true) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return;
        }

        $estaLogueado = !empty($_SESSION['id']);
        $idJugador = $estaLogueado ? (int) $_SESSION['id'] : 0;

        $salas = $this->modeloSala->listarSalasParaEstadisticas($estaLogueado ? $idJugador : 0);
        $salas = is_array($salas) ? $salas : [];

        // Revisa el nombre real de esta vista: en la captura de vista solo figura v_estadisticas.php
        $this->vista = __DIR__ . "/../vista/v_estadisticasGrupos.php";

        if (empty($salas)) {
            return [
                'estaLogueado' => $estaLogueado,
                'salas'        => [],
                'salaElegida'  => null,
                'ranking'      => [],
                'mejores'      => [],
                'resumen'      => [
                    'salas'     => 0,
                    'partidas'  => 0,
                    'victorias' => 0,
                ],
            ];
        }

        $idSalaSolicitada = isset($_GET['idSala']) ? (int) $_GET['idSala'] : 0;
        $salaElegida = $salas[0];
        foreach ($salas as $sala) {
            if ((int) $sala['id_sala'] === $idSalaSolicitada) {
                $salaElegida = $sala;
                break;
            }
        }

        $ranking = $this->modeloSala->listarHistorialSala((int) $salaElegida['id_sala']);
        $ranking = is_array($ranking) ? $ranking : [];

        $mejores = $this->modeloSala->listarMejoresPorSala();
        $mejores = is_array($mejores) ? $mejores : [];

        $resumen = [
            'salas'     => 0,
            'partidas'  => 0,
            'victorias' => 0,
        ];

        if ($estaLogueado) {
            $resultados = $this->modeloSala->listarResultadosPorSala($idJugador);
            $resultados = is_array($resultados) ? $resultados : [];
            $salasUnicas = [];
            foreach ($resultados as $r) {
                $salasUnicas[(int) $r['id_sala']] = true;
                if (($r['estado'] ?? '') === 'TERMINADA') {
                    $resumen['partidas']++;
                    if ((int) ($r['puesto'] ?? 0) === 1) {
                        $resumen['victorias']++;
                    }
                }
            }
            $resumen['salas'] = count($salasUnicas);
        }

        return [
            'estaLogueado' => $estaLogueado,
            'salas'        => $salas,
            'salaElegida'  => $salaElegida,
            'ranking'      => $ranking,
            'mejores'      => $mejores,
            'resumen'      => $resumen,
        ];
    }
}