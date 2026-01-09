document.addEventListener("DOMContentLoaded", function(){
    const form = document.getElementById("Inicio");
    form.addEventListener("submit", function(event){
        event.preventDefault();
        enviarDatos();
    })
})

function enviarDatos(){
    const correo = document.getElementById("correo").value;
    const contra = document.getElementById("contra").value;
    const errores = document.getElementById("error");

    if(correo.trim() === "" || contra.trim() === ""){
        errores.textContent = "Por favor completa todos los campos";
        return;
    }

    const formData = new FormData();
    formData.append("correo", correo);
    formData.append("contra", contra);

    fetch("../controller/loginController.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success){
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

