export default class C_Juego {
    //variables de configuracion por defecto
    #categoria = 76;
    #totalParejas = 6;
    #tiempoRestante = 120;

    //estado actual de la partda
    #primeraCarta = null;
    #segundaCarta = null;
    #bloqueado = false;
    #pausado = false;
    #terminado = false;
    #movimientos = 0;
    #parejasEncontradas = 0;
    #puntuacion = 0;
    #intervalo = null;

    #dom = {};

    constructor() {
        this.#cachearDOM();
        this.#leerParametrosURL();
        this.#registrarEventos();
        this.iniciarPartida();
    }

    //guarda las referencias del html para no estar buscandolas todo el rato
    #cachearDOM() {
        const indicadores = document.querySelectorAll(".juego .hud-valor");
        this.#dom = {
            etiquetaDificultad: document.querySelector(".juego .info-dificultad"),
            tiempo: indicadores[0],
            movimientos: indicadores[1],
            parejas: indicadores[2],
            puntuacion: document.querySelector(".juego .hud-puntos"),
            tablero: document.querySelector(".juego .tablero-cartas"),
        };
    }

    //saca categoria, parejas y tiempo de la url segun la dificultad
    #leerParametrosURL() {
        const params = new URLSearchParams(window.location.search);
        const dif = Number(params.get("dificultad"));
        const parejasPorDif = { 1: 4, 2: 6, 3: 8 };
        const tiempoPorDif = { 1: 90, 2: 120, 3: 150 };
        const nombreDif = { 1: "Fácil", 2: "Normal", 3: "Difícil" };

        this.#categoria = Number(params.get("categoria")) || 76;
        this.#totalParejas = Number(params.get("parejas")) || parejasPorDif[dif] || 6;
        this.#tiempoRestante = Number(params.get("tiempo")) || tiempoPorDif[dif] || 120;

        if (this.#dom.etiquetaDificultad && nombreDif[dif]) {
            this.#dom.etiquetaDificultad.innerHTML = `Dificultad: <strong>${nombreDif[dif]}</strong>`;
        }
    }

    //oculta los poderes de momento pq no estan hechos
    #registrarEventos() {
        document.querySelectorAll(".juego .poder").forEach((el) => {
            el.style.visibility = "hidden";
            el.style.pointerEvents = "none";
        });
    }

    //resetea todo, pide las cartas al servidor y arranca el juego
    async iniciarPartida() {
        clearInterval(this.#intervalo);
        document.querySelector(".popup-juego")?.remove();

        this.#primeraCarta = null;
        this.#segundaCarta = null;
        this.#bloqueado = false;
        this.#pausado = false;
        this.#terminado = false;
        this.#movimientos = 0;
        this.#parejasEncontradas = 0;
        this.#puntuacion = 0;

        try {
            const datos = new FormData();
            datos.append("idCategoria", this.#categoria);

            //peticion post para traer las cartas de esta categoria
            const res = await fetch("index.php?controlador=C_Cartas&metodo=apiCartasCategoria", {
                method: "POST",
                body: datos,
            });

            if (!res.ok) throw new Error("Error al conectar con el servidor.");
            const texto = await res.text();
            let filas;
            try {
                filas = JSON.parse(texto);
            } catch {
                console.error("Respuesta no válida del servidor:", texto);
                throw new Error("El servidor no devolvió un JSON válido. Revisa apiCartasCategoria en C_Cartas.php.");
            }

            if (!Array.isArray(filas) || filas.length === 0) {
                throw new Error(`No hay cartas con carta opuesta en la categoría ${this.#categoria}.`);
            }

            //recorta por si vienen mas de las que toca
            const seleccionadas = filas.slice(0, this.#totalParejas);
            this.#totalParejas = seleccionadas.length;

            //crea el mazo metiendo cada carta y su opuesta y luego lo baraja
            const mazo = [];
            seleccionadas.forEach((f) => {
                mazo.push({
                    idPareja: f.idCarta,
                    tipo: "normal",
                    nombre: f.Nombre ?? f.nombre ?? "",
                    mensaje: f.Mensaje ?? f.mensaje ?? "",
                    foto: f.Foto ?? f.foto ?? "",
                });
                mazo.push({
                    idPareja: f.idCarta,
                    tipo: "opuesta",
                    nombre: f.nombreCartaOpuesta ?? f.NombreCartaOpuesta ?? "",
                    mensaje: f.mensajeCartaOpuesta ?? f.MensajeCartaOpuesta ?? "",
                    foto: f.fotoCartaOpuesta ?? f.FotoCartaOpuesta ?? "",
                });
            });
            mazo.sort(() => Math.random() - 0.5);

            this.#pintarTablero(mazo);
            this.#actualizarHUD();
            this.#iniciarCronometro();
        } catch (error) {
            console.error(error);
            if (this.#dom.tablero) {
                this.#dom.tablero.innerHTML = `<li style="width:100%;color:#fff;text-align:center;padding:20px;">${error.message}</li>`;
            }
        }
    }

    //genera el html de todas las cartas dentro del tablero
    #pintarTablero(mazo) {
        if (!this.#dom.tablero) return;
        this.#dom.tablero.innerHTML = "";

        const columnas = 4;
        const filas = Math.ceil(mazo.length / columnas);

        //mismo ancho en las 3 dificultades para llenar todo el tapete; menos alto en 4 filas pa q no haga scroll
        const anchoCarta = "155px";
        const altoCarta = filas >= 4 ? "128px" : "180px";

        this.#dom.tablero.style.setProperty("--columnas", columnas);
        this.#dom.tablero.dataset.columnas = columnas;
        this.#dom.tablero.style.gap = filas >= 4 ? "10px" : "14px";

        mazo.forEach((carta) => {
            const li = document.createElement("li");
            li.style.width = anchoCarta;
            li.style.height = altoCarta;

            const btn = document.createElement("button");
            btn.type = "button";
            btn.className = `carta ${carta.tipo}`;
            btn.style.width = "100%";
            btn.style.height = "100%";

            const esImagen = /\.(png|jpe?g|gif|webp|svg)$/i.test(carta.foto ?? "");
            const rutaFoto = (carta.foto ?? "").startsWith("img/")
                ? carta.foto
                : `img/${carta.foto}`;

            const media = esImagen
                ? `<img src="${rutaFoto}" alt="${carta.nombre}" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">`
                : `<span class="emoji-carta" style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: ${filas >= 4 ? "3.5rem" : "4.5rem"};">${carta.foto}</span>`;
            
                btn.innerHTML = `
                <span class="interior">
                    <span class="cara dorso"><span class="material-symbols-outlined">help</span></span>
                    <span class="cara frente" style="padding: 0; overflow: hidden;">
                        ${media}
                        <p style="position: absolute; bottom: 0; left: 0; right: 0; margin: 0; padding: 8px 6px; font-size: ${filas >= 4 ? "0.75rem" : "0.85rem"}; line-height: 1.2; color: #fff; background: rgba(0, 0, 0, 0.65); text-align: center; z-index: 1;">${carta.mensaje}</p>
                    </span>
                </span>
            `;

            btn.addEventListener("click", () => this.#voltearCarta(btn, carta));
            li.append(btn);
            this.#dom.tablero.append(li);
        });
    }

    //controla el click al darle la vuelta a una carta
    #voltearCarta(btn, carta) {
        if (this.#bloqueado || this.#pausado || this.#terminado) return;
        if (btn.disabled || btn.classList.contains("volteada")) return;

        btn.classList.add("volteada");

        //si es la primera que giramos en el turno la guardamos y listo
        if (!this.#primeraCarta) {
            this.#primeraCarta = { btn, carta };
            return;
        }

        //si ya es la segunda bloqueamos clicks y comprobamos
        this.#segundaCarta = { btn, carta };
        this.#bloqueado = true;
        this.#movimientos++;
        this.#actualizarHUD();
        this.#comprobarPareja();
    }

    //mira si las dos cartas giradas son pareja (mismo id pero distinto tipo)
    #comprobarPareja() {
        const { btn: b1, carta: c1 } = this.#primeraCarta;
        const { btn: b2, carta: c2 } = this.#segundaCarta;

        const esPareja = c1.idPareja === c2.idPareja && c1.tipo !== c2.tipo;

        if (esPareja) {
            b1.disabled = true;
            b2.disabled = true;
            b1.classList.add("acertada");
            b2.classList.add("acertada");

            this.#parejasEncontradas++;
            this.#puntuacion += 100;
            this.#resetearTurno();
            this.#actualizarHUD();

            //si ya estan todas terminamos con victoria
            if (this.#parejasEncontradas === this.#totalParejas) {
                this.#finalizarPartida(true);
            }
        } else {
            //si falla les damos la vuelta pasado 1 segundo
            setTimeout(() => {
                b1.classList.remove("volteada");
                b2.classList.remove("volteada");
                this.#resetearTurno();
            }, 1000);
        }
    }

    //limpia las cartas seleccionadas para poder jugar el siguiente turno
    #resetearTurno() {
        this.#primeraCarta = null;
        this.#segundaCarta = null;
        this.#bloqueado = false;
    }

    //va restando 1 segundo al contador hasta que llegue a 0
    #iniciarCronometro() {
        this.#intervalo = setInterval(() => {
            if (this.#pausado || this.#terminado) return;

            this.#tiempoRestante--;
            this.#actualizarHUD();

            if (this.#tiempoRestante <= 0) {
                this.#finalizarPartida(false);
            }
        }, 1000);
    }

    //actualiza los textos de arriba con los datos actuales
    #actualizarHUD() {
        if (this.#dom.tiempo) {
            const min = String(Math.floor(this.#tiempoRestante / 60)).padStart(2, "0");
            const seg = String(this.#tiempoRestante % 60).padStart(2, "0");
            this.#dom.tiempo.textContent = `${min}:${seg}`;
        }
        if (this.#dom.movimientos) {
            this.#dom.movimientos.textContent = this.#movimientos;
        }
        if (this.#dom.parejas) {
            this.#dom.parejas.textContent = `${this.#parejasEncontradas} / ${this.#totalParejas}`;
        }
        if (this.#dom.puntuacion) {
            this.#dom.puntuacion.textContent = `${this.#puntuacion} pts`;
        }
    }

    //manda los puntos al backend para guardarlos en la bd
    async #guardarPuntuacionBD() {
        if (this.#puntuacion <= 0) return;

        try {
            const datos = new FormData();
            datos.append("puntos", this.#puntuacion);

            await fetch("index.php?controlador=C_Juego&metodo=guardarPuntuacion", {
                method: "POST",
                body: datos,
            });
        } catch (error) {
            console.error("Error al guardar la puntuación:", error);
        }
    }

    //para el reloj, guarda puntos y saca el popup de final
    async #finalizarPartida(victoria) {
        this.#terminado = true;
        clearInterval(this.#intervalo);

        await this.#guardarPuntuacionBD();

        const popup = document.createElement("div");
        popup.className = "popup-juego";
        popup.innerHTML = `
            <div class="popup-caja">
                <h2>${victoria ? "¡Has ganado!" : "Tiempo agotado"}</h2>
                <p>Puntuación: <strong>${this.#puntuacion} pts</strong> · Movimientos: <strong>${this.#movimientos}</strong></p>
                <div class="popup-botones">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="popup-btn popup-btn-secundario">Volver</a>
                    <button type="button" id="btnReintentar" class="popup-btn popup-btn-principal">Jugar de nuevo</button>
                </div>
            </div>
        `;

        //relee la url y vuelve a empezar si le da a reintentar
        popup.querySelector("#btnReintentar").addEventListener("click", () => {
            this.#leerParametrosURL();
            this.iniciarPartida();
        });

        document.body.append(popup);
    }
}