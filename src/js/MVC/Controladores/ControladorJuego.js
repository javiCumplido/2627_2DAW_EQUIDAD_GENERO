class ControladorJuego {
    constructor(modeloJuego, modeloUsuario, vista) {
        this.modeloJuego = modeloJuego;
        this.modeloUsuario = modeloUsuario;
        this.vista = vista;

        this.seleccionadas = [];
        this.bloqueado = false;
        this.juegoActivo = false;
        this.tiempoCongelado = false;
        this.intervalo = null;
    }

    verificarSesion() {
        const sesion = this.modeloUsuario.obtenerSesionActiva();
        if (sesion) {
            this.vista.mostrarUsuario(sesion.usuario);
        }
    }

    cerrarSesion() {
        this.modeloUsuario.cerrarSesion();
        window.location.href = 'login.html';
    }

    async iniciarPartida(nivel, categoria) {
        this.detenerReloj();
        this.seleccionadas = [];
        this.bloqueado = true;
        this.juegoActivo = false;
        this.tiempoCongelado = false;

        this.vista.mostrarMensaje('Cargando...');
        const partida = await this.modeloJuego.prepararPartida(nivel, categoria);

        this.vista.renderizarTablero(partida.cartas);
        this.vista.actualizarTiempo(partida.tiempo, false);
        this.vista.habilitarComodines(true);
        this.vista.mostrarMensaje('En juego');

        this.juegoActivo = true;
        this.bloqueado = false;
        this.iniciarReloj();
    }

    iniciarReloj() {
        this.intervalo = setInterval(() => {
            if (!this.juegoActivo || this.tiempoCongelado) return;

            const restante = this.modeloJuego.restarTiempo(1);
            this.vista.actualizarTiempo(restante, false);

            if (restante <= 0) {
                this.terminarPartida(false);
            }
        }, 1000);
    }

    detenerReloj() {
        if (this.intervalo) {
            clearInterval(this.intervalo);
            this.intervalo = null;
        }
    }

    seleccionarCarta(elementoDOM, carta) {
        if (!this.juegoActivo || this.bloqueado) return;
        if (carta.acertada) return;
        if (this.seleccionadas.some(item => item.carta.uid === carta.uid)) return;

        this.vista.voltearCarta(elementoDOM, carta);
        this.seleccionadas.push({ elementoDOM, carta });

        if (this.seleccionadas.length === 2) {
            this.evaluarPareja();
        }
    }

    evaluarPareja() {
        this.bloqueado = true;
        const [primera, segunda] = this.seleccionadas;

        if (primera.carta.idCarta === segunda.carta.idCarta) {
            const gano = this.modeloJuego.registrarAcierto(primera.carta.idCarta);
            this.vista.marcarAcertada([primera.elementoDOM, segunda.elementoDOM]);
            this.seleccionadas = [];
            this.bloqueado = false;

            if (gano) {
                this.terminarPartida(true);
            }
        } else {
            const restante = this.modeloJuego.restarTiempo(25);
            this.vista.actualizarTiempo(restante, this.tiempoCongelado);
            this.vista.mostrarMensaje('-25s');

            if (restante <= 0) {
                this.terminarPartida(false);
                return;
            }

            setTimeout(() => {
                this.vista.ocultarCarta(primera.elementoDOM);
                this.vista.ocultarCarta(segunda.elementoDOM);
                this.seleccionadas = [];
                this.bloqueado = false;
                if (this.juegoActivo) {
                    this.vista.mostrarMensaje('En juego');
                }
            }, 850);
        }
    }

    usarComodinVerCartas() {
        if (!this.juegoActivo || this.bloqueado) return;

        this.vista.deshabilitarComodinVer();
        this.bloqueado = true;
        this.seleccionadas = [];
        this.vista.mostrarMensaje('Memoriza');
        this.vista.mostrarTodasTemporalmente(this.modeloJuego.cartas, true);

        setTimeout(() => {
            this.vista.mostrarTodasTemporalmente(this.modeloJuego.cartas, false);
            this.bloqueado = false;
            if (this.juegoActivo) {
                this.vista.mostrarMensaje('En juego');
            }
        }, 3000);
    }

    usarComodinCongelar() {
        if (!this.juegoActivo || this.tiempoCongelado) return;

        this.vista.deshabilitarComodinCongelar();
        this.tiempoCongelado = true;
        this.vista.actualizarTiempo(this.modeloJuego.tiempoRestante, true);
        this.vista.mostrarMensaje('Congelado 5s');

        setTimeout(() => {
            this.tiempoCongelado = false;
            if (this.juegoActivo) {
                this.vista.actualizarTiempo(this.modeloJuego.tiempoRestante, false);
                this.vista.mostrarMensaje('En juego');
            }
        }, 5000);
    }

    terminarPartida(victoria) {
        this.juegoActivo = false;
        this.bloqueado = true;
        this.detenerReloj();
        this.vista.habilitarComodines(false);

        if (victoria) {
            this.vista.mostrarMensaje('Victoria');
        } else {
            this.vista.mostrarMensaje('Tiempo agotado');
        }
    }
}