document.addEventListener("DOMContentLoaded", function(){
    const lista = document.getElementById("lista");

    if(lista){
        lista.addEventListener("click", function(event){

            const target = event.target.closest(".clase");

            if(target){
                const id = target.getAttribute("data-id");
                const nombre = target.textContent.trim();

                const formData = new FormData();
                formData.append("id", id);

                fetch("controller/claseController.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        window.location.href ="controller/claseController.php?id=" + id;
                    }
                    else{
                        console.error("Error:", error);
                    }
                })
            }

        })
    }
})