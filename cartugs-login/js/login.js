async function iniciarSesion() {

    //
    const datos = {

        usuario: document.getElementById("usuario").value,

        contrasena: document.getElementById("contrasena").value
    };

    //
    try {

        const respuesta = await fetch("api/login.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(datos)
        });

        //
        const resultado = await respuesta.json();

        if (resultado.estado) {

            localStorage.setItem(
                "usuario",
                resultado.usuario
            );

            window.location.href = "dashboard.html";

        // Espera 2 segundos y redirige al dashboard
        } else {

            document.getElementById("mensaje").innerText =
                resultado.mensaje;
        }
        
    } catch (error) {

        document.getElementById("mensaje").innerText =
            "Error de conexión";
    }
}