class C_Inicio {
    #btnSolitario;
    #dialog;
    #form;
    #btnCancelar;
    #selectDif;
    #selectCat;
    #opcionesCargadas = false;

    constructor() {
        //pilla los elementos del modal de inicio
        this.#btnSolitario = document.getElementById("btnAbrirDialogSolitario");
        this.#dialog = document.getElementById("dialogConfigurarPartida");
        this.#form = document.getElementById("formConfigurarPartida");
        this.#btnCancelar = document.getElementById("btnCancelarDialog");
        this.#selectDif = document.getElementById("selectDificultadInicio");
        this.#selectCat = document.getElementById("selectCategoriaInicio");

        this.#registrarEventos();
    }

    #registrarEventos() {
        //al darle a jugar solo carga los datos y abre el dialog
        this.#btnSolitario?.addEventListener("click", async (e) => {
            e.preventDefault();
            await this.#cargarOpcionesBD();
            this.#dialog?.showModal();
        });

        this.#btnCancelar?.addEventListener("click", () => {
            this.#dialog?.close();
        });

        //cierra el modal si clicas fuera
        this.#dialog?.addEventListener("click", (e) => {
            if (e.target === this.#dialog) {
                this.#dialog.close();
            }
        });

        //arma la url con lo elegido y manda al juego
        this.#form?.addEventListener("submit", (e) => {
            e.preventDefault();
            const opcionDif = this.#selectDif.selectedOptions[0];
            const params = new URLSearchParams({
                controlador: "C_Juego",
                metodo: "inicio",
                dificultad: this.#selectDif.value,
                parejas: opcionDif?.dataset.parejas || 6,
                tiempo: opcionDif?.dataset.tiempo || 120,
                categoria: this.#selectCat.value,
            });

            window.location.href = `index.php?${params.toString()}`;
        });
    }

    //trae las dificultades y categorias de la bd solo una vez
    async #cargarOpcionesBD() {
        if (this.#opcionesCargadas) return;

        try {
            const res = await fetch("index.php?controlador=C_Cartas&metodo=apiConfiguracion");
            if (!res.ok) return;
            const config = await res.json();

            if (Array.isArray(config?.dificultades) && config.dificultades.length > 0) {
                this.#selectDif.innerHTML = config.dificultades
                    .map((d) => {
                        const parejas = Math.floor(Number(d.cuadricula) / 2);
                        const selected = Number(d.idDificultad) === 2 ? "selected" : "";
                        return `<option value="${d.idDificultad}" data-parejas="${parejas}" data-tiempo="${d.tiempo}" ${selected}>${d.nombre} (${parejas} parejas · ${d.tiempo}s)</option>`;
                    })
                    .join("");
            }

            if (Array.isArray(config?.categorias) && config.categorias.length > 0) {
                this.#selectCat.innerHTML = config.categorias
                    .map((c) => `<option value="${c.idCategoria}">${c.nombre}</option>`)
                    .join("");
            }

            this.#opcionesCargadas = true;
        } catch (_) {
            //si falla deja las que vienen en el html
        }
    }
}

new C_Inicio();