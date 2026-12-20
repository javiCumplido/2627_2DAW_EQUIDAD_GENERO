// convierte texto que viene del servidor en texto seguro para meterlo en HTML
function escapar(texto) {
    const d = document.createElement("div");
    d.textContent = String(texto ?? "");
    return d.innerHTML;
}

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

            if (selectDif?.dataset.cargado !== "1" || !selectDif.value || !selectCat?.value) {
                this.#avisarSinOpciones();
                return;
            }

            const params = new URLSearchParams({
                controlador: "C_Juego",
                metodo: "inicio",
                dificultad: selectDif.value,
                parejas: opcionDif?.dataset.parejas || "",
                tiempo: opcionDif?.dataset.tiempo || "",
                categoria: selectCat.value,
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
            if (!res.ok) {
                this.#avisarSinOpciones();
                return;
            }
            const config = await res.json();

            // trae las dificultades y categorias de la bd
            if (Array.isArray(config?.dificultades) && config.dificultades.length > 0) {
                selectDif.innerHTML = config.dificultades
                    .map((d) => {
                        const cuadricula = Number(d.cuadricula);
                        const tiempo = Number(d.tiempo);
                        const parejas = Math.floor(cuadricula / 2);
                        const selected = Number(d.id_dificultad) === 2 ? "selected" : "";
                        return `<option value="${Number(d.id_dificultad)}" data-parejas="${parejas}" data-tiempo="${tiempo}" ${selected}>${escapar(d.nombre)} (${parejas} parejas · ${tiempo}s)</option>`;
                    })
                    .join("");
            }

            if (Array.isArray(config?.categorias) && config.categorias.length > 0) {
                selectCat.innerHTML = config.categorias
                    .map((c) => {
                        return `<option value="${Number(c.id_categoria)}">${escapar(c.nombre || "Sin nombre")}</option>`;
                    })
                    .join("");
            }

            if (!selectDif.options.length || !selectCat.options.length) {
                this.#avisarSinOpciones();
                return;
            }

            selectDif.dataset.cargado = "1";
            this.#opcionesCargadas = true;
        } catch (_) {
            this.#avisarSinOpciones();
        }
    }

    // sin categorias y dificultades de la bd no se puede jugar: se avisa en el cuadro
    #avisarSinOpciones() {
        const form = document.getElementById("formConfigurarPartida");
        if (!form || form.querySelector(".aviso-sin-opciones")) return;

        const aviso = document.createElement("p");
        aviso.className = "aviso-sin-opciones";
        aviso.setAttribute("role", "alert");
        aviso.textContent = "No se han podido cargar las categorías y dificultades. Cierra el cuadro y vuelve a intentarlo.";
        form.prepend(aviso);
    }
}

new C_Inicio();