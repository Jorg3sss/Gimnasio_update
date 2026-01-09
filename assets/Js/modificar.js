document.addEventListener("DOMContentLoaded", function(){
const form = document.getElementById("formulario");
form.addEventListener("submit", function(event){
    event.preventDefault();
    enviarDatos();
})
})

function enviarDatos(){
    const nombre = document.getElementById("nombre").value.trim();
    const apellidoP = document.getElementById("apellido_p").value.trim();
    const apellidoM = document.getElementById("apellido_m").value.trim();
    const tel = document.getElementById("tel").value;
    const telLimpio = tel.trim();
    const correo = document.getElementById("correo").value.trim();

    const errores = document.getElementById("error");

    const obligatorios = [
        nombre, apellidoP, apellidoM, telLimpio, correo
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
    
    const formData = new FormData();
    formData.append("nombre", nombre);
    formData.append("apellidoP", apellidoP);
    formData.append("apellidoM", apellidoM);
    formData.append("tel", tel);
    formData.append("correo", correo);

    fetch("modificarController.php", {
        method: "POST",
        body: formData,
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
        errores.textContent = "Ocurrio un error al procesar la solicitud";
        console.error("Error: ", error);

    })
}

