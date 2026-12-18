export class M_Cartas {
    //pide categorias y dificultades a la api
    async obtenerConfiguracion() {
        const res = await fetch("index.php?controlador=C_Cartas&metodo=apiConfiguracion");
        if (!res.ok) throw new Error("Error al cargar categorías y dificultades");
        return await res.json();
    }

    //trae las cartas y sus opuestas de una categoria concreta
    async obtenerCartasPorCategoria(idCategoria) {
        const datos = new FormData();
        datos.append("idCategoria", idCategoria);

        const res = await fetch("index.php?controlador=C_Cartas&metodo=apiCartasCategoria", {
            method: "POST",
            body: datos,
        });
        if (!res.ok) throw new Error("Error al cargar cartas y opuestas");
        return await res.json();
    }
}