class C_Inicio {
    #opcionesCargadas = false;

    constructor() {
        this.#registrarEventos();
    }

    #registrarEventos() {
        document.addEventListener("click", async (e) => {
            const btnSolitario = e.target.closest("#btnAbrirDialogSolitario");
            if (btnSolitario) {
                e.preventDefault();
                await this.#cargarOpcionesBD();
                const dialog = document.getElementById("dialogConfigurarPartida");
                if (dialog?.isConnected) {
                    dialog.showModal();
                }
                return;
            }

            const btnCancelar = e.target.closest("#btnCancelarDialog");
            if (btnCancelar) {
                document.getElementById("dialogConfigurarPartida")?.close();
                return;
            }

            const dialog = document.getElementById("dialogConfigurarPartida");
            if (dialog && e.target === dialog) {
                dialog.close();
            }
        });

        document.addEventListener("submit", (e) => {
            const form = e.target.closest("#formConfigurarPartida");
            if (!form) return;

            e.preventDefault();
            const selectDif = document.getElementById("selectDificultadInicio");
            const selectCat = document.getElementById("selectCategoriaInicio");
            const opcionDif = selectDif?.selectedOptions[0];

            const params = new URLSearchParams({
                controlador: "C_Juego",
                metodo: "inicio",
                dificultad: selectDif?.value || 2,
                parejas: opcionDif?.dataset.parejas || 6,
                tiempo: opcionDif?.dataset.tiempo || 120,
                categoria: selectCat?.value || 76,
            });

            window.location.href = `index.php?${params.toString()}`;
        });
    }

    // trae las dificultades y categorias de la bd solo una vez
    async #cargarOpcionesBD() {
        const selectDif = document.getElementById("selectDificultadInicio");
        const selectCat = document.getElementById("selectCategoriaInicio");
        if (!selectDif || !selectCat) return;

        if (this.#opcionesCargadas && selectDif.dataset.cargado === "1") return;

        try {
            const res = await fetch("index.php?controlador=C_Cartas&metodo=apiConfiguracion");
            if (!res.ok) return;
            const config = await res.json();

            //Aqui estamos cargando los datos de la base de datos
            if (Array.isArray(config?.dificultades) && config.dificultades.length > 0) {
                selectDif.innerHTML = config.dificultades
                    .map((d) => {
                        const cuadricula = Number(d.cuadricula ?? d.cuadricula);
                        const tiempo = d.tiempo ?? d.tiempo;
                        const nombre = d.nombre ?? d.nombre;
                        const parejas = Math.floor(cuadricula / 2);
                        const selected = Number(d.id_dificultad) === 2 ? "selected" : "";
                        return `<option value="${d.id_dificultad}" data-parejas="${parejas}" data-tiempo="${tiempo}" ${selected}>${nombre} (${parejas} parejas · ${tiempo}s)</option>`;
                    })
                    .join("");
            }

            if (Array.isArray(config?.categorias) && config.categorias.length > 0) {
                selectCat.innerHTML = config.categorias
                    .map((c) => {
                        const nombre = c.nombre ?? c.nombre ?? "Sin nombre";
                        return `<option value="${c.id_categoria}">${nombre}</option>`;
                    })
                    .join("");
            }

            selectDif.dataset.cargado = "1";
            this.#opcionesCargadas = true;
        } catch (_) {
            // si falla deja las que vienen en el html
        }
    }
}

new C_Inicio();