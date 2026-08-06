const usuario = localStorage.getItem("usuario");

if (!usuario) {

    window.location.href = "login.html";
}


document.getElementById("bienvenida").innerText =
    "Bienvenido " + usuario;

function cerrarSesion() {

    localStorage.removeItem("usuario");

    window.location.href = "index.html";
}