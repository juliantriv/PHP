async function registrar() {
    // Obtiene los valores de los campos del formulario
    const usuario = document.getElementById("usuario").value;
    const correo = document.getElementById("correo").value;
    const contrasena = document.getElementById("contrasena").value;

    // Valida que los campos no estén vacíos
    if (!usuario || !correo || !contrasena) {
        document.getElementById("mensaje").innerText =
            "Complete todos los campos";
        return;
    }

    // Valida que el correo tenga un formato válido
    const datos = {
        usuario: usuario,
        correo: correo,
        contrasena: contrasena
    };

    // Valida que la contraseña tenga al menos 6 caracteres
    try {

        const respuesta = await fetch("api/registrar.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(datos)
        });

        // Convierte la respuesta a JSON
        const resultado = await respuesta.json();

        document.getElementById("mensaje").innerText =
            resultado.mensaje;

        // Si el registro fue exitoso
        if (resultado.estado) {

            // Espera 2 segundos y redirige al login
            setTimeout(() => {
                window.location.href = "login.html";
            }, 2000);
        }

    } catch (error) {

        document.getElementById("mensaje").innerText =
            "Error de conexión con la API";
    }
}