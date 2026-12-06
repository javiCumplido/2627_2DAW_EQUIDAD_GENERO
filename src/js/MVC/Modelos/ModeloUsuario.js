class ModeloUsuario {
    constructor() {
        this.usuarios = JSON.parse(localStorage.getItem('usuarios_memory')) || [];
    }

    existeUsuario(usuario, correo) {
        return this.usuarios.some(
            u => u.usuario.toLowerCase() === usuario.toLowerCase() ||
                 u.correo.toLowerCase() === correo.toLowerCase()
        );
    }

    async registrarUsuario(datos) {
        await new Promise(resolve => setTimeout(resolve, 1000));

        if (this.existeUsuario(datos.usuario, datos.correo)) {
            throw new Error("El usuario o el correo ya estan registrados.");
        }

        const nuevoUsuario = {
            id: Date.now(),
            usuario: datos.usuario,
            correo: datos.correo,
            contrasena: datos.contrasena
        };

        this.usuarios.push(nuevoUsuario);
        localStorage.setItem('usuarios_memory', JSON.stringify(this.usuarios));

        return nuevoUsuario;
    }

    async iniciarSesion(correo, contrasena) {
        await new Promise(resolve => setTimeout(resolve, 1000));

        const usuarioEncontrado = this.usuarios.find(
            u => u.correo.toLowerCase() === correo.toLowerCase() &&
                 u.contrasena === contrasena
        );

        if (!usuarioEncontrado) {
            throw new Error("El correo o la contraseña son incorrectos.");
        }

        const sesion = {
            id: usuarioEncontrado.id,
            usuario: usuarioEncontrado.usuario,
            correo: usuarioEncontrado.correo
        };

        localStorage.setItem('sesion_activa', JSON.stringify(sesion));
        return sesion;
    }

    obtenerSesionActiva() {
        return JSON.parse(localStorage.getItem('sesion_activa')) || null;
    }

    cerrarSesion() {
        localStorage.removeItem('sesion_activa');
    }
}