import C_Juego from "./controladores/C_Juego.js";
import "./controladores/C_Inicio.js";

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