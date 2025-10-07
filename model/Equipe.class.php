<?php
//incluir a classe conexao
include_once "Conexao.class.php";
//Classe Autor
class Equipe extends Conexao{
    //atributos
    private $id_usuario;
    private $id_equipe;
    private $nome_equipe;
    private $contato;
    private $id_modalidade;
    private $foto;
    //get e set
    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }

    public function getIdEquipe()
    {
        return $this->id_equipe;
    }

    public function setIdEquipe($id_equipe)
    {
        $this->id_equipe = $id_equipe;
    }

    public function getNomeEquipe()
    {
        return $this->nome_equipe;
    }

    public function setNomeEquipe($nome_equipe)
    {
        $this->nome_equipe = $nome_equipe;
    }

    public function getContato()
    {
        return $this->contato;
    }

    public function setContato($contato)
    {
        $this->contato = $contato;
    }

    public function getIdModalidade()
    {
        return $this->id_modalidade;
    }

    public function setIdModalidade($id_modalidade)
    {
        $this->id_modalidade = $id_modalidade;
    }
    public function getFoto()
    {
        return $this->foto;
    }

    public function setFoto($foto)
    {
        $this->foto = $foto;
    }

    //metodo inserit autor
    public function inserirEquipe($id_usuario, $nome_equipe, $contato, $id_modalidade, $foto) {
        $this->setIdUsuario($id_usuario);
        $this->setNomeEquipe($nome_equipe);
        $this->setContato($contato);
        $this->setIdModalidade($id_modalidade);
        $this->setFoto($foto);
    
        try {
            $bd = $this->conectar();
    
            // --- INÍCIO DA MODIFICAÇÃO ---
            // 1. VERIFICA SE O NOME DA EQUIPE JÁ EXISTE
            $sqlCheck = "SELECT id_equipe FROM equipes WHERE nome = :nome";
            $queryCheck = $bd->prepare($sqlCheck);
            $queryCheck->bindValue(':nome', $this->getNomeEquipe(), PDO::PARAM_STR);
            $queryCheck->execute();
    
            // Se encontrou algum resultado, retorna a mensagem de erro específica
            if ($queryCheck->fetch()) {
                return "Regra de Negócio: Já existe uma equipe com este nome.";
            }
            // --- FIM DA MODIFICAÇÃO ---
    
            $sql = "INSERT INTO equipes (id_usuario, nome, contato, id_modalidade, foto)
                    VALUES (:id_usuario, :nome, :contato, :id_modalidade, :foto)";
    
            $query = $bd->prepare($sql);
    
            $query->bindValue(':id_usuario', $this->getIdUsuario(), PDO::PARAM_INT);
            $query->bindValue(':nome', $this->getNomeEquipe(), PDO::PARAM_STR);
            $query->bindValue(':contato', $this->getContato(), PDO::PARAM_STR);
            $query->bindValue(':id_modalidade', $this->getIdModalidade(), PDO::PARAM_INT);
            $query->bindValue(':foto', $this->getFoto(), PDO::PARAM_STR);
    
            // Se a execução for bem-sucedida, retorna true
            if ($query->execute()) {
                return true;
            } else {
                return "Erro ao inserir a equipe no banco de dados.";
            }
    
        } catch (PDOException $e) {
            echo "Erro ao inserir equipe: " . $e->getMessage();
            return false;
        }
    }
    
        
    
    public function consultarEquipe($nome_equipe, $id_usuario, $id_modalidade, $contato, $foto) {
        // Setar os atributos
        $this->setNomeEquipe($nome_equipe);
        $this->setIdModalidade($id_modalidade);
        $this->setContato($contato);
        $this->setFoto($foto);
        $this->setIdUsuario($id_usuario); 
    
        // Query corrigida com e.nome
        $sql = "SELECT 
            e.id_equipe, 
            e.nome, 
            e.contato, 
            e.foto,  
            m.nome AS modalidade, 
            u.email as email
        FROM equipes AS e 
        LEFT JOIN modalidade m ON e.id_modalidade = m.id_modalidade 
        LEFT JOIN usuario u ON e.id_usuario = u.id_usuario 
        WHERE 1=1";
    
        // Parâmetros
        $params = [];
    
        // Filtros dinâmicos
        if (!empty($this->getNomeEquipe())) {
            $sql .= " AND e.nome LIKE :nome";
            $params[':nome'] = "%" . $this->getNomeEquipe() . "%";
        }
    
        if (!empty($this->getIdUsuario())) {
            $sql .= " AND e.id_usuario = :id_usuario";
            $params[':id_usuario'] = $this->getIdUsuario();
        }
    
        if (!empty($this->getIdModalidade())) {
            $sql .= " AND e.id_modalidade = :id_modalidade";
            $params[':id_modalidade'] = $this->getIdModalidade();
        }
    
        if (!empty($this->getContato())) {
            $sql .= " AND e.contato LIKE :contato";
            $params[':contato'] = "%" . $this->getContato() . "%";
        }
    
        if (!empty($this->getFoto())) {
            $sql .= " AND e.foto LIKE :foto";
            $params[':foto'] = "%" . $this->getFoto() . "%";
        }
        try {
            // Conectar com o banco
            $bd = $this->conectar();
    
            // Preparar SQL
            $query = $bd->prepare($sql);
    
            // Executar a query com os parâmetros
            $query->execute($params);
    
            // Retornar o resultado
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            // Logar o erro
            error_log($e->getMessage());
            return false; // Retorna false em caso de erro
        }
    }
    
    
    
    public function alterarEquipe($id_equipe, $contato, $nome_equipe, $email, $senha)
{
    // Setando os atributos
    $this->setIdEquipe($id_equipe);
    $this->setContato($contato);
    $this->setNomeEquipe($nome_equipe);

    try {
        $bd = $this->conectar();
        $bd->beginTransaction();

        // 1. Obter o id_usuario da equipe que estamos alterando
        $sqlGetUsuario = "SELECT id_usuario FROM equipes WHERE id_equipe = :id_equipe";
        $queryGetUsuario = $bd->prepare($sqlGetUsuario);
        $queryGetUsuario->bindValue(':id_equipe', $this->getIdEquipe(), PDO::PARAM_INT);
        $queryGetUsuario->execute();
        $usuario_info = $queryGetUsuario->fetch(PDO::FETCH_OBJ);

        if (!$usuario_info) {
            $bd->rollBack();
            return "Regra de Negócio: Equipe não encontrada.";
        }
        $id_usuario = $usuario_info->id_usuario;

        // 2. Verificar se o novo e-mail já está em uso por OUTRO usuário
        $sqlCheckEmail = "SELECT id_usuario FROM usuario WHERE email = :email AND id_usuario != :id_usuario";
        $queryCheckEmail = $bd->prepare($sqlCheckEmail);
        $queryCheckEmail->bindValue(':email', $email, PDO::PARAM_STR);
        $queryCheckEmail->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $queryCheckEmail->execute();

        if ($queryCheckEmail->fetch()) {
            $bd->rollBack();
            return "Regra de Negócio: O e-mail informado já está sendo utilizado por outra equipe.";
        }

        // 3. Atualizar a tabela "equipes" com nome e contato
        $sqlEquipe = "UPDATE equipes SET nome = :nome, contato = :contato WHERE id_equipe = :id_equipe";
        $queryEquipe = $bd->prepare($sqlEquipe);
        $queryEquipe->bindValue(':nome', $this->getNomeEquipe(), PDO::PARAM_STR);
        $queryEquipe->bindValue(':contato', $this->getContato(), PDO::PARAM_STR);
        $queryEquipe->bindValue(':id_equipe', $this->getIdEquipe(), PDO::PARAM_INT);
        $queryEquipe->execute();

        // 4. Atualizar a tabela "usuario"
        if (!empty($senha)) {
            // *** MUDANÇA AQUI ***: Se a senha foi fornecida, atualiza e FORÇA A TROCA no próximo login
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sqlUsuario = "UPDATE usuario SET email = :email, senha = :senha, precisa_trocar_senha = 1 WHERE id_usuario = :id_usuario";
            $queryUsuario = $bd->prepare($sqlUsuario);
            $queryUsuario->bindValue(':senha', $senhaHash, PDO::PARAM_STR);
        } else {
            // Se a senha não foi fornecida, atualiza apenas o e-mail
            $sqlUsuario = "UPDATE usuario SET email = :email WHERE id_usuario = :id_usuario";
            $queryUsuario = $bd->prepare($sqlUsuario);
        }
        $queryUsuario->bindValue(':email', $email, PDO::PARAM_STR);
        $queryUsuario->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $queryUsuario->execute();

        $bd->commit();
        return true;

    } catch (PDOException $e) {
        if ($bd->inTransaction()) {
            $bd->rollBack();
        }
        error_log("Erro ao alterar equipe: " . $e->getMessage());
        return "Ocorreu um erro no banco de dados. Tente novamente.";
    }
}

    
    
    
    // Método para excluir equipe
