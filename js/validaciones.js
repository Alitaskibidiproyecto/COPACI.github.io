/**
 * Validaciones y envío de formularios de acceso y registro para COPACI.
 * Conecta index.html y registro.html con php/login.php y php/registro.php.
 */

// Valida y envía el formulario de inicio de sesión hacia php/login.php
function procesar_login(evento) {
    evento.preventDefault();
    const rol = document.getElementById("rol").value;
    const correo = document.getElementById("correo").value.trim();
    const clave = document.getElementById("clave").value.trim();
    const mensaje = document.getElementById("msg");

    if (!rol || !correo || !clave) {
        mensaje.textContent = "Completa todos los campos para iniciar sesión.";
        return;
    }

    const datos = new FormData();
    datos.append("rol", rol);
    datos.append("correo", correo);
    datos.append("clave", clave);

    fetch("php/login.php", { method: "POST", body: datos })
        .then((resp) => resp.json())
        .then((respuesta) => {
            if (!respuesta.ok) {
                mensaje.textContent = respuesta.msg;
                return;
            }
            localStorage.setItem("usuarioActivo", JSON.stringify({
                nombre: respuesta.usuario.nombre,
                correo: respuesta.usuario.correo,
                rol: respuesta.usuario.rol,
                direccion: "Comunidad COPACI"
            }));
            window.location.href = respuesta.destino;
        })
        .catch(() => {
            mensaje.textContent = "Error al comunicarse con el servidor.";
        });
}

// Valida y envía el formulario de registro hacia php/registro.php
function procesar_registro(evento) {
    evento.preventDefault();
    const rol = document.getElementById("rol").value;
    const nombre = document.getElementById("nombre").value.trim();
    const correo = document.getElementById("correo").value.trim();
    const clave = document.getElementById("clave").value.trim();
    const mensaje = document.getElementById("msg");

    if (!rol || !nombre || !correo || !clave) {
        mensaje.textContent = "Completa todos los campos del registro.";
        return;
    }

    const datos = new FormData();
    datos.append("rol", rol);
    datos.append("nombre", nombre);
    datos.append("correo", correo);
    datos.append("clave", clave);

    fetch("php/registro.php", { method: "POST", body: datos })
        .then((resp) => resp.json())
        .then((respuesta) => {
            mensaje.textContent = respuesta.msg;
            if (respuesta.ok) {
                document.getElementById("f_reg").reset();
            }
        })
        .catch(() => {
            mensaje.textContent = "Error al registrar en el servidor.";
        });
}

document.addEventListener("DOMContentLoaded", () => {
    const formLogin = document.getElementById("f_login");
    const formRegistro = document.getElementById("f_reg");
    if (formLogin) formLogin.addEventListener("submit", procesar_login);
    if (formRegistro) formRegistro.addEventListener("submit", procesar_registro);
});