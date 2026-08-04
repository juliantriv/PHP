
// Función para registrar un nuevo usuario
async function registrar() {
    // Obtener los valores de los campos de registro
    const usuario = document.getElementById('regUsuario').value;
    const contrasena = document.getElementById('regPassword').value;

    // Validar que los campos no estén vacíos
    const respuesta = await fetch('http://localhost/php/api-login/registro.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            usuario: usuario,
            contrasena: contrasena })
    }); 
    const datos = await respuesta.json();
    document.getElementById('mensaje').innerText = datos.mensaje || datos.error;
    
}


// Función para iniciar sesión
async function login() {
    //
    const usuario = document.getElementById('logUsuario').value;
    const contrasena = document.getElementById('logPassword').value;

    // Validar que los campos no estén vacíos
    const respuesta = await fetch('http://localhost/php/api-login/login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            usuario: usuario,
            contrasena: contrasena })
    });

    const datos = await respuesta.json();



    if (datos.mensaje === 'Inicio de sesión exitoso') {
        window.location.href = 'inicio.html';
    }   else {
        document.getElementById('mensaje').innerText = datos.error;
    }
}