class M_Usuario {
    constructor() {
      //base de datos de usuarios local
        this.usuarios = [];
    }

    existeUsuario(usuario, correo) {
        //pasamos los nombres a minusculas y comparamos con el correo
        return this.usuarios.some(
            (u) =>
                u.usuario.toLowerCase() === usuario.toLowerCase() ||
                u.correo.toLowerCase() === correo.toLowerCase(),
        );
    }

    async registrarUsuario(datos) {
        //simulacion de retraso de la consulta
        await new Promise((resolve) => setTimeout(resolve, 1000));

        //si ya existe tiramos error
        if (this.existeUsuario(datos.usuario, datos.correo)) {
            throw new Error("El usuario o el correo ya estan registrados.");
        }

        //plantilla de usuario
        const nuevoUsuario = {
            id: Date.now(),
            usuario: datos.usuario,
            correo: datos.correo,
            contrasena: datos.contrasena,
        };

        //lo añadimos al array de datos
        this.usuarios.push(nuevoUsuario);

        return nuevoUsuario;
    }
}