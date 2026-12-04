<?php
require_once __DIR__. "/../config/conn.php";
    
class UsuarioModel {  
    private $atendente;
    public function __construct() {
           $db = new conn() ;
           $this->atendente = $db->conectar();
        }

    public function registrarNoBanco ($nomeU, $emailU, $senhaU){
           $sql ="INSER INTO usuario (nome, email, senha) VALUES (?,?,?)";
           $stmt = $this->atendente->prepare($sql);
           $senhaCriptografada = password_hash($senhaU, PASSWORD_DEFAULT);
           $stmt-> bind_param ("sss" , $nomeU, $emailU, $senhaCriptografada);

           return $stmt->execute();
        }

    }
?>
