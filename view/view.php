<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); 
//Muestra el header
require_once(__DIR__ ."/layout/header.php");
?>

<ul id="lista">
    <?php
    //Verifica si hay datos para mostrar y los muestra en una lista
    if(!empty(($data))):
        foreach($data as $c):
    ?>
    <li><?php echo "<a href='#' data-id='" . $c["id"] . "' class='clase'>" . $c["nombre"] ."</a>" ; ?></li></a>
    <?php

    endforeach;
    endif;
    ?>
</ul>



<div class="circulos">
    <div class="circulo">
        <a href="controller/claseController.php?id=5"><img src="assets/img/circulos/imagen1.webp?" alt=""></a>
    </div>
    <div class="circulo">
        <a href="controller/claseController.php?id=1"><img src="assets/img/circulos/imagen2.webp" alt=""></a>
    </div>
</div>





<?php
//Muestra el footer
require_once(__DIR__ ."/layout/footer.php");
?>