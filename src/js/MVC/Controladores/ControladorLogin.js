class ControladorLogin {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;
    }

    validarDatos(datos) {
        const errores = {};
        const restriccionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (datos.correo.length === 0) {
            errores.correo = "Escribe tu correo electronico.";
        } else if (!restriccionCorreo.test(datos.correo)) {
            errores.correo = "El formato del correo no es valido.";
        }

        if (datos.contrasena.length === 0) {
            errores.contrasena = "Escribe tu contraseña.";
        }

        return errores;
    }

    async procesarLogin(datos) {
        const errores = this.validarDatos(datos);

        if (Object.keys(errores).length > 0) {
            this.vista.mostrarErrores(errores);
            return;
        }

        try {
            this.vista.mostrarCargando();
            const sesion = await this.modelo.iniciarSesion(datos.correo, datos.contrasena);
            this.vista.mostrarExito(sesion);
            this.vista.redirigirAlJuego();
        } catch (error) {
            this.vista.mostrarErrorGeneral(error.message);
        }
    }
}