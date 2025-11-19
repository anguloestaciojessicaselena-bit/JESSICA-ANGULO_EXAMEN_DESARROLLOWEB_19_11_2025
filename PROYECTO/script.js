/*
  Archivo: script.js
  Rol: Validar que los campos del formulario no estén vacíos
  antes de enviarlos al servidor.
*/

function validarFormulario() {
    let nombre = document.getElementById("nombre").value.trim();
    let correo = document.getElementById("correo").value.trim();
    let contrasena = document.getElementById("contrasena").value.trim();

    if (nombre === "" || correo === "" || contrasena === "") {
        alert("Todos los campos son obligatorios. Por favor, complétalos.");
        return false; // Evita que el formulario se envíe
    }

    return true; // Permite el envío del formulario
}
