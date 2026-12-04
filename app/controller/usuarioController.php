<?php
    require_once __DIR__. "/../model/usuarioModel.php";

    class UsuarioController {  

private $usuarioModel;
        public function __construct() {
            $this->usuarioModel = new usuarioModel();
        }

         
        public function registrar($nome, $email, $senha) {
           if (!empty ($nome) && !empty ($email) && !empty ($senha)) {
            $resultado = $this->usuarioModel->registrarNoBanco($nome, $email, $senha);

            if ($resultado === true) {
                header("locate: / FitList/app/view/login.php");
                exit;
            } else {
                header("locate: / FitList/app/view/register.php");
                exit;
            }
            
           }
        }


    }
?>