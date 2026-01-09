<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); 

require_once(__DIR__ . "/config.php");
require_once(__DIR__ . "/controller/index.php");


$controller = new Controller();

$controller->index();

//TODO: configurar el index y el layout
?>