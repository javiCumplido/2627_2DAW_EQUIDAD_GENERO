<?php

    require_once __DIR__."/../modelo/M_Cartas.php";

    class C_Cartas{
        
        //Variable publica para asignar las vistas
        public $vista;

        //Este metodo estara por defecto si no se le pasa ningun metodo por GET o POST, simplemente asigna una vista
        function inicio(){
            $modelo = new M_Cartas();
            $datos = $modelo->listarCategorias(); 

            $this->vista = __DIR__."/../vista/v_inicio.php";
            return $datos;
        }

        //Este metodo sirve para llamar a una vista diferente 
        function v_guardarCategoria(){

            $this->vista=__DIR__."/../vista/v_guardarCategoria.html";

        }

        //Este metodo sirve para llamar a una vista diferente 
        function v_listarCartas(){

            $this->vista=__DIR__."/../vista/v_listarCartas.php";

        }

        //Este metodo sirve para llamar a una vista diferente 
        function v_listarCartasOpuestas(){

            $this->vista=__DIR__."/../vista/v_listarCartasOpuestas.php";

        }

        //Este metodo guardara en la base de datos las categorias
        function guardarCategoria(){

            //Si hay datos en el $_POST que nos traemos del formulario
            if(isset($_POST['categoria'])){

                //Lo metemos en la variable categoria, trim sirve para validar que no tenga espacios innecesarios 
                $categoria=trim($_POST['categoria']);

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

        //Este metodo sirve para llamar a la vista de editar y traerse los datos de esa categoria
        function v_editarCategoria(){

            if(isset($_GET['id'])){

                $idCategoria=$_GET['id'];

                if($idCategoria!=""){

                    $this->vista=__DIR__."/../vista/v_editarCategoria.php";

                    $modelo = new M_Cartas();
                    $datos = $modelo->obtenerCategoria($idCategoria);

                    return $datos;

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }

        }

        //Metodo para modificar Categorias
        function editarCategoria(){
        
            if(isset($_POST['idCategoria'])&&isset($_POST['categoria'])){

                $idCategoria=trim($_POST['idCategoria']);
                $categoria=trim($_POST['categoria']);

                if($idCategoria!=""&&$categoria!=""){

                    $modelo = new M_Cartas();
                    $resultado = $modelo->modificarCategoria($idCategoria,$categoria);

                    if($resultado){
                        echo "Categoria modificada correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                    else{
                        echo "Ha habido un error al modificar la categoria";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }
            else{
                echo "Hay algun campo vacio que provoca error";
                echo "</br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
            }

        }

        //Metodo para borrar Categorias
        function borrarCategoria(){

            if(isset($_GET['id'])){

                $idCategoria=$_GET['id'];

                if($idCategoria!=""){

                    $modelo = new M_Cartas();
                    $resultado = $modelo->borrarCategoria($idCategoria);

                    if($resultado){

                        echo "Categoria borrada correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";

                    }
                    else{

                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";

                    }

                }
                else{

                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    
                }

            }

        }

        //Metodo que llama al modelo para guardar las cartas en la base de datos
        function guardarCartas(){

            if(isset($_POST['categoria'])&&isset($_POST['nombre'])&&isset($_POST['mensaje'])&&isset($_POST['foto'])){

                $idCategoria=trim($_POST['categoria']);
                $nombreCarta=trim($_POST['nombre']);
                $mensajeCarta=trim($_POST['mensaje']);
                $fotoCarta=trim($_POST['foto']);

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

            if(isset($_POST['carta'])&&isset($_POST['nombre'])&&isset($_POST['mensaje'])&&isset($_POST['foto'])){

                $idCarta=trim($_POST['carta']);
                $nombreCarta=trim($_POST['nombre']);
                $mensajeCarta=trim($_POST['mensaje']);
                $fotoCarta=trim($_POST['foto']);
                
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

        //Metodo para mostrar las cartas de una categoria en concreto
        function verCartasCategoria(){

            if(isset($_GET['id'])){

                $idCategoria=$_GET['id'];

                if($idCategoria!=""){

                    $this->vista=__DIR__."/../vista/v_listarCartas.php";

                    $modelo = new M_Cartas();
                    $datos = $modelo->listarCartasCategoria($idCategoria);

                    return $datos;

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }

        }

        //Metodo para cargar la vista de editar carta con los datos de esa carta
        function v_editarCarta(){

            if(isset($_GET['id'])){

                $idCarta=$_GET['id'];

                if($idCarta!=""){

                    $this->vista=__DIR__."/../vista/v_editarCarta.php";

                    $modelo = new M_Cartas();
                    $datos = $modelo->obtenerCarta($idCarta);

                    return $datos;

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }

        }

        //Metodo para modificar Cartas
        function editarCarta(){

            if(isset($_POST['idCarta'])&&isset($_POST['idCategoria'])&&isset($_POST['nombre'])&&isset($_POST['mensaje'])&&isset($_POST['foto'])){

                $idCarta=trim($_POST['idCarta']);
                $idCategoria=trim($_POST['idCategoria']);
                $nombreCarta=trim($_POST['nombre']);
                $mensajeCarta=trim($_POST['mensaje']);
                $fotoCarta=trim($_POST['foto']);

                if($idCarta!=""&&$idCategoria!=""&&$nombreCarta!=""&&$mensajeCarta!=""&&$fotoCarta!=""){

                    $modelo = new M_Cartas();
                    $resultado = $modelo->modificarCarta($idCarta,$nombreCarta,$mensajeCarta,$fotoCarta);

                    if($resultado){
                        echo "Carta modificada correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasCategoria&id=".$idCategoria."'>Volver</a>";
                    }
                    else{
                        echo "Ha habido un error al modificar la carta";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }
            else{
                echo "Hay algun campo vacio que provoca error";
                echo "</br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
            }

        }

        //Metodo para borrar Cartas
        function borrarCarta(){

            if(isset($_GET['id'])){

                $idCarta=$_GET['id'];

                if($idCarta!=""){

                    $modelo = new M_Cartas();
                    $resultado = $modelo->borrarCarta($idCarta);

                    if($resultado){
                        echo "Carta borrada correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                    else{
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }

        }

        //Metodo para mostrar las cartas opuestas de una carta en concreto
        function verCartasOpuestas(){

            if(isset($_GET['id'])){

                $idCarta=$_GET['id'];

                if($idCarta!=""){

                    $this->vista=__DIR__."/../vista/v_listarCartasOpuestas.php";

                    $modelo = new M_Cartas();
                    $datos = $modelo->listarCartasOpuestas($idCarta);

                    return $datos;

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }

        }

        //Metodo para cargar la vista de editar carta opuesta con los datos de esa carta
        function v_editarCartaOpuesta(){

            if(isset($_GET['id'])){

                $idCartaOpuesta=$_GET['id'];

                if($idCartaOpuesta!=""){

                    $this->vista=__DIR__."/../vista/v_editarCartaOpuesta.php";

                    $modelo = new M_Cartas();
                    $datos = $modelo->obtenerCartaOpuesta($idCartaOpuesta);

                    return $datos;

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }

        }

        //Metodo para modificar Cartas Opuestas
        function editarCartaOpuesta(){

            if(isset($_POST['idCartaOpuesta'])&&isset($_POST['idCarta'])&&isset($_POST['nombre'])&&isset($_POST['mensaje'])&&isset($_POST['foto'])){

                $idCartaOpuesta=trim($_POST['idCartaOpuesta']);
                $idCarta=trim($_POST['idCarta']);
                $nombreCarta=trim($_POST['nombre']);
                $mensajeCarta=trim($_POST['mensaje']);
                $fotoCarta=trim($_POST['foto']);

                if($idCartaOpuesta!=""&&$idCarta!=""&&$nombreCarta!=""&&$mensajeCarta!=""&&$fotoCarta!=""){

                    $modelo = new M_Cartas();
                    $resultado = $modelo->modificarCartaOpuesta($idCartaOpuesta,$nombreCarta,$mensajeCarta,$fotoCarta);

                    if($resultado){
                        echo "Carta opuesta modificada correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=".$idCarta."'>Volver</a>";
                    }
                    else{
                        echo "Ha habido un error al modificar la carta opuesta";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }
            else{
                echo "Hay algun campo vacio que provoca error";
                echo "</br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
            }

        }

        //Metodo para borrar Cartas Opuestas
        function borrarCartaOpuesta(){

            if(isset($_GET['id'])){

                $idCartaOpuesta=$_GET['id'];

                if($idCartaOpuesta!=""){

                    $modelo = new M_Cartas();
                    $resultado = $modelo->borrarCartaOpuesta($idCartaOpuesta);

                    if($resultado){
                        echo "Carta opuesta borrada correctamente";
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                    else{
                        echo "</br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }

                }
                else{
                    echo "No se ha introducido ningun dato";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }

            }

        }

    }

?>