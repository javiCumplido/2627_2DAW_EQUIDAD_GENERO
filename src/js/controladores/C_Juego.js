import { M_Cartas } from "../modelos/M_Cartas.js";
 
export default class C_Juego {
  dificultad = 1;
  categoria = 76; // Cambiado de 69 a 76 (Corresponsabilidad) para que coincida con tu BD
 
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
 
  // Vista previa: las cartas se muestran boca arriba antes de empezar
  #TIEMPO_VISTA_PREVIA = 2000; // ms que se ven las cartas
  #DURACION_GIRO = 500; // ms; debe coincidir con la transición de .interior en el CSS
 
  // Estado de la partida
  #filasOriginales = [];
  #primeraSeleccion = null;
  #segundaSeleccion = null;
  #bloqueado = false;
  #pausado = false;
  #juegoTerminado = false;
  #preparando = false;
  #idReparto = 0; // Identifica el reparto en curso (permite cancelarlo al reiniciar)
 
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
    const indicadores = document.querySelectorAll(".juego .hud-valor");
    this.#dom = {
      etiquetaDificultad: document.querySelector(".juego .info-dificultad"),
      tiempo: indicadores[0],
      movimientos: indicadores[1],
      parejas: indicadores[2],
      zona: document.querySelector(".juego .zona-tablero"),
      tablero: document.querySelector(".juego .tablero-cartas"),
      btnReiniciar: document.querySelector("#btnReiniciar"),
      btnPausar: document.querySelector("#btnPausar"),
      puntuacion: document.querySelector("#puntosJuego"),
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
    clearInterval(this.#intervaloTiempo);
    const idReparto = ++this.#idReparto;
    this.#dom.zona?.querySelector(".mazo-reparto")?.remove();
    if (this.#dom.zona) this.#dom.zona.style.paddingBottom = "";
 
    const config =
      this.#configNiveles[this.dificultad] || this.#configNiveles[2];
    this.#maxMovimientos = config.maxMovimientos;
    this.#tiempoRestante = config.tiempoSegundos;
 
    this.#primeraSeleccion = null;
    this.#segundaSeleccion = null;
    this.#bloqueado = false;
    this.#pausado = false;
    this.#juegoTerminado = false;
    this.#movimientos = 0;
    this.#parejasEncontradas = 0;
    this.#puntuacion = 0;
 
    if (this.#dom.btnPausar) {
      this.#dom.btnPausar.innerHTML = `
        <span class="material-symbols-outlined">pause</span>
        <span>Pausar</span>
      `;
    }
 
    if (this.#dom.etiquetaDificultad) {
      this.#dom.etiquetaDificultad.innerHTML = `Dificultad: <strong>${config.etiqueta}</strong>`;
    }
 
    if (this.#filasOriginales.length === 0) {
      const modeloCartas = new M_Cartas();
      this.#filasOriginales = await modeloCartas.cartaCategoria(this.categoria);
    }
 
    // Si mientras se cargaban las cartas se reinició otra partida, esta se descarta
    if (idReparto !== this.#idReparto) return;
 
    const filasSeleccionadas = this.#barajar(this.#filasOriginales).slice(
      0,
      config.parejas,
    );
    this.#totalParejas = filasSeleccionadas.length;
 
    const mazoCompleto = this.#prepararMazo(filasSeleccionadas);
    this.#pintarTablero(mazoCompleto);
    this.#actualizarMarcadores();
 
    // Reparto animado: el tablero y el cronómetro quedan bloqueados hasta terminar
    this.#preparando = true;
    this.#bloqueado = true;
    this.#dom.tablero.classList.add("repartiendo");
 
    const completado = await this.#repartirCartas(idReparto);
    if (!completado) return; // Otra partida ha tomado el relevo
 
    const vistaTerminada = await this.#vistaPrevia(idReparto);
    if (!vistaTerminada) return;
 
    this.#preparando = false;
    this.#bloqueado = false;
    this.#dom.tablero.classList.remove("repartiendo");
    this.#iniciarCronometro();
  }
 
  /**
   * Da la vuelta a todas las cartas, las deja visibles unos segundos
   * y vuelve a taparlas. Devuelve false si se cancela (al reiniciar).
   */
  async #vistaPrevia(idReparto) {
    const botones = [...this.#dom.tablero.querySelectorAll("button")];
    const escalon = 40; // ms entre carta y carta al girar
    const cancelada = () => idReparto !== this.#idReparto;
 
    await this.#esperar(250);
    if (cancelada()) return false;
 
    botones.forEach((boton, i) =>
      setTimeout(() => boton.classList.add("volteada"), i * escalon),
    );
    await this.#esperar(
      botones.length * escalon + this.#DURACION_GIRO + this.#TIEMPO_VISTA_PREVIA,
    );
    if (cancelada()) return false;
 
    botones.forEach((boton, i) =>
      setTimeout(() => boton.classList.remove("volteada"), i * escalon),
    );
    await this.#esperar(botones.length * escalon + this.#DURACION_GIRO);
    return !cancelada();
  }
 
  #esperar(ms) {
    return new Promise((resolver) => setTimeout(resolver, ms));
  }
 
  /**
   * Anima el reparto: un mazo apoyado en la mesa (vista en primera persona)
   * del que van saliendo las cartas hacia su hueco del tablero.
   * Devuelve false si el reparto se cancela (por ejemplo, al reiniciar).
   */
  async #repartirCartas(idReparto) {
    const { zona, tablero } = this.#dom;
    const cartas = [...tablero.children];
 
    const mostrarTodas = () =>
      cartas.forEach((c) => c.classList.remove("por-repartir"));
 
    const sinAnimacion =
      !zona ||
      cartas.length === 0 ||
      window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (sinAnimacion) {
      mostrarTodas();
      return true;
    }
 
    const PERSPECTIVA = 900;
    const INCLINACION = 55; // grados: cuánto "tumbado" se ve el mazo
    const GROSOR_CAPA = 2; // px entre capas del mazo
 
    const total = cartas.length;
    const numCapas = Math.min(12, total);
    const ancho = cartas[0].offsetWidth;
    const alto = cartas[0].offsetHeight;
 
    // Mazo centrado y debajo del tablero: se reserva hueco para que no tape cartas
    const reserva = alto * 0.85;
    zona.style.paddingBottom = `${reserva}px`;
    const izquierda = (zona.clientWidth - ancho) / 2;
    const arriba = tablero.offsetTop + tablero.offsetHeight + (reserva - alto) / 2;
    const centroMazoX = izquierda + ancho / 2;
    const centroMazoY = arriba + alto / 2;
 
    const mazo = document.createElement("div");
    mazo.className = "mazo-reparto";
    mazo.style.cssText = `width:${ancho}px;height:${alto}px;left:${izquierda}px;top:${arriba}px;`;
 
    const capas = [];
    for (let i = 0; i < numCapas; i++) {
      const capa = document.createElement("div");
      capa.className = "capa";
      capa.style.setProperty("--i", i);
      capa.innerHTML = `<span class="material-symbols-outlined">help</span>`;
      mazo.append(capa);
      capas.push(capa);
    }
    zona.append(mazo);
 
    const transformacion = (x, y, inclinacion, giro, z) =>
      `translate3d(${x}px, ${y}px, 0) perspective(${PERSPECTIVA}px) ` +
      `rotateX(${inclinacion}deg) rotateZ(${giro}deg) translateZ(${z}px)`;
 
    const paso = Math.max(60, Math.min(140, 1800 / total)); // ms entre cartas
    const duracion = 650;
    let ultimaAnimacion = null;
 
    for (let i = 0; i < total; i++) {
      if (idReparto !== this.#idReparto) {
        mazo.remove();
        return false;
      }
 
      const carta = cartas[i];
 
      // El mazo va adelgazando a medida que se reparte
      const capasAntes = Math.ceil((numCapas * (total - i)) / total);
      const capasDespues = Math.ceil((numCapas * (total - i - 1)) / total);
      capas.forEach((capa, idx) => {
        capa.style.display = idx < capasDespues ? "" : "none";
      });
      const zInicio = (capasAntes - 1) * GROSOR_CAPA;
 
      // Desplazamiento desde el hueco final hasta el mazo
      const dx = centroMazoX - (carta.offsetLeft + carta.offsetWidth / 2);
      const dy = centroMazoY - (carta.offsetTop + carta.offsetHeight / 2);
      const giro = Math.random() * 10 - 5;
 
      carta.classList.remove("por-repartir");
      carta.style.zIndex = 30;
 
      const animacion = carta.animate(
        [
          {
            offset: 0,
            transform: transformacion(dx, dy, INCLINACION, giro, zInicio),
            boxShadow: "0 2px 4px rgba(0, 0, 0, 0.4)",
          },
          {
            offset: 0.45,
            transform: transformacion(dx * 0.45, dy * 0.45 - 40, 25, giro * 0.3, 70),
            boxShadow: "0 24px 36px rgba(0, 0, 0, 0.45)",
          },
          {
            offset: 1,
            transform: transformacion(0, 0, 0, 0, 0),
            boxShadow: "0 0 0 rgba(0, 0, 0, 0)",
          },
        ],
        { duration: duracion, easing: "cubic-bezier(0.2, 0.7, 0.2, 1)" },
      );
      animacion.finished
        .then(() => (carta.style.zIndex = ""))
        .catch(() => {});
      ultimaAnimacion = animacion;
 
      await this.#esperar(paso);
    }
 
    await ultimaAnimacion?.finished.catch(() => {});
    mazo.remove();
    zona.style.paddingBottom = "";
 
    if (idReparto !== this.#idReparto) return false;
    mostrarTodas();
    return true;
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
      caja.classList.add("por-repartir");
 
      // Cada carta tiene dos caras: dorso (?) y frente (contenido).
      // Al añadir la clase "volteada" gira con una transición CSS.
      const boton = document.createElement("button");
      boton.type = "button";
      boton.classList.add("carta", carta.tipo);
      boton.innerHTML = `
        <span class="interior">
          <span class="cara dorso">
            <span class="material-symbols-outlined">help</span>
          </span>
          <span class="cara frente">
            <img src="img/${carta.foto}" alt="${carta.nombre}">
            <h3>${carta.nombre}</h3>
            <p>${carta.mensaje}</p>
          </span>
        </span>
      `;
 
      caja.append(boton);
      this.#dom.tablero.append(caja);
 
      boton.addEventListener("click", () => {
        this.#gestionarClic(boton, carta);
      });
    });
  }
 
  #mostrarCarta(boton) {
    boton.classList.add("volteada");
  }
 
  #taparCarta(boton) {
    boton.classList.remove("volteada");
  }
 
  #gestionarClic(boton, carta) {
    if (this.#bloqueado || this.#pausado || this.#juegoTerminado) return;
    if (boton.classList.contains("volteada")) return;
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
      this.#puntuacion += 100 + Math.floor(this.#tiempoRestante / 10) * 5;
      this.#actualizarMarcadores();
      this.#resetearTurno();
 
      if (this.#parejasEncontradas === this.#totalParejas) {
        this.#finalizarPartida(true);
        return;
      }
    } else {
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
    if (this.#juegoTerminado || this.#preparando) return;
 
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
 