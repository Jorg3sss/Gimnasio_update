<?php
require_once(__DIR__ ."/layout/header.php");
?>

<div class="circulos">
    <div class="circulo">
        <img src="assets/img/circulos/imagen1.webp" alt="">
    </div>
    <div class="circulo">
        <img src="assets/img/circulos/imagen2.webp" alt="">
    </div>
</div>
<ul>
    <?php
    if(!empty(($data))):
        foreach($data as $c):
    ?>
    <li></li>
    <?php

    endforeach;
    endif;
    ?>
</ul>

<?php
require_once(__DIR__ ."/layout/footer.php");
?>