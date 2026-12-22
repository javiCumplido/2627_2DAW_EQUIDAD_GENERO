// convierte texto que viene del servidor en texto seguro para meterlo en HTML
function escapar(texto) {
    const d = document.createElement("div");
    d.textContent = String(texto ?? "");
    return d.innerHTML;
}

const SEGUNDOS_MEMORIA = 3;
const MS_POR_SEGUNDO = 1000;
const PUNTOS_POR_PAREJA = 100;
const PUNTOS_POR_SEGUNDO_RESTANTE = 5;
const RETARDO_POPUP_MS = 400;
const SEGUNDOS_CONGELADO = 10;

export default class C_Juego {
    #dom = {};
    #mazo = [];
    #cartasVolteadas = [];
    #bloqueado = false;
    #terminado = false;

    #tiempoRestante = 120;
    #timerCronometro = null;
    #movimientos = 0;
    #fallos = 0;
    #parejasEncontradas = 0;
    #totalParejas = 0;
    #idSala = "";
    #puntuacion = 0;

    // Cartas especiales (1 uso cada una)
    #usoCongelar = true;
    #usoQuemar = true;
    #modoQuemar = false;
    #tiempoCongelado = false;
    #timerCongelar = null;

    #idCategoria = 1;
    #idDificultad = 2;

    constructor(contenedor) {
        // Si main.js llama a new C_Juego() sin argumentos, buscamos .mesa-juego
        const raiz = contenedor || document.querySelector(".mesa-juego") || document;

        this.#dom.contenedor = raiz;
        this.#dom.tablero = raiz.querySelector(".tablero-cartas");
        this.#dom.infoDificultad = raiz.querySelector(".info-dificultad strong");

        const valoresHud = raiz.querySelectorAll(".hud-valor");
        this.#dom.tiempo = valoresHud[0] || null;
        this.#dom.movimientos = valoresHud[1] || null;
        this.#dom.parejas = valoresHud[2] || null;
        this.#dom.puntos = raiz.querySelector(".hud-puntos");

        this.#dom.btnQuemar = raiz.querySelector("#btnQuemar");
        this.#dom.btnCongelar = raiz.querySelector("#btnCongelar");

        this.#iniciar();
    }

    async #iniciar() {
        this.#resetEstado();
        this.#enlazarBotonesEspeciales();

        const params = new URLSearchParams(window.location.search);
        this.#idCategoria = params.get("categoria") || params.get("idCategoria") || "";
        this.#idDificultad = params.get("dificultad") || params.get("idDificultad") || "";
        const parejas = params.get("parejas") || "";
        const tiempo = params.get("tiempo") || "";
        this.#idSala = params.get("idSala") || "";

        try {
            const url = `index.php?controlador=C_Juego&metodo=cargarPartida&idSala=${encodeURIComponent(this.#idSala)}&idCategoria=${encodeURIComponent(this.#idCategoria)}&idDificultad=${encodeURIComponent(this.#idDificultad)}&parejas=${encodeURIComponent(parejas)}&tiempo=${encodeURIComponent(tiempo)}`;
            const resp = await fetch(url);
            const data = await resp.json();

            if (!data || !data.ok || !Array.isArray(data.cartas) || data.cartas.length === 0) {
                throw new Error(data?.error || "No se pudieron cargar las cartas.");
            }

            const tiempoDeJuego = Number(data.tiempo);
            if (!Number.isFinite(tiempoDeJuego) || tiempoDeJuego <= 0) {
                throw new Error("La dificultad de la partida no tiene un tiempo valido.");
            }
            this.#tiempoRestante = tiempoDeJuego;
            this.#totalParejas = Math.floor(data.cartas.length / 2);
            if (this.#dom.infoDificultad && data.dificultadNombre) {
                this.#dom.infoDificultad.textContent = data.dificultadNombre;
            }

            this.#mazo = data.cartas;
            this.#pintarTablero(this.#mazo);
            this.#actualizarHUD();

            // Mostrar todas las cartas boca arriba durante 2 segundos antes de empezar
            this.#bloqueado = true;
            const todas = this.#dom.tablero.querySelectorAll(".carta");
            todas.forEach((btn) => btn.classList.add("volteada"));

            setTimeout(() => {
                if (this.#terminado) return;
                todas.forEach((btn) => btn.classList.remove("volteada"));
                this.#bloqueado = false;
                this.#iniciarCronometro();
            }, SEGUNDOS_MEMORIA * MS_POR_SEGUNDO);
        } catch (err) {
            console.error(err);
            if (this.#dom.tablero) {
                this.#dom.tablero.innerHTML = `<li style="color:#fff; text-align:center; padding:2rem; width:100%;">${escapar("Error al cargar la partida: " + err.message)}</li>`;
            }
        }
    }