public function excluirEquipe($id_equipe)
{
    try {
        $con = $this->conectar();
        $con->beginTransaction();

        // --- INÍCIO DA MODIFICAÇÃO ---
        // 1. VERIFICA SE EXISTEM LUTADORES NA EQUIPE
        $stmtCheck = $con->prepare("SELECT COUNT(*) FROM lutadores WHERE id_equipe = :id_equipe");
        $stmtCheck->bindParam(':id_equipe', $id_equipe, PDO::PARAM_INT);
        $stmtCheck->execute();
        $lutadores_count = $stmtCheck->fetchColumn();

        // Se encontrou lutadores, interrompe a operação e retorna a mensagem de erro.
        if ($lutadores_count > 0) {
            $con->rollBack(); // Desfaz a transação
            return "Regra de Negócio: Esta equipe não pode ser excluída, pois possui " . $lutadores_count . " lutador(es) associado(s). Remova ou altere os lutadores primeiro.";
        }
        // --- FIM DA MODIFICAÇÃO ---

        // 2. Buscar o id_usuario correspondente à equipe (se não houver lutadores)
        $stmt = $con->prepare("SELECT id_usuario FROM equipes WHERE id_equipe = :id_equipe");
        $stmt->bindParam(':id_equipe', $id_equipe);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$resultado) {
            throw new Exception("Equipe não encontrada.");
        }
        $id_usuario = $resultado['id_usuario'];

        // 3. Excluir a equipe
        $stmt = $con->prepare("DELETE FROM equipes WHERE id_equipe = :id_equipe");
        $stmt->bindParam(':id_equipe', $id_equipe);
        $stmt->execute();

        // 4. Excluir o usuário associado
        $stmt = $con->prepare("DELETE FROM usuario WHERE id_usuario = :id_usuario");
        $stmt->bindParam(':id_usuario', $id_usuario);
        $stmt->execute();

        // Finalizar transação
        $con->commit();
        return true; // Sucesso

    } catch (PDOException $e) {
        if ($con->inTransaction()) {
            $con->rollBack();
        }
        // Em vez de 'echo', vamos logar o erro para o desenvolvedor
        error_log("Erro ao excluir equipe: " . $e->getMessage());
        // E retornar uma mensagem genérica para o controller
        return "Ocorreu um erro no banco de dados. A exclusão foi cancelada.";
    } catch (Exception $e) {
        if ($con->inTransaction()) {
            $con->rollBack();
        }
        error_log("Erro geral ao excluir equipe: " . $e->getMessage());
        return $e->getMessage();
    }
}
public function buscarIdEquipePorUsuario($id_usuario) {
    $sql = "SELECT id_equipe FROM equipes WHERE id_usuario = :id_usuario";
    try {
        $bd = $this->conectar();
        $query = $bd->prepare($sql);
        $query->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $query->execute();
        $resultado = $query->fetch(PDO::FETCH_OBJ);
        
        // Se encontrou a equipe, retorna o ID dela
        if ($resultado) {
            return $resultado->id_equipe;
        }
        return null; // Retorna nulo se não encontrar

    } catch (PDOException $e) {
        error_log("Erro ao buscar equipe por usuário: " . $e->getMessage());
        return null;
    }
}
public function verificarNomeEquipeExistente($nome_equipe) {
    try {
        $bd = $this->conectar();
        $sql = "SELECT id_equipe FROM equipes WHERE nome = :nome";
        $query = $bd->prepare($sql);
        $query->bindValue(':nome', $nome_equipe, PDO::PARAM_STR);
        $query->execute();
        // Retorna true se encontrou uma equipe, false se não encontrou
        return $query->fetch() !== false;
    } catch (PDOException $e) {
        // Em caso de erro no banco, assume que não existe para evitar falsos bloqueios
        // O ideal seria logar o erro: error_log($e->getMessage());
        return false;
    }
}

    // --- NOVO MÉTODO ADICIONADO ---
    public function getEquipeById($id_equipe) {
        $sql = "SELECT id_equipe, nome FROM equipes WHERE id_equipe = :id_equipe";
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_equipe', $id_equipe, PDO::PARAM_INT);
            $query->execute();
            return $query->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao buscar equipe por ID: " . $e->getMessage());
            return null;
        }
    }
    
}