//Estas funciones muestrar muestran u ocultan contenido del index según haya o no iniciado sesión el usuario
document.addEventListener("DOMContentLoaded", () => {
    if (typeof sesionIniciada !== "undefined" && sesionIniciada) {
        document.getElementById("sin-sesion").style.display = "none";
        document.getElementById("con-sesion").style.display = "block";
    } else {
        document.getElementById("con-sesion").style.display = "none";
        document.getElementById("sin-sesion").style.display = "block";
    }
});

function iniciarSesion() {
    document.getElementById("sin-sesion").style.display = "none";
    document.getElementById("con-sesion").style.display = "block";
}

function volverSinSesion() {
    document.getElementById("con-sesion").style.display = "none";
    document.getElementById("sin-sesion").style.display = "block";
}
//Funciones pa iniciar sesión
function mostrarLogin() {
    document.getElementById("panel-login").style.display = "block";
}

function cerrarLogin() {
    document.getElementById("panel-login").style.display = "none";
    document.getElementById("incorrecto").style.display = "none";
}

function login() {
    const correo = document.getElementById("correo").value;
    const password = document.getElementById("password").value;

    fetch("php/login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "correo=" + encodeURIComponent(correo) +
            "&password=" + encodeURIComponent(password)
    })
    .then(res => res.text())
    .then(data => {
        if (data === "ok") {
            document.getElementById("incorrecto").style.display = "none";
            window.location.reload();
        } else {
            document.getElementById("incorrecto").style.display = "block";
        }
    });
}

//Funciones pa cerrar sesión
function mostrarPanelCerrar() {
    document.getElementById("panel-cerrar").style.display = "block";
}

function ocultarPanelCerrar() {
    document.getElementById("panel-cerrar").style.display = "none";
}

function cerrarSesion() {
    fetch("php/logout.php")
        .then(res => res.text())
        .then(data => {
            if (data === "ok") {
                volverSinSesion();
                document.getElementById("panel-cerrar").style.display = "none";
            }
        });
}

//Crear nueva cuenta
function paginaCrearCuenta() {
    window.location.href = "crearCuenta.html";
}

function volverIndexSinSesion() {
    window.location.href = "index.php";
}

// Esperar a que cargue el DOM
/*Aquí tuve varios problemas tons le pregunte a chat y me dijo q este coso era importante
No me baje calificación por uso de chat profe, pidoperdón :( */
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("form-crearCuenta");

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault(); // HTML ya validó

            crearCuenta();
        });
    }
});

function crearCuenta() {
    const usuario = document.getElementById("usuario").value;
    const correo = document.getElementById("correo").value;
    const password = document.getElementById("password").value;

    fetch("php/crearCuenta.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body:
            "usuario=" + encodeURIComponent(usuario) +
            "&correo=" + encodeURIComponent(correo) +
            "&password=" + encodeURIComponent(password)
    })
    .then(res => res.text())
    .then(data => {
        if (data === "ok") {
            window.location.href = "index.php";
        } 
        else if (data === "existe") {
            document.getElementById("usuario-repetido").style.display = "block";
        } 
        else {
            alert("Error al crear la cuenta");
        }
    });
}

//Moverse a otras páginas
function verMisMapas() {
    window.location.href = "misMapas.php";
}

function verMapasComunidad() {
    window.location.href = "mapasComunidad.php";
}


