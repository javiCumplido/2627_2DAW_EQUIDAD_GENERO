document.addEventListener("DOMContentLoaded", () => {
    const audio = new Audio("audio/cancion.mp3");
    audio.loop = true;

    const btnMusica = document.createElement("input");
    btnMusica.type = "button";
    btnMusica.id = "btn-musica-global";
    btnMusica.value = "🔇";
    btnMusica.title = "Activar / Pausar música";

    document.body.appendChild(btnMusica);

    if (sessionStorage.getItem("musicaActiva") === "true") {
        audio.play().then(() => {
            btnMusica.value = "🔊";
        }).catch(() => {
            btnMusica.value = "🔇";
        });
    }

    btnMusica.addEventListener("click", () => {
        if (audio.paused) {
            audio.play();
            btnMusica.value = "🔊";
            sessionStorage.setItem("musicaActiva", "true");
        } else {
            audio.pause();
            btnMusica.value = "🔇";
            sessionStorage.setItem("musicaActiva", "false");
        }
    });
});