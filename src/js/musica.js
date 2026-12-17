document.addEventListener("DOMContentLoaded", () => {
    const audio = new Audio("audio/cancion.mp3");
    audio.loop = true;

    const volumenGuardado = sessionStorage.getItem("musicaVolumen");
    audio.volume = volumenGuardado !== null ? parseFloat(volumenGuardado) : 0.5;

    const tiempoGuardado = sessionStorage.getItem("musicaTiempo");
    if (tiempoGuardado !== null) {
        audio.currentTime = parseFloat(tiempoGuardado);
    }

    const contenedor = document.createElement("div");
    contenedor.id = "control-musica-global";

    const btnMusica = document.createElement("input");
    btnMusica.type = "button";
    btnMusica.id = "btn-musica-global";
    btnMusica.value = "🔇";
    btnMusica.title = "Activar / Pausar música";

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

    // Guardar el segundo continuamente mientras suena
    audio.addEventListener("timeupdate", () => {
        if (!audio.paused) {
            sessionStorage.setItem("musicaTiempo", audio.currentTime);
        }
    });

    // Intentar reanudar automáticamente al entrar a otra vista
    if (sessionStorage.getItem("musicaActiva") === "true") {
        audio.play().then(() => {
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
        }).catch(() => {
            // Si el navegador bloquea el autoplay, se reanuda al primer clic en la vista
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
            const desbloquear = () => {
                if (sessionStorage.getItem("musicaActiva") === "true" && audio.paused) {
                    audio.play();
                }
                document.removeEventListener("pointerdown", desbloquear);
            };
            document.addEventListener("pointerdown", desbloquear);
        });
    }

    btnMusica.addEventListener("click", (e) => {
        e.stopPropagation();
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

    barraVolumen.addEventListener("input", () => {
        audio.volume = parseFloat(barraVolumen.value);
        sessionStorage.setItem("musicaVolumen", audio.volume);
        if (!audio.paused) {
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
        }
    });
});