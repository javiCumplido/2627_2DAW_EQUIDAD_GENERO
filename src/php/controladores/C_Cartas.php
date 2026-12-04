<?php

    require_once __DIR__."/../modelo/M_Cartas.php";

    class C_Cartas{

        //Variable publica para asignar las vistas
        public $vista;

        //Este metodo estara por defecto si no se le pasa ningun metodo por GET o POST, simplemente asigna una vista
        function inicio(){
            $this->vista=__DIR__."/../vista/v_inicio.php";
            // $datos=listarCategorias();

            

        }

        //Este metodo guardara en la base de datos las categorias
        function guardarCategoria(){

            //Si hay datos en el $_POST que nos traemos del formulario
            if(isset($_POST['categoria'])){

                //Lo metemos en la variable categoria
                $categoria=$_POST['categoria'];

                //Si no esta vacia
                if($categoria!=""){

                    //Creamos el modelo y llamamos al metodo guardarCategoria
                    $modelo = new M_Cartas();
                    $resultado = $modelo->guardarCategoria($categoria);

                    //Si resultado tiene algo dentro quiere decir que se ha insertado correctamente
                    if($resultado){
  
                        echo "Categoria añadida correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=listarCategorias'>Siguiente</a>";

                    }
                    //Sino nos mostrara un mensaje de error
                    else{

                        echo "Ha habido un error al insertar la categoria";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    
                    }
                }
                //Sino nos mostrara un mensaje de error
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
                
            }

        }

        //Metodo para listarCategorias dentro de un select, creamos el modelo y utilizamos el metodo, lo que nos devuelva lo retornamos para utilizarlo en la vista
        function listarCategorias(){

            $this->vista=__DIR__."/../vista/v_guardarCartas.php";

            $modelo = new M_Cartas();
            $datos = $modelo->listarCategorias(); 

            return $datos;

        }

        //Metodo para modificar Categorias
        function modificarCategorias(){

            $modelo = new M_Cartas();
            $resultado = $modelo->modificarCategorias();

        }

        //Metodo que llama al modelo para guardar las cartas en la base de datos
        function guardarCartas(){

            if(isset($_POST['categoria'])&&isset($_POST['nombre'])&&$_POST['mensaje']&&isset($_POST['foto'])){

                $idCategoria=$_POST['categoria'];
                $nombreCarta=$_POST['nombre'];
                $mensajeCarta=$_POST['mensaje'];
                $fotoCarta=$_POST['foto'];

                if($idCategoria!=""&&$nombreCarta!=""&&$mensajeCarta!=""&&$fotoCarta!=""){

                    $modelo = new M_Cartas();
                    $resultado = $modelo->guardarCartas($idCategoria,$nombreCarta,$mensajeCarta,$fotoCarta);

                    //Si resultado tiene algo dentro quiere decir que se ha insertado correctamente
                    if($resultado){
  
                        echo "Carta añadida correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=listarCartas'>Siguiente</a>";

                    }
                    //Sino nos mostrara un mensaje de error
                    else{

                        echo "Ha habido un error al insertar la carta";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=listarCategorias'>Volver</a>";
                    
                    }
                }
                //Sino nos mostrara un mensaje de error
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=listarCategorias'>Volver</a>";
                }

            }
            else{
                echo "Hay algun campo vacio que provoca error";
                echo "</br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=listarCategorias'>Volver</a>";
            }

        }

        //Metodo para listarCartas dentro de un select, creamos el modelo y utilizamos el metodo, lo que nos devuelva lo retornamos para utilizarlo en la vista
        function listarCartas(){

            $this->vista=__DIR__."/../vista/v_guardarCartasOpuestas.php";

            $modelo = new M_Cartas();
            $datos = $modelo->listarCartas(); 

            return $datos;

        }

        //Metodo para guardar las cartas Opuestas 
        function guardarCartasOpuestas(){

            if(isset($_POST['carta'])&&isset($_POST['nombre'])&&$_POST['mensaje']&&isset($_POST['foto'])){

                $idCarta=$_POST['carta'];
                $nombreCarta=$_POST['nombre'];
                $mensajeCarta=$_POST['mensaje'];
                $fotoCarta=$_POST['foto'];

                if($idCarta!=""&&$nombreCarta!=""&&$mensajeCarta!=""&&$fotoCarta!=""){

                    $modelo = new M_Cartas();
                    $resultado = $modelo->guardarCartasOpuestas($idCarta,$nombreCarta,$mensajeCarta,$fotoCarta);

                    //Si resultado tiene algo dentro quiere decir que se ha insertado correctamente
                    if($resultado){
  
                        echo "Carta opuesta añadida correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Inicio</a>";

                    }
                    //Sino nos mostrara un mensaje de error
                    else{

                        echo "Ha habido un error al insertar la carta opuesta";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=listarCartas'>Volver</a>";
                    
                    }
                }
                //Sino nos mostrara un mensaje de error
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=listarCartas'>Volver</a>";
                }

            }
            else{
                echo "Hay algun campo vacio que provoca error";
                echo "</br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=listarCartas'>Volver</a>";
            }

        }

    }

?>
