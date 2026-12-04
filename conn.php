<?php
class conn {
    private $server = "localhost";
    private $usuario = "root";
    private $senha = "";
    private $banco = "fitlist";

    public $conn;
    
    public function conectar(){
        $this->conn = new mysqli ($this->server, $this->usuario, $this->senha, $this->banco);
        if($this->conn->connect_errno){
            die("Erro de conexão");
        }
    }
}

?>