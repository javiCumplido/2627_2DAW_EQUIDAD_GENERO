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
  #DURACION_GIRO = 600; // ms; debe coincidir con la transición de .interior en el CSS
 
  // Estado de la partida
  #filasOriginales = [];
  #primeraSeleccion = null;
  #segundaSeleccion = null;
  #bloqueado = false;
  #pausado = false;
  #juegoTerminado = false;
  #preparando = false;
  #idReparto = 0; // Identifica el reparto en curso (permite cancelarlo al reiniciar)
  // Cartas especiales (un solo uso por partida)
  #DURACION_HIELO = 10; // segundos que se congela el tiempo
  #modoQuemar = false;
  #quemaUsada = false;
  #hieloUsado = false;
  #congelado = false;
  #temporizadorHielo = null;
  #quemadas = 0; // parejas quemadas
  #cartasTablero = [];
  #capaHielo = null;
 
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
      ".juego .hud-valor",
    );
    this.#dom = {
      etiquetaDificultad: document.querySelector(
        ".juego .info-dificultad",
      ),
      tiempo: indicadores[0],
      movimientos: indicadores[1],
      parejas: indicadores[2],
      zona: document.querySelector(".juego .zona-tablero"),
      tablero: document.querySelector(".juego .tablero-cartas"),
      btnReiniciar: document.querySelector(
        ".juego .botones-formulario .btn-jugar",
      ),
      btnPausar: document.querySelector(
        ".juego .botones-formulario .btn-como-jugar",
      ),
      puntuacion: document.querySelector(".juego .hud-puntos"),
      btnQuemar: document.querySelector("#btnQuemar"),
      btnCongelar: document.querySelector("#btnCongelar"),
    };
  }
 
  #registrarEventosBotones() {
    this.#dom.btnReiniciar?.addEventListener("click", () => {
      this.iniciarPartida();
    });
 
    this.#dom.btnPausar?.addEventListener("click", () => {
      this.#alternarPausa();
    });
 
    this.#dom.btnQuemar?.addEventListener("click", () => this.#alternarQuemar());
    this.#dom.btnCongelar?.addEventListener("click", () => this.#congelarTiempo());
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && this.#modoQuemar) this.#alternarQuemar();
    });
  }
 
  async iniciarPartida() {
    clearInterval(this.#intervaloTiempo);
    const idReparto = ++this.#idReparto;
    document.querySelector(".popup-juego")?.remove();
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
 
    // Las cartas especiales se recuperan en cada partida nueva
    this.#modoQuemar = false;
    this.#quemaUsada = false;
    this.#hieloUsado = false;
    this.#quemadas = 0;
    this.#descongelar();
    this.#cartasTablero = [];
    this.#dom.tablero?.classList.remove("modo-quemar");
    this.#refrescarEspeciales();
 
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
    this.#refrescarEspeciales();
 
    const completado = await this.#repartirCartas(idReparto);
    if (!completado) return; // Otra partida ha tomado el relevo
 
    const vistaTerminada = await this.#vistaPrevia(idReparto);
    if (!vistaTerminada) return;
 
    this.#preparando = false;
    this.#bloqueado = false;
    this.#dom.tablero.classList.remove("repartiendo");
    this.#refrescarEspeciales();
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
      setTimeout(() => this.#girar(boton, true), i * escalon),
    );
    await this.#esperar(
      botones.length * escalon + this.#DURACION_GIRO + this.#TIEMPO_VISTA_PREVIA,
    );
    if (cancelada()) return false;
 
    botones.forEach((boton, i) =>
      setTimeout(() => this.#girar(boton, false), i * escalon),
    );
    await this.#esperar(botones.length * escalon + this.#DURACION_GIRO);
    return !cancelada();
  }
 
  async #barajarMazo(capas, ancho, grosor, caida) {
    const tf = (x, giro, z) =>
      `translateX(${x}px) rotateZ(${giro}deg) translateZ(${z}px)`;
 
    const animaciones = capas.map((capa, i) => {
      const z = i * grosor;
      const lado = i % 2 ? 1 : -1;
      return capa.animate(
        [
          { offset: 0, opacity: 0, transform: tf(0, 0, z + caida) },
          { offset: 0.22, opacity: 1, transform: tf(0, 0, z) },
          { offset: 0.42, transform: tf(lado * ancho * 0.42, lado * 6, z + (lado > 0 ? 8 : 0)) },
          { offset: 0.62, transform: tf(0, 0, z) },
          { offset: 0.8, transform: tf(lado * ancho * 0.3, lado * 4, z + (lado > 0 ? 6 : 0)) },
          { offset: 1, transform: tf(0, 0, z) },
        ],
        { duration: 1100, delay: i * 25, easing: "ease-in-out", fill: "backwards" },
      );
    });
    await Promise.all(animaciones.map((a) => a.finished.catch(() => {})));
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
 
    const INCLINACION = 55; // grados: cuánto "tumbado" se ve el mazo
    const GROSOR_CAPA = 2; // px entre capas del mazo
 
    const total = cartas.length;
    const numCapas = Math.min(12, total);
    const ancho = cartas[0].offsetWidth;
    const alto = cartas[0].offsetHeight;
 
    // Todo se escala con el tamaño de la carta (pantalla completa, móvil, etc.)
    const k = alto / 220;
    const PERSPECTIVA = Math.max(900, Math.round(alto * 4));
 
    // Mazo centrado y debajo del tablero: se reserva hueco para que no tape cartas
    const reserva = alto * 1.1;
    zona.style.paddingBottom = `${reserva}px`;
 
    const mazo = document.createElement("div");
    mazo.className = "mazo-reparto";
    mazo.style.width = `${ancho}px`;
    mazo.style.height = `${alto}px`;
    mazo.style.transform = `perspective(${PERSPECTIVA}px) rotateX(55deg)`;
 
    // Se recalcula en cada carta por si cambia el tamaño (p. ej. pantalla completa)
    let centroMazoX = 0;
    let centroMazoY = 0;
    const colocarMazo = () => {
      const izquierda = (zona.clientWidth - mazo.offsetWidth) / 2;
      const arriba =
        tablero.offsetTop + tablero.offsetHeight + (reserva - mazo.offsetHeight) / 2;
      mazo.style.left = `${izquierda}px`;
      mazo.style.top = `${arriba}px`;
      centroMazoX = izquierda + mazo.offsetWidth / 2;
      centroMazoY = arriba + mazo.offsetHeight / 2;
    };
 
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
    colocarMazo();
 
    // Si el tablero y el mazo no caben en la ventana, se centra la vista en ellos
    const medida = zona.getBoundingClientRect();
    if (medida.top < 0 || medida.bottom > window.innerHeight) {
      zona.scrollIntoView({ block: "center", behavior: "smooth" });
    }
 
    // El mazo cae sobre la mesa y se baraja antes de repartir
    await this.#barajarMazo(capas, ancho, GROSOR_CAPA, alto * 0.7);
    if (idReparto !== this.#idReparto) {
      mazo.remove();
      zona.style.paddingBottom = "";
      return false;
    }
 
    const transformacion = (x, y, inclinacion, giro, z) =>
      `translate3d(${x}px, ${y}px, 0) perspective(${PERSPECTIVA}px) ` +
      `rotateX(${inclinacion}deg) rotateZ(${giro}deg) translateZ(${z}px)`;
 
    const paso = Math.max(60, Math.min(140, 1800 / total)); // ms entre cartas
    const duracion = 750;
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
      colocarMazo();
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
            easing: "cubic-bezier(0.2, 0.7, 0.3, 1)",
          },
          {
            offset: 0.5,
            transform: transformacion(dx * 0.4, dy * 0.4 - 50 * k, 22, giro * 0.3, 80 * k),
            boxShadow: "0 28px 40px rgba(0, 0, 0, 0.45)",
            easing: "ease-in",
          },
          {
            offset: 0.82,
            transform: transformacion(0, 0, -6, 0, 6 * k),
            boxShadow: "0 6px 10px rgba(0, 0, 0, 0.35)",
            easing: "ease-out",
          },
          {
            offset: 1,
            transform: transformacion(0, 0, 0, 0, 0),
            boxShadow: "0 0 0 rgba(0, 0, 0, 0)",
          },
        ],
        { duration: duracion },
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
    this.#cartasTablero = [];
 
    // Más columnas cuantas más cartas haya, para que el tablero no crezca en alto
    const columnas = mazo.length <= 12 ? 4 : 5;
    this.#dom.tablero.style.setProperty("--columnas", columnas);
    this.#dom.tablero.dataset.columnas = columnas;
 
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
            ${this.#dibujoCarta(carta)}
            <h3>${carta.nombre}</h3>
            <p>${carta.mensaje}</p>
          </span>
        </span>
      `;
 
      caja.append(boton);
      this.#dom.tablero.append(caja);
      this.#cartasTablero.push({ boton, caja, carta });
 
      // Se escucha en toda la casilla (no solo en el botón) para que el clic
      // funcione también sobre las caras en 3D
      caja.addEventListener("click", () => {
        this.#gestionarClic(boton, carta);
      });
    });
  }
 
  // Gira la carta; la clase "girando" la eleva un instante mientras da la vuelta
  #girar(boton, bocaArriba) {
    boton.classList.toggle("volteada", bocaArriba);
    boton.classList.remove("girando");
    void boton.offsetWidth; // reinicia la animación si ya estaba en marcha
    boton.classList.add("girando");
    clearTimeout(boton._temporizadorGiro);
    boton._temporizadorGiro = setTimeout(
      () => boton.classList.remove("girando"),
      this.#DURACION_GIRO,
    );
  }
 
  // La "foto" puede ser un archivo de imagen o un emoji (ideal para peques)
  #dibujoCarta(carta) {
    const foto = String(carta.foto ?? "");
    if (/\.(png|jpe?g|gif|webp|svg)$/i.test(foto)) {
      return `<img src="img/${foto}" alt="${carta.nombre}" onerror="this.style.display='none'">`;
    }
    return `<span class="emoji-carta">${foto}</span>`;
  }
 
  #mostrarCarta(boton) {
    this.#girar(boton, true);
  }
 
  #taparCarta(boton) {
    boton.classList.remove("fallo");
    this.#girar(boton, false);
  }
 
  #gestionarClic(boton, carta) {
    if (this.#bloqueado || this.#pausado || this.#juegoTerminado) return;
    if (boton.disabled || boton.classList.contains("volteada")) return;
 
    // Con la carta de fuego activa, el clic quema en vez de voltear
    if (this.#modoQuemar) {
      this.#quemar(boton, carta);
      return;
    }
 
    this.#mostrarCarta(boton);
 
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
      btn1.parentElement.classList.add("acierto");
      btn2.parentElement.classList.add("acierto");
 
      this.#parejasEncontradas++;
      this.#puntuacion += 100 + Math.floor(this.#tiempoRestante / 10) * 5;
      this.#actualizarMarcadores();
      this.#resetearTurno();
 
      if (this.#parejasEncontradas + this.#quemadas === this.#totalParejas) {
        this.#finalizarPartida(true);
        return;
      }
    } else {
      this.#puntuacion = Math.max(0, this.#puntuacion - 15);
      this.#actualizarMarcadores();
 
      btn1.classList.add("fallo");
      btn2.classList.add("fallo");
 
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
      if (this.#pausado || this.#juegoTerminado || this.#congelado) return;
 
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
      this.#dom.parejas.textContent = `${this.#parejasEncontradas} / ${this.#totalParejas - this.#quemadas}`;
    }
 
    if (this.#dom.puntuacion) {
      this.#dom.puntuacion.textContent = `${this.#puntuacion} pts`;
    }
  }
 
  // ---------- Cartas especiales ----------
 
  // Activa o desactiva los botones según el estado de la partida
  #refrescarEspeciales() {
    const { btnQuemar, btnCongelar } = this.#dom;
    const bloqueadas = this.#preparando || this.#juegoTerminado;
 
    if (btnQuemar) {
      btnQuemar.disabled = this.#quemaUsada || bloqueadas;
      btnQuemar.classList.toggle("usada", this.#quemaUsada);
      btnQuemar.classList.toggle("activa", this.#modoQuemar);
      const estado = btnQuemar.querySelector(".especial-estado");
      if (estado) {
        estado.textContent = this.#quemaUsada
          ? "Usada"
          : this.#modoQuemar
            ? "Elige una carta (Esc cancela)"
            : "1 uso";
      }
    }
 
    if (btnCongelar) {
      btnCongelar.disabled = this.#hieloUsado || bloqueadas;
      btnCongelar.classList.toggle("usada", this.#hieloUsado && !this.#congelado);
      btnCongelar.classList.toggle("activa", this.#congelado);
    }
  }
 
  #avisar(texto) {
    document.querySelector(".aviso-juego")?.remove();
    const aviso = document.createElement("div");
    aviso.className = "aviso-juego";
    aviso.textContent = texto;
    document.body.append(aviso);
    setTimeout(() => aviso.remove(), 2200);
  }
 
  #alternarQuemar() {
    if (this.#quemaUsada || this.#preparando || this.#juegoTerminado) return;
 
    if (!this.#modoQuemar && (this.#primeraSeleccion || this.#bloqueado)) {
      this.#avisar("Usa la carta de fuego cuando no haya ninguna carta girada.");
      return;
    }
 
    this.#modoQuemar = !this.#modoQuemar;
    this.#dom.tablero.classList.toggle("modo-quemar", this.#modoQuemar);
    this.#refrescarEspeciales();
    if (this.#modoQuemar) this.#avisar("Elige la carta que quieres quemar");
  }
 
  // Quema la carta elegida y su opuesta: se muestran, arden y salen del juego
  #quemar(boton, carta) {
    const elegida = this.#cartasTablero.find((c) => c.boton === boton);
    const opuesta = this.#cartasTablero.find(
      (c) =>
        c.carta.idPareja === carta.idPareja &&
        c.carta.idPropia !== carta.idPropia,
    );
    if (!elegida || !opuesta) return;
 
    const idPartida = this.#idReparto;
    const objetivos = [elegida, opuesta];
 
    this.#quemaUsada = true;
    this.#modoQuemar = false;
    this.#bloqueado = true; // sin clics mientras arden
    this.#dom.tablero.classList.remove("modo-quemar");
    this.#refrescarEspeciales();
 
    // 1) Se giran para ver qué cartas se queman
    objetivos.forEach(({ boton: b }) => {
      b.disabled = true;
      this.#girar(b, true);
    });
 
    // 2) Arden
    setTimeout(() => {
      if (idPartida !== this.#idReparto) return;
      objetivos.forEach(({ caja }) => this.#encender(caja));
      this.#quemadas++;
      this.#actualizarMarcadores();
    }, 700);
 
    // 3) Se libera el tablero y se comprueba si era la última pareja
    setTimeout(() => {
      if (idPartida !== this.#idReparto) return;
      this.#bloqueado = false;
      if (
        !this.#juegoTerminado &&
        this.#parejasEncontradas + this.#quemadas === this.#totalParejas
      ) {
        this.#finalizarPartida(true);
      }
    }, 2400);
  }
 
  // Llamas, brasas y carbonizado sobre una casilla
  #encender(caja) {
    caja.classList.add("quemada");
 
    const llamas = document.createElement("span");
    llamas.className = "llamas";
    llamas.innerHTML = "<i></i><i></i><i></i><i></i><i></i>";
    caja.append(llamas);
 
    for (let n = 0; n < 28; n++) {
      const brasa = document.createElement("i");
      brasa.className = "brasa";
      brasa.style.setProperty("--x", `${8 + Math.random() * 84}%`);
      brasa.style.setProperty("--dx", `${Math.random() * 90 - 45}px`);
      brasa.style.setProperty("--dy", `${-(70 + Math.random() * 140)}px`);
      brasa.style.setProperty("--d", `${(0.9 + Math.random() * 1.2).toFixed(2)}s`);
      brasa.style.setProperty("--t", `${(Math.random() * 0.6).toFixed(2)}s`);
      brasa.style.setProperty("--s", `${(3 + Math.random() * 5).toFixed(1)}px`);
      caja.append(brasa);
    }
  }
 
  // Congela el cronómetro unos segundos
  #congelarTiempo() {
    if (
      this.#hieloUsado ||
      this.#congelado ||
      this.#preparando ||
      this.#juegoTerminado
    ) {
      return;
    }
 
    if (this.#modoQuemar) this.#alternarQuemar();
 
    this.#hieloUsado = true;
    this.#congelado = true;
    this.#dom.tablero.classList.add("congelado");
    const chipTiempo = this.#dom.tiempo?.closest(".hud-item");
    chipTiempo?.style.setProperty("--hielo", `${this.#DURACION_HIELO}s`);
    chipTiempo?.classList.add("congelado");
    this.#efectoHielo(true);
 
    const fin = Date.now() + this.#DURACION_HIELO * 1000;
    const estado = this.#dom.btnCongelar?.querySelector(".especial-estado");
    const pintar = () => {
      const resto = Math.max(0, Math.ceil((fin - Date.now()) / 1000));
      if (estado) estado.textContent = `Congelado: ${resto} s`;
    };
    pintar();
    this.#refrescarEspeciales();
 
    this.#temporizadorHielo = setInterval(() => {
      if (Date.now() >= fin) {
        this.#descongelar();
        this.#refrescarEspeciales();
      } else {
        pintar();
      }
    }, 200);
  }
 
  // Escarcha en toda la pantalla: onda de frío, bordes helados y copos de nieve
  #efectoHielo(activar) {
    if (activar) {
      this.#capaHielo?.remove();
      const capa = document.createElement("div");
      capa.className = "escarcha-pantalla";
      let html = '<span class="escarcha-onda"></span>';
      for (let n = 0; n < 26; n++) {
        const x = Math.random() * 100;
        const tam = 12 + Math.random() * 18;
        const dur = 4 + Math.random() * 4;
        const ret = -Math.random() * 6;
        html += `<i class="copo" style="--x:${x.toFixed(1)}%;--s:${tam.toFixed(0)}px;--d:${dur.toFixed(1)}s;--t:${ret.toFixed(1)}s">❄</i>`;
      }
      capa.innerHTML = html;
      document.body.append(capa);
      this.#capaHielo = capa;
      return;
    }
 
    const capa = this.#capaHielo;
    if (!capa) return;
    this.#capaHielo = null;
    capa.classList.add("derritiendo");
    setTimeout(() => capa.remove(), 900);
  }
 
  #descongelar() {
    clearInterval(this.#temporizadorHielo);
    this.#temporizadorHielo = null;
    this.#congelado = false;
    this.#dom.tablero?.classList.remove("congelado");
    this.#dom.tiempo?.closest(".hud-item")?.classList.remove("congelado");
    this.#efectoHielo(false);
    const estado = this.#dom.btnCongelar?.querySelector(".especial-estado");
    if (estado) {
      estado.textContent = this.#hieloUsado
        ? "Usada"
        : `1 uso · ${this.#DURACION_HIELO} s`;
    }
  }
 
  #finalizarPartida(victoria, motivo = "") {
    this.#juegoTerminado = true;
    clearInterval(this.#intervaloTiempo);
    this.#descongelar();
    this.#modoQuemar = false;
    this.#dom.tablero?.classList.remove("modo-quemar");
    this.#refrescarEspeciales();
 
    if (victoria) {
      const movimientosSobrantes = this.#maxMovimientos - this.#movimientos;
      this.#puntuacion += movimientosSobrantes * 20;
      this.#actualizarMarcadores();
    }
 
    // Se espera a que acabe el giro de la última carta antes de mostrar el popup
    setTimeout(() => this.#mostrarPopup(victoria, motivo), 900);
  }
 
  #mostrarPopup(victoria, motivo) {
    document.querySelector(".popup-juego")?.remove();
 
    const config =
      this.#configNiveles[this.dificultad] || this.#configNiveles[2];
    const usado = Math.max(0, config.tiempoSegundos - this.#tiempoRestante);
    const tiempo = `${String(Math.floor(usado / 60)).padStart(2, "0")}:${String(usado % 60).padStart(2, "0")}`;
 
    const popup = document.createElement("div");
    popup.className = "popup-juego";
    popup.setAttribute("role", "dialog");
    popup.setAttribute("aria-modal", "true");
    popup.innerHTML = `
      <div class="popup-caja ${victoria ? "popup-victoria" : "popup-derrota"}">
        ${victoria ? '<div class="confeti">' + this.#confeti() + "</div>" : ""}
        <span class="material-symbols-outlined popup-icono">
          ${victoria ? "emoji_events" : "sentiment_dissatisfied"}
        </span>
        <h2>${victoria ? "¡Has ganado!" : "Has perdido"}</h2>
        <p class="popup-mensaje">
          ${victoria ? "Has encontrado todas las parejas. ¡Enhorabuena!" : motivo || "No has conseguido todas las parejas."}
        </p>
        <div class="popup-datos">
          <div><small>Puntuación</small><strong>${this.#puntuacion} pts</strong></div>
          <div><small>Movimientos</small><strong>${this.#movimientos} / ${this.#maxMovimientos}</strong></div>
          <div><small>Tiempo</small><strong>${tiempo}</strong></div>
        </div>
        <div class="popup-botones">
          <button type="button" class="popup-btn popup-btn-principal" data-accion="volver">
            <span class="material-symbols-outlined">arrow_back</span>
            <span>Volver</span>
          </button>
          <button type="button" class="popup-btn popup-btn-secundario" data-accion="repetir">
            <span class="material-symbols-outlined">refresh</span>
            <span>Jugar de nuevo</span>
          </button>
        </div>
      </div>
    `;
 
    popup.querySelector('[data-accion="volver"]').addEventListener("click", () => {
      this.#volverAtras();
    });
    popup.querySelector('[data-accion="repetir"]').addEventListener("click", () => {
      popup.remove();
      this.iniciarPartida();
    });
 
    document.body.append(popup);
    popup.querySelector('[data-accion="volver"]').focus();
  }
 
  // Piezas de confeti con posición, color y retardo aleatorios (solo en la victoria)
  #confeti() {
    const colores = ["#865ff0", "#19c37d", "#e14141", "#f5c542", "#58b8ff"];
    return Array.from({ length: 36 }, () => {
      const izq = Math.random() * 100;
      const retardo = Math.random() * 0.8;
      const duracion = 1.8 + Math.random() * 1.4;
      const color = colores[Math.floor(Math.random() * colores.length)];
      return `<i style="left:${izq}%;background:${color};animation-delay:${retardo}s;animation-duration:${duracion}s"></i>`;
    }).join("");
  }
 
  // Vuelve a la vista anterior; si no hay historial, al panel del usuario
  #volverAtras() {
    const mismoSitio = document.referrer.startsWith(window.location.origin);
    if (mismoSitio && window.history.length > 1) {
      window.history.back();
      return;
    }
    const panel = document.querySelector(".juego .btn-atras");
    window.location.href = panel ? panel.href : "index.php";
  }
}
 