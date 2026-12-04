<?php
require_once "/FitList/app/controller/usuarioController.php";
$usuarioController = new usuarioController();

$action = $_GET["action"];
switch($action){
    case 'registrar':
        $usuarioController->registrar($_POST["name"], $_POST["email"], $_POST["senha"]);
        break;
    
}
?>