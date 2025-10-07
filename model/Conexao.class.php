<?php
//classe de Conexao
class Conexao{
    //atributos
    // private $host = "localhost";
    // private $db_name = "pi";
    // private $user = "root";
    // private $pwd = "";
    // private $link = null;
    private $host = "localhost";
    private $db_name = "td187899_sgl";
    private $user = "td187899_sgl";
    private $pwd = "Sgl!@#$1234";
    private $link = null;

    //metodos
    public function conectar(){
        //conexao com bloco try-catch
        try {
            //se tudo der certo
            $pdo = new PDO("mysql:host={$this->host};dbname={$this->db_name}", "{$this->user}", "{$this->pwd}");
            $this->link = $pdo;
            //print "conectado";
            return $this->link;
        } catch (PDOException $e){
            //print "não conectado: ";$e->getMessage();
            return false;
        }
    }
}

//testar a conexao
//$objConexao = new Conexao();
//$objConexao->conectar();