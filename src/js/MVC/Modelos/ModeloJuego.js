class ModeloJuego {
    constructor() {
        this.ENDPOINT_CARTAS = 'api/cartas.php';
        this.dificultades = {
            facil: { parejas: 4, tiempo: 180 },
            medio: { parejas: 6, tiempo: 120 },
            dificil: { parejas: 8, tiempo: 90 }
        };
        this.cartas = [];
        this.tiempoRestante = 0;
        this.parejasAcertadas = 0;
        this.totalParejas = 0;
    }

    obtenerBancoLocal() {
        return [
            {
                idCarta: 1,
                imagen: 'imagenes/carta-igualdad.svg',
                alt: 'Simbolo igualdad',
                texto: 'Mismas<br />oportunidades<br />para todas las personas.'
            },
            {
                idCarta: 2,
                imagen: 'imagenes/carta-paz.svg',
                alt: 'Simbolo paz',
                texto: 'Una sociedad<br />mas justa y equitativa.'
            },
            {
                idCarta: 3,
                imagen: 'imagenes/carta-violencia.svg',
                alt: 'Mano deteniendo violencia',
                texto: 'Di no a la violencia<br />de genero.'
            },
            {
                idCarta: 4,
                imagen: 'imagenes/carta-diversidad.svg',
                alt: 'Grupo diverso de personas',
                texto: 'Valora y respeta<br />las diferencias.'
            },
            {
                idCarta: 5,
                imagen: 'imagenes/carta-balanza.svg',
                alt: 'Balanza equilibrada',
                texto: 'Participacion igualitaria<br />en todos los ambitos.'
            },
            {
                idCarta: 6,
                imagen: 'imagenes/carta-colaboracion.svg',
                alt: 'Manos colaborando',
                texto: 'Compartir<br />responsabilidades.'
            },
            {
                idCarta: 7,
                imagen: 'imagenes/carta-paloma.svg',
                alt: 'Paloma de la paz',
                texto: 'Construyamos<br />una paz con igualdad.'
            },
            {
                idCarta: 8,
                imagen: 'imagenes/carta-liderazgo.svg',
                alt: 'Persona celebrando liderazgo',
                texto: 'Liderazgo sin<br />distinciones.'
            }
        ];
    }

    async consultarCartas(categoria) {
        try {
            const respuesta = await fetch(`${this.ENDPOINT_CARTAS}?categoria=${categoria}`);
            if (!respuesta.ok) throw new Error('Sin backend activo');
            return await respuesta.json();
        } catch (error) {
            await new Promise(resolve => setTimeout(resolve, 400));
            return this.obtenerBancoLocal();
        }
    }

    async prepararPartida(nivel, categoria) {
        const config = this.dificultades[nivel] || this.dificultades.facil;
        this.totalParejas = config.parejas;
        this.tiempoRestante = config.tiempo;
        this.parejasAcertadas = 0;

        const catalogo = await this.consultarCartas(categoria);
        const seleccionadas = catalogo.slice(0, config.parejas);

        const baraja = [...seleccionadas, ...seleccionadas].map((carta, index) => ({
            ...carta,
            uid: index,
            volteada: false,
            acertada: false
        }));

        this.cartas = baraja.sort(() => Math.random() - 0.5);

        return {
            cartas: this.cartas,
            tiempo: this.tiempoRestante
        };
    }

    restarTiempo(segundos) {
        this.tiempoRestante = Math.max(0, this.tiempoRestante - segundos);
        return this.tiempoRestante;
    }

    registrarAcierto(idCarta) {
        this.cartas.forEach(c => {
            if (c.idCarta === idCarta) c.acertada = true;
        });
        this.parejasAcertadas++;
        return this.parejasAcertadas === this.totalParejas;
    }
}