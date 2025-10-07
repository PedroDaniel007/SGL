<?php
//incluir classe conexao
include_once 'Conexao.class.php';

//classe autor
class Usuario extends Conexao{
    //atributos
    private $id_usuario;
    private $email;
    private $senha;
    
//get e set
    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;
    }

    public function validarLogin($email, $senha){
        $this->setEmail($email);
        $this->setSenha($senha);
        
        $sql = "SELECT id_usuario, senha, precisa_trocar_senha FROM usuario WHERE email = :email";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->execute();
            
            $usuario = $query->fetch(PDO::FETCH_OBJ);

            if ($usuario && password_verify($this->getSenha(), $usuario->senha)) {
                return $usuario;
            }
            return false;

        } catch (PDOException $e) {
            error_log("Erro no login: " . $e->getMessage());
            return false;
        }
    }


    public function inserirUsuario($senha, $email) {
        $this->setEmail($email);
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $this->setSenha($senhaHash);
    
        $sql = "INSERT INTO usuario (email, senha) VALUES (:email, :senha)";
    
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
    
            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->bindValue(':senha', $this->getSenha(), PDO::PARAM_STR);
    
            $query->execute();
            return $bd->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function consultarUsuarioPorEmail($email) {
        $this->setEmail($email);
    
        $sql = "SELECT * FROM usuario WHERE email = :email";
    
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->execute();
    
            return $query->fetch(PDO::FETCH_OBJ);
    
        } catch (PDOException $e) {
            return false;
        }
    }
    public function atualizarSenha($id_usuario, $nova_senha) {
        $this->setIdUsuario($id_usuario);
        $senhaHash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $this->setSenha($senhaHash);

        $sql = "UPDATE usuario SET senha = :senha, precisa_trocar_senha = 0 WHERE id_usuario = :id_usuario";
        
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':senha', $this->getSenha(), PDO::PARAM_STR);
            $query->bindValue(':id_usuario', $this->getIdUsuario(), PDO::PARAM_INT);
            return $query->execute();

        } catch (PDOException $e) {
            error_log("Erro ao atualizar senha: " . $e->getMessage());
            return false;
        }
    }
    public function resetarSenha($id_usuario, $nova_senha) {
        $senhaHash = password_hash($nova_senha, PASSWORD_DEFAULT);

        $sql = "UPDATE usuario SET senha = :senha, precisa_trocar_senha = 1 WHERE id_usuario = :id_usuario";
        
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':senha', $senhaHash, PDO::PARAM_STR);
            $query->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            error_log("Erro ao resetar senha: " . $e->getMessage());
            return false;
        }
    }
    public function getSenhaAtual($id_usuario) {
        $sql = "SELECT senha FROM usuario WHERE id_usuario = :id_usuario";
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $query->execute();
            $resultado = $query->fetch(PDO::FETCH_OBJ);
            return $resultado ? $resultado->senha : false;
        } catch (PDOException $e) {
            error_log("Erro ao buscar senha atual: " . $e->getMessage());
            return false;
        }
    }
}