    #resetEstado() {
        clearInterval(this.#timerCronometro);
        clearTimeout(this.#timerCongelar);

        this.#cartasVolteadas = [];
        this.#bloqueado = false;
        this.#terminado = false;
        this.#movimientos = 0;
        this.#fallos = 0;
        this.#parejasEncontradas = 0;
        this.#puntuacion = 0;

        this.#usoCongelar = true;
        this.#usoQuemar = true;
        this.#modoQuemar = false;
        this.#tiempoCongelado = false;

        if (this.#dom.tiempo) this.#dom.tiempo.classList.remove("tiempo-congelado");
        if (this.#dom.tablero) this.#dom.tablero.classList.remove("tablero-modo-quemar");
    }

    #enlazarBotonesEspeciales() {
        if (this.#dom.btnCongelar) {
            this.#dom.btnCongelar.disabled = false;
            this.#dom.btnCongelar.classList.remove("usada", "activo");
            const estado = this.#dom.btnCongelar.querySelector(".especial-estado");
            if (estado) estado.textContent = "1 uso · 10 s";
            this.#dom.btnCongelar.onclick = () => this.#activarCongelar();
        }

        if (this.#dom.btnQuemar) {
            this.#dom.btnQuemar.disabled = false;
            this.#dom.btnQuemar.classList.remove("usada", "activo");
            const estado = this.#dom.btnQuemar.querySelector(".especial-estado");
            if (estado) estado.textContent = "1 uso";
            this.#dom.btnQuemar.onclick = () => this.#activarModoQuemar();
        }
    }

    #pintarTablero(mazo) {
        if (!this.#dom.tablero) return;
        this.#dom.tablero.innerHTML = "";

        mazo.forEach((carta, index) => {
            const li = document.createElement("li");
            const btn = document.createElement("button");
            btn.type = "button";
            const tipoClase = carta.tipo === "opuesta" ? "opuesta" : "normal";
            btn.className = `carta ${tipoClase}`;
            btn.dataset.index = String(index);
            btn.dataset.pareja = String(carta.idCarta);

            const rutaFoto = this.#normalizarRutaImagen(carta.foto ?? "");
            const esImagen = /\.(png|jpe?g|gif|webp|svg)$/i.test(rutaFoto);
            const nombre = carta.nombre ?? "";
            const mensaje = carta.mensaje ?? nombre;

            const media = esImagen
                ? `<img src="${escapar(rutaFoto)}" alt="${escapar(nombre)}" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; border-radius:inherit;">`
                : `<span class="emoji-carta">${escapar(rutaFoto)}</span>`;

            btn.innerHTML = `
                <span class="interior">
                    <span class="cara dorso">
                        <span>?</span>
                    </span>
                    <span class="cara frente">
                        ${media}
                        <span class="carta-mensaje">${escapar(mensaje)}</span>
                    </span>
                </span>
            `;

            btn.addEventListener("click", () => this.#alPulsarCarta(btn));
            li.appendChild(btn);
            this.#dom.tablero.appendChild(li);
        });
    }

    #normalizarRutaImagen(ruta) {
        if (!ruta) return "";
        return String(ruta).replace(/^\/+/, "");
    }

    #alPulsarCarta(btn) {
        if (this.#terminado || this.#bloqueado) return;
        if (btn.classList.contains("emparejada")) return;

        // Si la carta de fuego está activa, quema esta carta y su opuesta
        if (this.#modoQuemar) {
            this.#quemarPareja(btn);
            return;
        }

        if (btn.classList.contains("volteada")) return;

        btn.classList.add("volteada");
        this.#cartasVolteadas.push(btn);

        if (this.#cartasVolteadas.length === 2) {
            this.#movimientos++;
            this.#comprobarPareja();
            this.#actualizarHUD();
        }
    }

    #comprobarPareja() {
        const [c1, c2] = this.#cartasVolteadas;
        const esPareja = c1.dataset.pareja === c2.dataset.pareja;

        if (esPareja) {
            c1.classList.add("emparejada", "acertada");
            c2.classList.add("emparejada", "acertada");
            this.#cartasVolteadas = [];
            this.#parejasEncontradas++;
            this.#puntuacion += PUNTOS_POR_PAREJA;

            if (this.#parejasEncontradas === this.#totalParejas) {
                this.#finalizarPartida(true);
            }
        } else {
            this.#fallos++;
            this.#bloqueado = true;
            setTimeout(() => {
                c1.classList.remove("volteada");
                c2.classList.remove("volteada");
                this.#cartasVolteadas = [];
                this.#bloqueado = false;
            }, 850);
        }
    }

    // --- CARTA DE HIELO: Congela el tiempo 10 segundos ---
    #activarCongelar() {
        if (!this.#usoCongelar || this.#terminado || this.#bloqueado) return;

        this.#usoCongelar = false;
        this.#tiempoCongelado = true;

        if (this.#dom.btnCongelar) {
            this.#dom.btnCongelar.disabled = true;
            this.#dom.btnCongelar.classList.add("activo");
            const estado = this.#dom.btnCongelar.querySelector(".especial-estado");
            if (estado) estado.textContent = "Congelado (10 s)";
        }

        if (this.#dom.tiempo) this.#dom.tiempo.classList.add("tiempo-congelado");

        this.#timerCongelar = setTimeout(() => {
            this.#tiempoCongelado = false;
            if (this.#dom.tiempo) this.#dom.tiempo.classList.remove("tiempo-congelado");

            if (this.#dom.btnCongelar) {
                this.#dom.btnCongelar.classList.remove("activo");
                this.#dom.btnCongelar.classList.add("usada");
                const estado = this.#dom.btnCongelar.querySelector(".especial-estado");
                if (estado) estado.textContent = "Usada";
            }
        }, SEGUNDOS_CONGELADO * MS_POR_SEGUNDO);
    }

    // --- CARTA DE FUEGO: Quema una carta y su opuesta ---
    #activarModoQuemar() {
        if (!this.#usoQuemar || this.#terminado || this.#bloqueado) return;

        this.#modoQuemar = !this.#modoQuemar;

        if (this.#dom.btnQuemar) {
            this.#dom.btnQuemar.classList.toggle("activo", this.#modoQuemar);
        }
        if (this.#dom.tablero) {
            this.#dom.tablero.classList.toggle("tablero-modo-quemar", this.#modoQuemar);
        }
    }

    #quemarPareja(btnCarta) {
        const idPareja = btnCarta.dataset.pareja;
        const pareja = this.#dom.tablero.querySelectorAll(`.carta[data-pareja="${idPareja}"]`);

        pareja.forEach((el) => {
            el.classList.add("volteada", "emparejada", "quemada");
            el.disabled = true;
        });

        this.#usoQuemar = false;
        this.#modoQuemar = false;

        if (this.#dom.btnQuemar) {
            this.#dom.btnQuemar.classList.remove("activo");
            this.#dom.btnQuemar.classList.add("usada");
            this.#dom.btnQuemar.disabled = true;
            const estado = this.#dom.btnQuemar.querySelector(".especial-estado");
            if (estado) estado.textContent = "Usada";
        }
        if (this.#dom.tablero) {
            this.#dom.tablero.classList.remove("tablero-modo-quemar");
        }

        this.#cartasVolteadas = this.#cartasVolteadas.filter(
            (el) => !el.classList.contains("quemada")
        );

