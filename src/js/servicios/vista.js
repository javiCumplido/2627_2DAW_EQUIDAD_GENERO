class Vista{

    constructor(controlador){

        this.controlador = controlador;

        // Recibe todos los elementos del formulario 
        this.formulario = document.getElementById('form-registro');
        this.inputUsuario = document.getElementById('usuario');
        this.inputCorreo = document.getElementById('correo');
        this.inputContrasena = document.getElementById('contrasena');

        this.advUsuario = document.getElementById('advertenciaUsuario');
        this.advCorreo = document.getElementById('advertenciaCorreo');
        this.advContrasena = document.getElementById('advertenciaContrasena');
        this.mensajeResultado = document.getElementById('mensaje-resultado');

        this.inicializarEventos();

    }

    inicializarEventos() {

        // Evita que se envie el formulario y empieza la comprobacion
        this.formulario.addEventListener('submit', (e) => {
            e.preventDefault();

            // Rellenamos los datos con los campos de cada input
            const datos = {
                usuario: this.inputUsuario.value.trim(),
                correo: this.inputCorreo.value.trim(),
                contrasena: this.inputContrasena.value.trim()
            };
        
        // Envia los datos que se acaban de crear al metodo del controlador
            this.controlador.procesarRegistro(datos);
        });

        // Verifica en tiempo real lo que se escriba en el input 
        this.inputUsuario.addEventListener('input', () => {


        // Si la longitud del texto es superior a 15 caracteres
            if (this.inputUsuario.value.length > 15) {

                // Limitamos el tamaño osea que ya no se puede escribir mas 
                this.inputUsuario.value = this.inputUsuario.value.slice(0, 15);

                // Mostramos un mensaje informativo 
                this.advUsuario.textContent = "El nombre de usuario no puede superar los 15 caracteres.";
            
            } else {

                // Sin no mostramos nada 
                this.advUsuario.textContent = "";
            }
        });
    }

    // Borramos todos los mensajes informativos
    limpiarMensajes() {
        this.advUsuario.textContent = "";
        this.advCorreo.textContent = "";
        this.advContrasena.textContent = "";
        this.mensajeResultado.textContent = "";
        this.mensajeResultado.className = "";
    }

    // Mostramos los errores 

    mostrarErrores(errores) {
        this.limpiarMensajes();
        if (errores.usuario) this.advUsuario.textContent = errores.usuario;
        if (errores.correo) this.advCorreo.textContent = errores.correo;
        if (errores.contrasena) this.advContrasena.textContent = errores.contrasena;
    }

    // Debido a que pusimos un retraso para simular la respuesta de la consulta
    mostrarCargando() {
        this.limpiarMensajes();
        this.mensajeResultado.textContent = "Validando y registrando usuario...";
    }

    // Borramos todo y mostramos un mensaje informativo

    mostrarExito(usuarioCreado) {
        this.limpiarMensajes();
        this.formulario.reset();
        this.mensajeResultado.className = "exito";
        this.mensajeResultado.textContent = `¡Registro completado! Bienvenido, ${usuarioCreado.usuario}.`;
    }
    // Mostramos un error general
    
    mostrarErrorGeneral(mensaje) {
        this.limpiarMensajes();
        this.mensajeResultado.className = "error";
        this.mensajeResultado.textContent = mensaje;
    }



}