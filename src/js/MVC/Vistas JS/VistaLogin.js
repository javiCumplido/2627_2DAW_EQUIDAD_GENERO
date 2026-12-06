class VistaLogin {
    constructor(controlador) {
        this.controlador = controlador;

        this.formulario = document.getElementById('form-login');
        this.inputCorreo = document.getElementById('email');
        this.inputContrasena = document.getElementById('contrasenia');

        this.advCorreo = document.getElementById('advertenciaCorreo');
        this.advContrasena = document.getElementById('advertenciaContrasena');
        this.mensajeResultado = document.getElementById('mensaje-resultado');

        this.inicializarEventos();
    }

    inicializarEventos() {
        this.formulario.addEventListener('submit', (e) => {
            e.preventDefault();

            const datos = {
                correo: this.inputCorreo.value.trim(),
                contrasena: this.inputContrasena.value.trim()
            };

            this.controlador.procesarLogin(datos);
        });
    }

    limpiarMensajes() {
        this.advCorreo.textContent = "";
        this.advContrasena.textContent = "";
        this.mensajeResultado.textContent = "";
        this.mensajeResultado.className = "";
    }

    mostrarErrores(errores) {
        this.limpiarMensajes();
        if (errores.correo) this.advCorreo.textContent = errores.correo;
        if (errores.contrasena) this.advContrasena.textContent = errores.contrasena;
    }

    mostrarCargando() {
        this.limpiarMensajes();
        this.mensajeResultado.textContent = "Comprobando datos...";
    }

    mostrarExito(usuario) {
        this.limpiarMensajes();
        this.mensajeResultado.className = "exito";
        this.mensajeResultado.textContent = `Bienvenido de nuevo, ${usuario.usuario}. Entrando al juego...`;
    }

    mostrarErrorGeneral(mensaje) {
        this.limpiarMensajes();
        this.mensajeResultado.className = "error";
        this.mensajeResultado.textContent = mensaje;
    }

    redirigirAlJuego() {
        setTimeout(() => {
            window.location.href = "juego.html";
        }, 1200);
    }
}