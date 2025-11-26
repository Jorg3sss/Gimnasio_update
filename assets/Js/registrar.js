document.addEventListener("DOMContentLoaded", function(){
    const form = document.getElementById("Registro");
    form.addEventListener("submit", function(event){
        event.preventDefault();
        enviarDatos();
    })
});

function enviarDatos(){
    const nombre = document.getElementById("nombre").value.trim();
    const apellidoP = document.getElementById("apellidoP").value.trim();
    const apellidoM = document.getElementById("apellidoM").value.trim();
    const tel = document.getElementById("tel").value;
    const telLimpio = tel.trim();
    const correo = document.getElementById("correo").value;
    const contra1 = document.getElementById("contra1").value;
    const contra2 = document.getElementById("contra2").value;
    const errores = document.getElementById("error");

    const obligatorios = [
        nombre, apellidoP, apellidoM, telLimpio, correo, contra1, contra2
    ];

    let valido = true;
    let error = "";

    for(const valor of obligatorios){
        if(valor === ""){
            valido = false;
            error = "Por favor completa todos los campos"
            break;
        }
    }


    if(!valido){
        errores.textContent = error;
        return;
    }

    if(telLimpio.length !== 10){
        errores.textContent = "El número de teléfono tiene que ser mayor a diez digitos";
        return
    }

    if(contra1 !== contra2){
        errores.textContent = "Las contraseñas no coinciden";
        return;
    }

    const formData = new FormData();
    formData.append("nombre", nombre);
    formData.append("apellidoP", apellidoP);
    formData.append("apellidoM", apellidoM);
    formData.append("telefono", telLimpio);
    formData.append("correo", correo);
    formData.append("contra", contra1);

    fetch("../controller/registroController.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success){
            alert(data.message);
            window.location.href = "../index.php";
        }
        else{
            errores.textContent = data.message;
        }
    })
    .catch(error => {
        errores.textContent = "Ocurrió un error al procesar la solicitud.";
        console.error("Error:", error);
    });

} 

//TODO: Mostrar si ya ha iniciado sesión