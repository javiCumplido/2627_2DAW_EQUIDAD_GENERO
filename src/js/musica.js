document.addEventListener("DOMContentLoaded", () => {
    //evita duplicar el boton si se navega sin recargar
    if (document.getElementById("control-musica-global")) return;

    const audio = new Audio("audio/cancion.mp3");
    audio.loop = true;

    const volumenGuardado = sessionStorage.getItem("musicaVolumen");
    audio.volume = volumenGuardado !== null ? parseFloat(volumenGuardado) : 0.5;

    // Contenedor flotante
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
            sessionStorage.setItem("musicaActiva", "true");
            btnMusica.value = audio.volume > 0 ? "🔊" : "🔇";
        } else {
            audio.pause();
            sessionStorage.setItem("musicaActiva", "false");
            btnMusica.value = "🔇";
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

    // Guardamos la ruta actual sin el #hash para no recargar al usar anclas internas
    let rutaActual = window.location.pathname + window.location.search;

    //navega sin recargar pa q la musica no se corte (sirve para GET y POST)
    const navegarSinCorte = async (url, opciones = {}, guardarHistorial = true) => {
        try {
            const respuesta = await fetch(url, opciones);
            if (!respuesta.ok) {
                window.location.href = url;
                return;
            }

            //si php redirige pillamos la url final
            const urlFinal = respuesta.url || url;
            const html = await respuesta.text();
            const docNuevo = new DOMParser().parseFromString(html, "text/html");

            //cambia titulo y css de la nueva vista
            document.title = docNuevo.title;
            document.head.querySelectorAll('link[rel="stylesheet"]').forEach(el => el.remove());
            docNuevo.head.querySelectorAll('link[rel="stylesheet"]').forEach(link => {
                document.head.appendChild(link.cloneNode(true));
            });

            //cambia el body dejando vivo el reproductor
            Array.from(document.body.children).forEach(hijo => {
                if (hijo.id !== "control-musica-global") hijo.remove();
            });
            Array.from(docNuevo.body.children).forEach(hijo => {
                if (hijo.tagName !== "SCRIPT") {
                    document.body.appendChild(hijo.cloneNode(true));
                }
            });

            //lanza los scripts nuevos menos musica.js
            docNuevo.querySelectorAll("script").forEach(scriptViejo => {
                if (scriptViejo.src && scriptViejo.src.includes("musica.js")) return;
                const scriptNuevo = document.createElement("script");
                if (scriptViejo.src) {
                    scriptNuevo.src = scriptViejo.src;
                } else {
                    scriptNuevo.textContent = scriptViejo.textContent;
                }
                document.body.appendChild(scriptNuevo);
            });

            if (guardarHistorial) {
                window.history.pushState({}, "", urlFinal);
            }
            const urlObj = new URL(urlFinal, window.location.origin);
            rutaActual = urlObj.pathname + urlObj.search;

            window.scrollTo(0, 0);
        } catch (error) {
            window.location.href = url;
        }
    };

    //intercepta los clics en enlaces internos
    document.addEventListener("click", (e) => {
        const enlace = e.target.closest("a");
        if (!enlace) return;
        if (enlace.target === "_blank" || enlace.hasAttribute("download")) return;
        if (enlace.origin !== window.location.origin) return;
        if (enlace.getAttribute("href")?.startsWith("#")) return;

        e.preventDefault();
        navegarSinCorte(enlace.href, {}, true);
    });

    //intercepta el envio de formularios (login, registro, perfil, etc.)
    document.addEventListener("submit", (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.target === "_blank") return;

        e.preventDefault();
        const url = form.action || window.location.href;
        const metodo = (form.method || "GET").toUpperCase();
        const datosForm = new FormData(form);

        if (metodo === "POST") {
            navegarSinCorte(url, { method: "POST", body: datosForm }, true);
        } else {
            const params = new URLSearchParams(datosForm).toString();
            const urlConParams = url.includes("?") ? `${url}&${params}` : `${url}?${params}`;
            navegarSinCorte(urlConParams, {}, true);
        }
    });

    //pa q funcionen las flechas atras y adelante SIN recargar al pulsar #anclas
    window.addEventListener("popstate", () => {
        const nuevaRuta = window.location.pathname + window.location.search;
        if (nuevaRuta === rutaActual) return;
        rutaActual = nuevaRuta;
        navegarSinCorte(window.location.href, {}, false);
    });
});