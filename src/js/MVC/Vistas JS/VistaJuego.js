class VistaJuego {
    constructor(controlador) {
        this.controlador = controlador;

        this.nombreUsuario = document.getElementById('nombre-usuario');
        this.btnSalir = document.getElementById('btn-salir');
        this.tablero = document.getElementById('tablero-principal');
        this.marcadorTiempo = document.getElementById('marcador-tiempo');
        this.selectCategoria = document.getElementById('select-categoria');
        this.selectDificultad = document.getElementById('select-dificultad');
        this.btnIniciar = document.getElementById('btn-iniciar');
        this.btnVerCartas = document.getElementById('btn-ver-cartas');
        this.btnCongelar = document.getElementById('btn-congelar');
        this.mensajeLateral = document.getElementById('mensaje-lateral');

        this.inicializarEventos();
    }

    inicializarEventos() {
        this.btnIniciar.addEventListener('click', () => {
            this.controlador.iniciarPartida(
                this.selectDificultad.value,
                this.selectCategoria.value
            );
        });

        this.btnVerCartas.addEventListener('click', () => {
            this.controlador.usarComodinVerCartas();
        });

        this.btnCongelar.addEventListener('click', () => {
            this.controlador.usarComodinCongelar();
        });

        this.btnSalir.addEventListener('click', (e) => {
            e.preventDefault();
            this.controlador.cerrarSesion();
        });
    }

    mostrarUsuario(nombre) {
        this.nombreUsuario.textContent = nombre;
    }

    mostrarMensaje(texto) {
        this.mensajeLateral.textContent = texto;
    }

    formatearTiempo(segundosTotales) {
        const minutos = Math.floor(segundosTotales / 60);
        const segundos = segundosTotales % 60;
        return `${minutos}:${segundos < 10 ? '0' : ''}${segundos}`;
    }

    actualizarTiempo(segundos, congelado = false) {
        this.marcadorTiempo.textContent = this.formatearTiempo(segundos);
        if (congelado) {
            this.marcadorTiempo.classList.add('congelado');
        } else {
            this.marcadorTiempo.classList.remove('congelado');
        }
    }

    habilitarComodines(habilitar) {
        this.btnVerCartas.disabled = !habilitar;
        this.btnCongelar.disabled = !habilitar;
    }

    deshabilitarComodinVer() {
        this.btnVerCartas.disabled = true;
    }

    deshabilitarComodinCongelar() {
        this.btnCongelar.disabled = true;
    }

    pintarContenidoOculto(elementoDOM) {
        elementoDOM.className = 'carta-juego carta-reserva';
        elementoDOM.innerHTML = `
            <figure class="caja-ilustracion-carta">
                <img src="imagenes/carta-oculta.svg" alt="Reverso de carta misteriosa" />
            </figure>
            <p class="texto-carta">Carta oculta<br />Memory Equidad</p>
        `;
    }

    pintarContenidoVisible(elementoDOM, carta) {
        elementoDOM.className = 'carta-juego';
        elementoDOM.innerHTML = `
            <figure class="caja-ilustracion-carta">
                <img src="${carta.imagen}" alt="${carta.alt}" />
            </figure>
            <p class="texto-carta">${carta.texto}</p>
        `;
    }

    renderizarTablero(cartas) {
        this.tablero.innerHTML = '';

        cartas.forEach(carta => {
            const divCarta = document.createElement('div');
            divCarta.dataset.uid = carta.uid;

            this.pintarContenidoOculto(divCarta);

            divCarta.addEventListener('click', () => {
                this.controlador.seleccionarCarta(divCarta, carta);
            });

            this.tablero.appendChild(divCarta);
        });
    }

    voltearCarta(elementoDOM, carta) {
        this.pintarContenidoVisible(elementoDOM, carta);
    }

    ocultarCarta(elementoDOM) {
        this.pintarContenidoOculto(elementoDOM);
    }

    marcarAcertada(elementosDOM) {
        elementosDOM.forEach(el => el.classList.add('acertada'));
    }

    mostrarTodasTemporalmente(cartas, mostrar) {
        const nodos = this.tablero.querySelectorAll('.carta-juego');
        nodos.forEach((nodo, index) => {
            const carta = cartas[index];
            if (!carta || carta.acertada) return;

            if (mostrar) {
                this.pintarContenidoVisible(nodo, carta);
            } else {
                this.pintarContenidoOculto(nodo);
            }
        });
    }
}