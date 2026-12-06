class VistaRegistro {
    constructor(controlador) {
        this.controlador = controlador;

        this.formulario = document.getElementById('form-registro');
        this.inputUsuario = document.getElementById('nick');
        this.inputCorreo = document.getElementById('email');
        this.inputContrasena = document.getElementById('contrasenia');

        this.advUsuario = document.getElementById('advertenciaUsuario');
        this.advCorreo = document.getElementById('advertenciaCorreo');
        this.advContrasena = document.getElementById('advertenciaContrasena');
        this.mensajeResultado = document.getElementById('mensaje-resultado');

        this.inicializarEventos();
    }

    inicializarEventos() {
        this.formulario.addEventListener('submit', (e) => {
            e.preventDefault();

            const datos = {
                usuario: this.inputUsuario.value.trim(),
                correo: this.inputCorreo.value.trim(),
                contrasena: this.inputContrasena.value.trim()
            };

            this.controlador.procesarRegistro(datos);
        });

        this.inputUsuario.addEventListener('input', () => {
            if (this.inputUsuario.value.length > 15) {
                this.inputUsuario.value = this.inputUsuario.value.slice(0, 15);
                this.advUsuario.textContent = "El nombre de usuario no puede superar los 15 caracteres.";
            } else {
                this.advUsuario.textContent = "";
            }
        });
    }

    limpiarMensajes() {
        this.advUsuario.textContent = "";
        this.advCorreo.textContent = "";
        this.advContrasena.textContent = "";
        this.mensajeResultado.textContent = "";
        this.mensajeResultado.className = "";
    }

    mostrarErrores(errores) {
        this.limpiarMensajes();
        if (errores.usuario) this.advUsuario.textContent = errores.usuario;
        if (errores.correo) this.advCorreo.textContent = errores.correo;
        if (errores.contrasena) this.advContrasena.textContent = errores.contrasena;
    }

    mostrarCargando() {
        this.limpiarMensajes();
        this.mensajeResultado.textContent = "Validando y registrando usuario...";
    }

    mostrarExito(usuarioCreado) {
        this.limpiarMensajes();
        this.formulario.reset();
        this.mensajeResultado.className = "exito";
        this.mensajeResultado.textContent = `Registro completado. Bienvenido, ${usuarioCreado.usuario}.`;
    }

    mostrarErrorGeneral(mensaje) {
        this.limpiarMensajes();
        this.mensajeResultado.className = "error";
        this.mensajeResultado.textContent = mensaje;
    }
}