// Cuadro de confirmacion propio para los formularios de borrar.
// Un formulario con data-confirmar="mensaje" se detiene al enviarse, muestra el cuadro
// y solo se envia de verdad si se pulsa Borrar. Sin javascript el formulario se envia igual.
(function () {
    let dialogo = null;

    function crearDialogo() {
        dialogo = document.createElement("dialog");
        dialogo.className = "popup-caja dialogo-confirmar";
        dialogo.innerHTML = `
            <h2>¿Seguro que quieres borrarlo?</h2>
            <p class="popup-mensaje"></p>
            <div class="popup-botones">
                <button type="button" class="popup-btn popup-btn-secundario" data-accion="cancelar">Cancelar</button>
                <button type="button" class="popup-btn popup-btn-peligro" data-accion="borrar">Borrar</button>
            </div>`;

        dialogo.addEventListener("click", (e) => {
            // pulsar fuera del cuadro tambien lo cierra
            if (e.target === dialogo) {
                dialogo.close("cancelar");
                return;
            }
            const accion = e.target.closest("button")?.dataset.accion;
            if (accion === "cancelar" || accion === "borrar") {
                dialogo.close(accion);
            }
        });

        // al cerrarse con Borrar se envia el formulario que lo abrio; submit() no vuelve a disparar el evento submit
        dialogo.addEventListener("close", () => {
            const formulario = dialogo.formulario;
            dialogo.formulario = null;
            if (dialogo.returnValue === "borrar" && formulario) {
                formulario.submit();
            }
        });

        document.body.appendChild(dialogo);
    }

    document.addEventListener("submit", (e) => {
        const formulario = e.target.closest("form[data-confirmar]");
        if (!formulario) return;

        e.preventDefault();
        if (!dialogo) crearDialogo();

        dialogo.querySelector(".popup-mensaje").textContent = formulario.dataset.confirmar;
        dialogo.formulario = formulario;
        dialogo.showModal();
    });
})();
