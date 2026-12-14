const modelo = new Modelo();
const controlador = new Controlador(modelo, null);
const vista = new Vista(controlador);
controlador.vista = vista;