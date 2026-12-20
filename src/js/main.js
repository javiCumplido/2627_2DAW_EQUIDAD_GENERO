import C_Juego from "./controladores/c-juego.js?v=2";
import "./controladores/c-inicio.js?v=2";

function iniciarAplicacion() {
    // Si estamos en la vista del tablero de juego, arrancamos C_Juego
    if (document.querySelector(".juego .tablero-cartas")) {
        new C_Juego();
    }
}

// Ejecutar tanto si el DOM ya cargó como si todavía está cargando
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", iniciarAplicacion);
} else {
    iniciarAplicacion();
}