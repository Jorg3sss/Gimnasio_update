<?php 
session_start(); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="title">
        <h1>
            <?php if($title): 
            echo $title;
            else:
                echo "Clase no encontrada";
            endif;
            ?>
        </h1>
    </div>

    <div class="container">

        <div class="imagen">
            <img src="../assets/img/circulos/<?php echo $img ?>" alt="imagen_yoga">
        </div>
        <p>
            <?php if($body): 
            echo $body;
            else:
                echo "Clase no encontrada";
            endif;
            ?>
        </p>

        
        
    </div>
    

    
</body>
</html>