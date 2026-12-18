document.addEventListener("DOMContentLoaded", () => {
    if (document.getElementById("control-musica-global")) return;

    const audio = new Audio("audio/cancion.mp3");
    audio.loop = true;

    const volumenGuardado = localStorage.getItem("musicaVolumen");
    audio.volume = volumenGuardado !== null ? parseFloat(volumenGuardado) : 0.5;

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

    btnMusica.addEventListener("click", () => {
        if (audio.paused) {
            audio.play();
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
        } else {
            audio.pause();
            btnMusica.value = "🔇";
        }
    });

    barraVolumen.addEventListener("input", () => {
        audio.volume = parseFloat(barraVolumen.value);
        localStorage.setItem("musicaVolumen", audio.volume);
        if (!audio.paused) {
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
        }
    });

    // Oculta y pausa la música si dentro del iframe ha iniciado sesión un admin
    window.addEventListener("message", (event) => {
        if (event.data?.tipo !== "ESTADO_ADMIN") return;

        if (event.data.esAdmin) {
            contenedor.style.display = "none";
            audio.pause();
            btnMusica.value = "🔇";
        } else {
            contenedor.style.display = "flex";
        }
    });
});