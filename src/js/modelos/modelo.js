class Modelo{

    constructor(){

        // Base de datos de usuarios local 

        this.usuarios = [];
        
    }

    existeUsuario(usuario, correo){

        // Pasamos los nombres a minisculas y los comparamos igualmente con el correo y retornamos true o false
        
        return this.usuarios.some(
            u => u.usuario.toLowerCase() === usuario.toLowerCase() ||
                 u.correo.toLowerCase() === correo.toLowerCase()
                
        );

    }

    async registrarUsuario(datos){

        // Simulacion de retraso de la consulta

        await new Promise(resolve => setTimeout(resolve, 1000));
        
        // Se crea un error al recibir datos y muestra un mensaje

        if(this.existeUsuario(datos.usuario, datos.correo)){
            throw new Error("El usuario o el correo ya estan registrados.")
        }

        // Plantilla de usuario

        const nuevoUsuario = {

            id: Date.now(),
            usuario: datos.usuario,
            correo: datos.correo,
            contrasena: datos.contrasena

        };

        // Añadimos el usuario creado con los datos y lo añadimos al array de los datos

        this.usuarios.push(nuevoUsuario);

        //Retornamos el objeto usuario 

        return nuevoUsuario;

    }
}