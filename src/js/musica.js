document.addEventListener("DOMContentLoaded", () => {
    const audio = new Audio("audio/cancion.mp3");
    audio.loop = true;

    // Recuperar volumen guardado (por defecto al 50%)
    const volumenGuardado = sessionStorage.getItem("musicaVolumen");
    audio.volume = volumenGuardado !== null ? parseFloat(volumenGuardado) : 0.5;

    // Contenedor flotante
    const contenedor = document.createElement("div");
    contenedor.id = "control-musica-global";

    // Botón play/pause
    const btnMusica = document.createElement("input");
    btnMusica.type = "button";
    btnMusica.id = "btn-musica-global";
    btnMusica.value = "🔇";
    btnMusica.title = "Activar / Pausar música";

    // Barra deslizante de volumen
    const barraVolumen = document.createElement("input");
    barraVolumen.type = "range";
    barraVolumen.id = "volumen-musica-global";
    barraVolumen.min = "0";
    barraVolumen.max = "1";
    barraVolumen.step = "0.05";
    barraVolumen.value = audio.volume;
    barraVolumen.title = "Volumen";

    contenedor.appendChild(btnMusica);
    contenedor.appendChild(barraVolumen);
    document.body.appendChild(contenedor);

    // Recuperar estado de reproducción
    if (sessionStorage.getItem("musicaActiva") === "true") {
        audio.play().then(() => {
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
        }).catch(() => {
            btnMusica.value = "🔇";
        });
    }

    // Play / Pause al hacer clic
    btnMusica.addEventListener("click", () => {
        if (audio.paused) {
            audio.play();
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
            sessionStorage.setItem("musicaActiva", "true");
        } else {
            audio.pause();
            btnMusica.value = "🔇";
            sessionStorage.setItem("musicaActiva", "false");
        }
    });

    // Cambiar volumen al deslizar
    barraVolumen.addEventListener("input", () => {
        audio.volume = parseFloat(barraVolumen.value);
        sessionStorage.setItem("musicaVolumen", audio.volume);

        if (!audio.paused) {
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
        }
    });
});