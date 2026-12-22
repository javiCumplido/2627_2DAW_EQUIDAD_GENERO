class C_Registro {
    constructor(modelo, vista) {
        this.modelo = modelo;
        this.vista = vista;
    }

    validarDatos(datos) {
        //restricciones de lo q el usuario puede poner en nombre y correo
        const errores = {};
        const restriccionNick = /^[a-zA-Z0-9]+$/;
        const restriccionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        //si la longitud del nombre es 0 muestra error
        if (datos.usuario.length === 0) {
            errores.usuario = "El nombre de usuario es obligatorio.";
        } 
        else if (datos.usuario.length < 3 || datos.usuario.length > 15) {
            errores.usuario = "El usuario debe tener entre 3 y 15 caracteres.";
        } 
        else if (!restriccionNick.test(datos.usuario)) {
            errores.usuario = "El usuario solo puede contener letras y números.";
        }

        //lo mismo con correo
        if (datos.correo.length === 0) {
            errores.correo = "El correo electrónico es obligatorio.";
        } 
        else if (!restriccionCorreo.test(datos.correo)) {
            errores.correo = "Introduce un correo electrónico válido.";
        }

        //lo mismo con contraseña
        if (datos.contrasena.length === 0) {
            errores.contrasena = "La contraseña es obligatoria.";
        } 
        else if (datos.contrasena.length < 6) {
            errores.contrasena = "La contraseña debe tener al menos 6 caracteres.";
        }

        //retorna errores pa la vista
        return errores;
    }

    //valida y si todo esta bien llama al modelo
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
        } 
        catch (error) {
            this.vista.mostrarErrorGeneral(error.message);
        }
    }
}