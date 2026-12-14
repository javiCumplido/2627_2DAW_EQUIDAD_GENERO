const main = document.querySelector("main");
const nombreControlador = main.dataset.controlador;

// Los JS están en src/js/controlador/, la ruta es relativa a la página HTML
const rutaControlador = "../js/controlador/" + nombreControlador + ".js";
const modulo = await import(rutaControlador);

let instancia = new modulo.default();
