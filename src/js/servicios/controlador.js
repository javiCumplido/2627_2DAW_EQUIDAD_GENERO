class Controlador {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;
    }

    validarDatos(datos) {

        // Restricciones de lo que el usuario puede poner en el nombre y correo
        const errores = {};
        const restriccionNick = /^[a-zA-Z0-9]+$/;
        const restriccionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;


        // Si la longitud de el nombre de usuario es 0 mostrar un mensaje de error
        if (datos.usuario.length === 0) {
            errores.usuario = "El nombre de usuario es obligatorio.";


        // Si la longitud del nombre de usuario es menor que 3 o mayor que 15 mostrar mensaje error
        } else if (datos.usuario.length < 3 || datos.usuario.length > 15) {
            errores.usuario = "El usuario debe tener entre 3 y 15 caracteres.";

        // Si el usuario tiene un caracter prohibido mostrara menaje de error
        } else if (!restriccionNick.test(datos.usuario)) {
            errores.usuario = "El usuario solo puede contener letras y números.";
        }

        // Lo mismo con correo
        if (datos.correo.length === 0) {
            errores.correo = "El correo electrónico es obligatorio.";
        } else if (!restriccionCorreo.test(datos.correo)) {
            errores.correo = "Introduce un correo electrónico válido.";
        }
        // Lo mismo con contraseña
        if (datos.contrasena.length === 0) {
            errores.contrasena = "La contraseña es obligatoria.";
        } else if (datos.contrasena.length < 6) {
            errores.contrasena = "La contraseña debe tener al menos 6 caracteres.";
        }
        // retorna errores para la vista
        return errores;
    }

    async procesarRegistro(datos) {
        const errores = this.validarDatos(datos);

        if (Object.keys(errores).length > 0) {
            this.vista.mostrarErrores(errores);
            return;
        }

        try {
            this.vista.mostrarCargando();
            const usuarioCreado = await this.modelo.registrarUsuario(datos);
            this.vista.mostrarExito(usuarioCreado);
        } catch (error) {
            this.vista.mostrarErrorGeneral(error.message);
        }
    }
}