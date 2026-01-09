document.addEventListener("DOMContentLoaded", function(){
    const eliminar = document.getElementById("Eliminar");

    if(eliminar){
        eliminar.addEventListener("click", function(){
            if(confirm("¿Estás seguro de eliminar tu cuenta permanentemente?")){
                fetch("delete.php", {
                    method: "POST"
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        alert(data.message);
                        window.location.href = "../index.php";
                    }
                    else{
                        alert("Error: " + data.message);
                    }
                })
                .catch(error => {
                    console.error("Error: ", error);
                    alert("ocurrio un error en el proceso")
                })
            }
        })
    }
})