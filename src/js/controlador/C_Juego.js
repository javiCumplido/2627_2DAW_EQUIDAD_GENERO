import { M_Cartas } from "../modelos/M_Cartas.js";

export default class C_Juego {
  dificultad = 1;
  categoria = 69;

  // Configuración por nivel de dificultad
  #configNiveles = {
    1: {
      parejas: 4,
      maxMovimientos: 14,
      tiempoSegundos: 120,
      etiqueta: "Fácil",
    },
    2: {
      parejas: 6,
      maxMovimientos: 20,
      tiempoSegundos: 150,
      etiqueta: "Normal",
    },
    3: {
      parejas: 10,
      maxMovimientos: 32,
      tiempoSegundos: 210,
      etiqueta: "Difícil",
    },
  };

  // Estado de la partida
  #filasOriginales = [];
  #primeraSeleccion = null;
  #segundaSeleccion = null;
  #bloqueado = false;
  #pausado = false;
  #juegoTerminado = false;

  // Marcadores
  #movimientos = 0;
  #maxMovimientos = 20;
  #parejasEncontradas = 0;
  #totalParejas = 6;
  #puntuacion = 0;
  #tiempoRestante = 150;
  #intervaloTiempo = null;

  // Referencias al DOM
  #dom = {};

  constructor() {
    this.#cachearDOM();
    this.#registrarEventosBotones();
    this.iniciarPartida();
  }
  #cachearDOM() {
    const indicadores = document.querySelectorAll(
      ".juego section > div:nth-child(2) strong",
    );
    this.#dom = {
      etiquetaDificultad: document.querySelector(
        ".juego section > div:nth-child(1) div span:first-child",
      ),
      tiempo: indicadores[0],
      movimientos: indicadores[1],
      parejas: indicadores[2],
      tablero: document.querySelector(".juego section ul"),
      btnReiniciar: document.querySelector(".juego section .boton-verde"),
      btnPausar: document.querySelector(".juego section .boton-morado"),
      puntuacion: document.querySelector(".juego aside > div strong"),
    };
  }

  #registrarEventosBotones() {
    this.#dom.btnReiniciar?.addEventListener("click", () => {
      this.iniciarPartida();
    });

    this.#dom.btnPausar?.addEventListener("click", () => {
      this.#alternarPausa();
    });
  }

  async iniciarPartida() {
    // Detener cronómetro previo si existía
    clearInterval(this.#intervaloTiempo);

    // Cargar configuración según this.dificultad
    const config =
      this.#configNiveles[this.dificultad] || this.#configNiveles[2];
    this.#maxMovimientos = config.maxMovimientos;
    this.#tiempoRestante = config.tiempoSegundos;

    // Resetear estados
    this.#primeraSeleccion = null;
    this.#segundaSeleccion = null;
    this.#bloqueado = false;
    this.#pausado = false;
    this.#juegoTerminado = false;
    this.#movimientos = 0;
    this.#parejasEncontradas = 0;
    this.#puntuacion = 0;

    // Restaurar apariencia del botón de pausa por si se reinició estando pausado
    if (this.#dom.btnPausar) {
      this.#dom.btnPausar.innerHTML = `
        <span class="material-symbols-outlined">pause</span>
        <span>Pausar</span>
      `;
    }

    if (this.#dom.etiquetaDificultad) {
      this.#dom.etiquetaDificultad.textContent = `Dificultad: ${config.etiqueta}`;
    }

    // Traer cartas del modelo solo la primera vez (en reinicios reutilizamos)
    if (this.#filasOriginales.length === 0) {
      const modeloCartas = new M_Cartas();
      this.#filasOriginales = await modeloCartas.cartaCategoria(this.categoria);
    }

    // Barajar filas y quedarnos con el número de parejas del nivel
    const filasSeleccionadas = this.#barajar(this.#filasOriginales).slice(
      0,
      config.parejas,
    );
    this.#totalParejas = filasSeleccionadas.length;

    const mazoCompleto = this.#prepararMazo(filasSeleccionadas);
    this.#pintarTablero(mazoCompleto);
    this.#actualizarMarcadores();
    this.#iniciarCronometro();
  }

  #prepararMazo(datosFilas) {
    const mazo = [];

    datosFilas.forEach((fila) => {
      mazo.push({
        idPareja: fila.idCarta,
        idPropia: fila.idCarta,
        tipo: "normal",
        nombre: fila.nombre,
        mensaje: fila.mensaje,
        foto: fila.foto,
      });

      mazo.push({
        idPareja: fila.idCarta,
        idPropia: fila.idCartaOpuesta,
        tipo: "opuesta",
        nombre: fila.nombreCartaOpuesta,
        mensaje: fila.mensajeCartaOpuesta,
        foto: fila.fotoCartaOpuesta,
      });
    });

    return this.#barajar(mazo);
  }

  #barajar(array) {
    const copia = [...array];
    for (let i = copia.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [copia[i], copia[j]] = [copia[j], copia[i]];
    }
    return copia;
  }

  #pintarTablero(mazo) {
    this.#dom.tablero.innerHTML = "";

    mazo.forEach((carta) => {
      const caja = document.createElement("li");
      const boton = document.createElement("button");
      boton.classList.add("reverso");

      const reverso = document.createElement("span");
      reverso.classList.add("material-symbols-outlined");
      reverso.innerText = "help";

      boton.append(reverso);
      caja.append(boton);
      this.#dom.tablero.append(caja);

      boton.addEventListener("click", () => {
        this.#gestionarClic(boton, carta);
      });
    });
  }

  #mostrarCarta(boton, carta) {
    boton.classList.remove("reverso");
    boton.classList.add(carta.tipo);
    boton.innerHTML = `
      <img src="./img/${carta.foto}" alt="${carta.nombre}">
      <h3>${carta.nombre}</h3>
      <p>${carta.mensaje}</p>
    `;
  }

  #taparCarta(boton) {
    boton.classList.add("reverso");
    boton.classList.remove("normal", "opuesta");
    boton.innerHTML = `<span class="material-symbols-outlined">help</span>`;
  }

  #gestionarClic(boton, carta) {
    if (this.#bloqueado || this.#pausado || this.#juegoTerminado) return;
    if (!boton.classList.contains("reverso")) return;

    this.#mostrarCarta(boton, carta);

    if (!this.#primeraSeleccion) {
      this.#primeraSeleccion = { boton, carta };
      return;
    }

    this.#segundaSeleccion = { boton, carta };
    this.#movimientos++;
    this.#actualizarMarcadores();
    this.#comprobarPareja();
  }

  #comprobarPareja() {
    const { boton: btn1, carta: carta1 } = this.#primeraSeleccion;
    const { boton: btn2, carta: carta2 } = this.#segundaSeleccion;

    const esPareja =
      carta1.idPareja === carta2.idPareja &&
      carta1.idPropia !== carta2.idPropia;

    if (esPareja) {
      btn1.classList.add("acertada");
      btn2.classList.add("acertada");
      btn1.disabled = true;
      btn2.disabled = true;

      this.#parejasEncontradas++;
      // +100 pts base por pareja + bonus por tiempo restante
      this.#puntuacion += 100 + Math.floor(this.#tiempoRestante / 10) * 5;
      this.#actualizarMarcadores();
      this.#resetearTurno();

      // Comprobar victoria
      if (this.#parejasEncontradas === this.#totalParejas) {
        this.#finalizarPartida(true);
        return;
      }
    } else {
      // Penalización leve por fallo (mínimo 0 pts)
      this.#puntuacion = Math.max(0, this.#puntuacion - 15);
      this.#actualizarMarcadores();

      this.#bloqueado = true;
      setTimeout(() => {
        this.#taparCarta(btn1);
        this.#taparCarta(btn2);
        this.#resetearTurno();
        this.#comprobarDerrotaPorMovimientos();
      }, 1200);
      return;
    }

    this.#comprobarDerrotaPorMovimientos();
  }

  #comprobarDerrotaPorMovimientos() {
    if (!this.#juegoTerminado && this.#movimientos >= this.#maxMovimientos) {
      this.#finalizarPartida(false, "Has agotado todos tus movimientos.");
    }
  }

  #resetearTurno() {
    this.#primeraSeleccion = null;
    this.#segundaSeleccion = null;
    this.#bloqueado = false;
  }

  #iniciarCronometro() {
    this.#intervaloTiempo = setInterval(() => {
      if (this.#pausado || this.#juegoTerminado) return;

      this.#tiempoRestante--;
      this.#actualizarMarcadores();

      if (this.#tiempoRestante <= 0) {
        this.#finalizarPartida(false, "Se ha acabado el tiempo.");
      }
    }, 1000);
  }

  #alternarPausa() {
    if (this.#juegoTerminado) return;

    this.#pausado = !this.#pausado;
    this.#dom.tablero.classList.toggle("pausado", this.#pausado);

    if (this.#pausado) {
      this.#dom.btnPausar.innerHTML = `
        <span class="material-symbols-outlined">play_arrow</span>
        <span>Reanudar</span>
      `;
    } else {
      this.#dom.btnPausar.innerHTML = `
        <span class="material-symbols-outlined">pause</span>
        <span>Pausar</span>
      `;
    }
  }

  #actualizarMarcadores() {
    if (this.#dom.tiempo) {
      const minutos = String(Math.floor(this.#tiempoRestante / 60)).padStart(
        2,
        "0",
      );
      const segundos = String(this.#tiempoRestante % 60).padStart(2, "0");
      this.#dom.tiempo.textContent = `${minutos}:${segundos}`;
    }

    if (this.#dom.movimientos) {
      this.#dom.movimientos.textContent = `${this.#movimientos} / ${this.#maxMovimientos}`;
    }

    if (this.#dom.parejas) {
      this.#dom.parejas.textContent = `${this.#parejasEncontradas} / ${this.#totalParejas}`;
    }

    if (this.#dom.puntuacion) {
      this.#dom.puntuacion.textContent = `${this.#puntuacion} pts`;
    }
  }

  #finalizarPartida(victoria, motivo = "") {
    this.#juegoTerminado = true;
    clearInterval(this.#intervaloTiempo);

    if (victoria) {
      // Bonus final por movimientos sobrantes
      const movimientosSobrantes = this.#maxMovimientos - this.#movimientos;
      this.#puntuacion += movimientosSobrantes * 20;
      this.#actualizarMarcadores();

      setTimeout(() => {
        alert(
          `¡Enhorabuena! Has encontrado todas las parejas.\nPuntuación final: ${this.#puntuacion} pts`,
        );
      }, 300);
    } else {
      setTimeout(() => {
        alert(
          `Fin de la partida. ${motivo}\nPuntuación: ${this.#puntuacion} pts`,
        );
      }, 300);
    }
  }
}
