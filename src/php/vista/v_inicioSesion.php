<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inicio sesión</title>
        <link rel="stylesheet" href="css/estilos.css"/>
    </head>
    <body>
        <main class="inicio-sesion">
            <section>
                <div class="tarjeta-bombilla">
                    <p>💡 Juego educativo - Equidad de Género</p>
                </div>
                <div class="imagen-logotipo">
                    <img alt="Logotipo de Memory Equidad"/>
                </div>
                <h2>Aprende y juega por la igualdad</h2>
                <p class="subtitulo">Descubre todo lo que te espera en cada partida:</p>
                <div class="tarjeta">
                    <div class="tarjeta-imagen">
                        <img alt="Imagen"/>
                    </div>    
                    <div class="tarjeta-texto">
                        <h3>1. Entrena tu memoria</h3>
                        <p>Encuentra parejas de conceptos, derechos y símbolos de equidad.</p>
                    </div>     
                </div>
                <div class="tarjeta">
                    <div class="tarjeta-imagen">
                        <img alt="Imagen"/>
                    </div>
                    <div class="tarjeta-texto">
                        <h3>2. Descubre referentes</h3>
                        <p>Conoce a mujeres y colectivos que cambiaron la historia.</p>
                    </div> 
                </div>
                <div class="tarjeta">
                    <div class="tarjeta-imagen">
                        <img alt="Imagen"/>
                    </div>
                    <div class="tarjeta-texto">
                        <h3>3. Juega y compite</h3>
                        <p>Suma puntos, desbloquea niveles y juega con amigos usando tu PIN.</p>
                    </div>
                </div>
                <p class="inicio-checks">&check; 100% gratuito y educativo · &check; Modo individual y multijugador · &check; Más de 15 niveles</p>
            </section>
            <section class="section-inicio-sesion">
                <h1>
                    Iniciar sesión
                </h1>
                <p class="subtitulo">
                    Hola de nuevo. Sigue donde lo dejaste.
                </p>
                <button class="inicio-sesion-google">Continuar con Google</button>
                <p class="o-correo">o con tu correo</p>
                <?php
                    echo '<form action="index.php?controlador=C_Usuario&metodo=iniciarSesion" method="POST">';
                        echo '<input type="email" name="email" placeholder="Correo"/>';
                        echo '<p class="olvidaste">¿Olvidaste tu contraseña?</p>';
                        echo '<input type="password" name="password" placeholder="Contraseña"/>';
                        echo '<input type="submit" value="Iniciar sesión"/>';
                    echo '</form>';
                ?>
                <p class="registrate">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrar">¿No tienes cuenta? Regístrate</a>
                </p>
            </section>
        </main>
    </body>
</html>