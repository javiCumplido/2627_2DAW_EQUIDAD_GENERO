import C_Juego from "./controladores/C_Juego.js?v=6";
import "./controladores/C_Inicio.js?v=6";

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