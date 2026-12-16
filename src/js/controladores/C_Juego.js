import { M_Cartas } from "../modelos/M_Cartas.js";
export default class C_Juego {
  #modelo = new M_Cartas();

  #categoria = 76;
  #totalParejas = 6;
  #tiempoRestante = 120;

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

  #cachearDOM() {
    const indicadores = document.querySelectorAll(".juego .hud-valor");
    this.#dom = {
      tiempo: indicadores[0],
      movimientos: indicadores[1],
      parejas: indicadores[2],
      puntuacion: document.querySelector(".juego .hud-puntos"),
      tablero: document.querySelector(".juego .tablero-cartas"),
      btnReiniciar: document.querySelector(".juego .btn-jugar"),
      btnPausar: document.querySelector(".juego .btn-como-jugar"),
    };
  }

  #leerParametrosURL() {
    const params = new URLSearchParams(window.location.search);
    this.#categoria = Number(params.get("categoria")) || 76;
    this.#totalParejas = Number(params.get("parejas")) || 6;
    this.#tiempoRestante = Number(params.get("tiempo")) || 120;
  }

  #registrarEventos() {
    this.#dom.btnReiniciar?.addEventListener("click", () => {
      this.#leerParametrosURL();
      this.iniciarPartida();
    });

    this.#dom.btnPausar?.addEventListener("click", () => {
      if (this.#terminado) return;
      this.#pausado = !this.#pausado;
      this.#dom.tablero?.classList.toggle("pausado", this.#pausado);
      if (this.#dom.btnPausar) {
        this.#dom.btnPausar.textContent = this.#pausado ? "Reanudar" : "Pausar";
      }
    });
  }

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

    // 1. Traer cartas y cartas opuestas de la BD
    const filas = await this.#modelo.obtenerCartasPorCategoria(this.#categoria);
    const seleccionadas = filas.slice(0, this.#totalParejas);
    this.#totalParejas = seleccionadas.length;

    // 2. Crear el mazo con cada carta y su opuesta, y barajarlo
    const mazo = [];
    seleccionadas.forEach((f) => {
      mazo.push({
        idPareja: f.idCarta,
        tipo: "normal",
        nombre: f.nombre,
        mensaje: f.mensaje,
        foto: f.foto,
      });
      mazo.push({
        idPareja: f.idCarta,
        tipo: "opuesta",
        nombre: f.nombreCartaOpuesta,
        mensaje: f.mensajeCartaOpuesta,
        foto: f.fotoCartaOpuesta,
      });
    });
    mazo.sort(() => Math.random() - 0.5);

    // 3. Pintar tablero y arrancar cronómetro
    this.#pintarTablero(mazo);
    this.#actualizarHUD();
    this.#iniciarCronometro();
  }

  #pintarTablero(mazo) {
    if (!this.#dom.tablero) return;
    this.#dom.tablero.innerHTML = "";
    const columnas = mazo.length <= 12 ? 4 : 5;
    this.#dom.tablero.style.setProperty("--columnas", columnas);

    mazo.forEach((carta) => {
      const li = document.createElement("li");
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = `carta ${carta.tipo}`;

      const esImagen = /\.(png|jpe?g|gif|webp|svg)$/i.test(carta.foto ?? "");
      const media = esImagen
        ? `<img src="img/${carta.foto}" alt="${carta.nombre}">`
        : `<span class="emoji-carta">${carta.foto}</span>`;

      btn.innerHTML = `
        <span class="interior">
          <span class="cara dorso"><span class="material-symbols-outlined">help</span></span>
          <span class="cara frente">
            ${media}
            <h3>${carta.nombre}</h3>
            <p>${carta.mensaje}</p>
          </span>
        </span>
      `;

      btn.addEventListener("click", () => this.#voltearCarta(btn, carta));
      li.append(btn);
      this.#dom.tablero.append(li);
    });
  }

  #voltearCarta(btn, carta) {
    if (this.#bloqueado || this.#pausado || this.#terminado) return;
    if (btn.disabled || btn.classList.contains("volteada")) return;

    btn.classList.add("volteada");

    if (!this.#primeraCarta) {
      this.#primeraCarta = { btn, carta };
      return;
    }

    this.#segundaCarta = { btn, carta };
    this.#bloqueado = true;
    this.#movimientos++;
    this.#actualizarHUD();
    this.#comprobarPareja();
  }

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

      if (this.#parejasEncontradas === this.#totalParejas) {
        this.#finalizarPartida(true);
      }
    } else {
      setTimeout(() => {
        b1.classList.remove("volteada");
        b2.classList.remove("volteada");
        this.#resetearTurno();
      }, 1000);
    }
  }

  #resetearTurno() {
    this.#primeraCarta = null;
    this.#segundaCarta = null;
    this.#bloqueado = false;
  }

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

  #finalizarPartida(victoria) {
    this.#terminado = true;
    clearInterval(this.#intervalo);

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

    popup.querySelector("#btnReintentar").addEventListener("click", () => {
      this.#leerParametrosURL();
      this.iniciarPartida();
    });

    document.body.append(popup);
  }
}

new C_Juego();