        this.#parejasEncontradas++;
        this.#actualizarHUD();

        if (this.#parejasEncontradas === this.#totalParejas) {
            this.#finalizarPartida(true);
        }
    }

    #iniciarCronometro() {
        clearInterval(this.#timerCronometro);
        this.#timerCronometro = setInterval(() => {
            if (this.#terminado || this.#tiempoCongelado) return;

            this.#tiempoRestante--;
            this.#actualizarHUD();

            if (this.#tiempoRestante <= 0) {
                this.#tiempoRestante = 0;
                this.#actualizarHUD();
                this.#finalizarPartida(false);
            }
        }, MS_POR_SEGUNDO);
    }

    #actualizarHUD() {
        if (this.#dom.tiempo) {
            const min = String(Math.floor(this.#tiempoRestante / 60)).padStart(2, "0");
            const seg = String(this.#tiempoRestante % 60).padStart(2, "0");
            this.#dom.tiempo.textContent = `${min}:${seg}`;
        }
        if (this.#dom.movimientos) {
            this.#dom.movimientos.textContent = `${this.#movimientos}`;
        }
        if (this.#dom.parejas) {
            this.#dom.parejas.textContent = `${this.#parejasEncontradas} / ${this.#totalParejas}`;
        }
        if (this.#dom.puntos) {
            this.#dom.puntos.textContent = `${this.#puntuacion} pts`;
        }
    }

    async #finalizarPartida(victoria) {
        this.#terminado = true;
        this.#bloqueado = true;
        clearInterval(this.#timerCronometro);
        clearTimeout(this.#timerCongelar);

        if (victoria) {
            this.#puntuacion += this.#tiempoRestante * PUNTOS_POR_SEGUNDO_RESTANTE;
            this.#actualizarHUD();
        }

        // toda partida terminada se guarda: el servidor calcula los puntos y comprueba los datos
        let motivoNoGuardado = "";
        try {
            const formData = new FormData();
            formData.append("parejas", String(this.#parejasEncontradas));
            formData.append("victoria", victoria ? "1" : "0");
            formData.append("tiempoRestante", String(Math.max(0, this.#tiempoRestante)));
            formData.append("fallos", String(this.#fallos));
            formData.append("dificultad", String(this.#idDificultad));
            formData.append("categoria", String(this.#idCategoria));
            formData.append("idSala", this.#idSala);

            const respuesta = await fetch("index.php?controlador=C_Juego&metodo=guardarPuntuacion", {
                method: "POST",
                body: formData,
            });
            const resultado = await respuesta.json().catch(() => null);
            if (!resultado || !resultado.ok) {
                motivoNoGuardado = resultado && (resultado.error || resultado.mensaje);
            }
        } catch (e) {
            motivoNoGuardado = e.message;
        }
        if (motivoNoGuardado) {
            console.warn("La puntuación no se ha guardado:", motivoNoGuardado);
        }

        setTimeout(() => {
            this.#mostrarPopup(victoria, motivoNoGuardado);
        }, RETARDO_POPUP_MS);
    }

    #mostrarPopup(victoria, motivoNoGuardado = "") {
        // Si ya existiera un popup previo, lo quitamos
        const previo = document.querySelector(".popup-juego");
        if (previo) previo.remove();

        const popup = document.createElement("div");
        popup.className = "popup-juego";
        popup.innerHTML = `
            <div class="popup-caja">
                <h2>${victoria ? "¡Victoria! 🎉" : "Derrota ⏰"}</h2>
                <p class="popup-mensaje">
                    ${victoria
                        ? `Has completado todas las parejas con <strong>${this.#puntuacion} puntos</strong> en ${this.#movimientos} movimientos.`
                        : `Se ha acabado el tiempo. Has encontrado <strong>${this.#parejasEncontradas} de ${this.#totalParejas}</strong> parejas (${this.#puntuacion} puntos).`
                    }
                </p>
                ${motivoNoGuardado
                    ? `<p class="popup-mensaje popup-aviso">La partida no se ha guardado en el historial (${escapar(motivoNoGuardado)}).</p>`
                    : ""}
                <div class="popup-botones">
                    <button type="button" class="popup-btn popup-btn-principal" id="btnReintentarPopup">
                        Jugar de nuevo
                    </button>
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="popup-btn popup-btn-secundario">
                        Volver al panel
                    </a>
                </div>
            </div>
        `;

        document.body.appendChild(popup);

        const btnReintentar = popup.querySelector("#btnReintentarPopup");
        if (btnReintentar) {
            btnReintentar.addEventListener("click", () => {
                popup.remove();
                this.#iniciar();
            });
        }
    }
}