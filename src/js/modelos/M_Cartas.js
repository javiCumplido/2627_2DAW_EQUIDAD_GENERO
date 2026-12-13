export class M_Cartas {
  constructor() {}
  async cartaCategoria(idCategoria) {
    let form = new FormData();
    form.set("idCategoria", idCategoria);
    const res = await fetch(
      "./?controlador=C_Cartas&metodo=apiCartasCategoria",
      {
        method: "POST",
        body: form,
      },
    );
    const datos = await res.json();
    return datos;
  }
}
