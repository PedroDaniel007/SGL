<?php
//incluir a classe conexao
include_once "Conexao.class.php";
//Classe Autor
class Lutador extends Conexao{
    //atributos
    private $id_lutador;
    private $nome;
    private $altura;
    private $id_equipe;
    private $id_modalidade;
    private $id_categoria;
    private $id_sexo;
    private $imagem;
    // NOVOS ATRIBUTOS PARA O CARTEL
    private $vitorias;
    private $derrotas;
    private $empates;

    //get e set
    public function getIdLutador() {
        return $this->id_lutador;
    }

    public function setIdLutador($id_lutador) {
        $this->id_lutador = $id_lutador;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getAltura() {
        return $this->altura;
    }

    public function setAltura($altura) {
        $this->altura = $altura;
    }

    public function getIdEquipe() {
        return $this->id_equipe;
    }

    public function setIdEquipe($id_equipe) {
        $this->id_equipe = $id_equipe;
    }

    public function getIdModalidade() {
        return $this->id_modalidade;
    }

    public function setIdModalidade($id_modalidade) {
        $this->id_modalidade = $id_modalidade;
    }

    public function getIdCategoria() {
        return $this->id_categoria;
    }

    public function setIdCategoria($id_categoria) {
        $this->id_categoria = $id_categoria;
    }

    

    public function getIdSexo() {
        return $this->id_sexo;
    }

    public function setIdSexo($id_sexo) {
        $this->id_sexo = $id_sexo;
    }
    public function getImagem()
    {
        return $this->imagem;
    }

    public function setImagem($imagem)
    {
        $this->imagem = $imagem;
    }

    // GETTERS E SETTERS PARA O CARTEL
    public function getVitorias() {
        return $this->vitorias;
    }
    public function setVitorias($vitorias) {
        $this->vitorias = $vitorias;
    }
    public function getDerrotas() {
        return $this->derrotas;
    }
    public function setDerrotas($derrotas) {
        $this->derrotas = $derrotas;
    }
    public function getEmpates() {
        return $this->empates;
    }
    public function setEmpates($empates) {
        $this->empates = $empates;
    }


    //metodo inserit autor
   public function inserirLutador(
    $nome, $altura, $id_equipe, $id_modalidade, 
    $id_categoria,  $id_sexo, $imagem,
    $vitorias = 0, $derrotas = 0, $empates = 0
){
    // Set dos atributos
    $this->setNome($nome);
    $this->setAltura($altura);
    $this->setIdEquipe($id_equipe);
    $this->setIdModalidade($id_modalidade);
    $this->setIdCategoria($id_categoria);
    $this->setIdSexo($id_sexo);
    $this->setImagem($imagem);
    $this->setVitorias($vitorias);
    $this->setDerrotas($derrotas);
    $this->setEmpates($empates);
 
    try {
        $bd = $this->conectar();
        
        // --- VALIDAÇÃO ADICIONADA AQUI ---
        // Verifica se já existe um lutador com o mesmo nome na mesma equipe
        $sqlCheck = "SELECT id_lutador FROM lutadores WHERE nome = :nome AND id_equipe = :id_equipe";
        $queryCheck = $bd->prepare($sqlCheck);
        $queryCheck->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
        $queryCheck->bindValue(':id_equipe', $this->getIdEquipe(), PDO::PARAM_INT);
        $queryCheck->execute();
 
        if ($queryCheck->fetch()) {
            // Se encontrou, retorna a mensagem de erro clara
            return "Regra de Negócio: Este lutador já está cadastrado. Para atualizar os dados, use a tela de 'Consultar' e clique em 'Alterar'.";
        }
        $sqlEquipe = "SELECT id_modalidade FROM equipes WHERE id_equipe = :id_equipe";
        $queryEquipe = $bd->prepare($sqlEquipe);
        $queryEquipe->bindValue(':id_equipe', $this->getIdEquipe(), PDO::PARAM_INT);
        $queryEquipe->execute();
        $equipe_modalidade_id = $queryEquipe->fetchColumn();

        if ($equipe_modalidade_id != $this->getIdModalidade()) {
            return "Regra de Negócio: A modalidade do lutador não corresponde à modalidade da equipe.";
        }
        // --- FIM DA VALIDAÇÃO ---

        // Se passou na validação, continua com a inserção
        $sql = "INSERT INTO lutadores (nome, altura, id_equipe, id_modalidade, id_categoria,  id_sexo, imagem, vitorias, derrotas, empates) 
                VALUES (:nome, :altura, :id_equipe, :id_modalidade, :id_categoria,  :id_sexo, :imagem, :vitorias, :derrotas, :empates)";
 
        $query = $bd->prepare($sql);
         
        $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
        $query->bindValue(':altura', $this->getAltura(), PDO::PARAM_STR);
        $query->bindValue(':id_equipe', $this->getIdEquipe(), PDO::PARAM_INT);
        $query->bindValue(':id_modalidade', $this->getIdModalidade(), PDO::PARAM_INT);
        $query->bindValue(':id_categoria', $this->getIdCategoria(), PDO::PARAM_INT);
        $query->bindValue(':id_sexo', $this->getIdSexo(), PDO::PARAM_INT);
        $query->bindValue(':imagem', $this->getImagem(), PDO::PARAM_STR);
        $query->bindValue(':vitorias', $this->getVitorias(), PDO::PARAM_INT);
        $query->bindValue(':derrotas', $this->getDerrotas(), PDO::PARAM_INT);
        $query->bindValue(':empates', $this->getEmpates(), PDO::PARAM_INT);
 
        if ($query->execute()) {
            return true; // Sucesso
        } else {
            return false; // Erro genérico
        }
         
    } catch (PDOException $e) {
        // Log do erro para o desenvolvedor
        error_log("Erro ao inserir lutador: " . $e->getMessage());
        return false;
    } 
}

    public function listarEquipes() {
        $sql = "SELECT id_equipe, nome FROM equipes ORDER BY nome ASC";
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) { return []; }
    }

    public function listarModalidades() {
        $sql = "SELECT id_modalidade, nome FROM modalidade ORDER BY nome ASC";
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) { return []; }
    }

    public function listarCategorias() {
        $sql = "SELECT id_categoria, peso FROM categoria ORDER BY id_categoria ASC";
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) { return []; }
    }

    

    public function listarSexos() {
        $sql = "SELECT id_sexo, tipo FROM sexo ORDER BY tipo ASC";
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) { return []; }
    }

public function consultarLutador($nome, $id_equipe_logada = null) {
    $this->setNome($nome);
    
    // ATUALIZAÇÃO: Adicionar vitorias, derrotas e empates ao SELECT
    $sql = "SELECT 
        l.id_lutador, 
        l.nome, 
        l.altura,
        l.imagem,
        l.id_equipe,
        l.id_modalidade,
        l.id_categoria,
        l.id_sexo,
        l.vitorias,
        l.derrotas,
        l.empates,
        m.nome AS modalidade, 
        g.peso, 
        s.tipo AS sexo,
        e.nome AS equipe 
        FROM lutadores AS l 
        LEFT JOIN modalidade m ON l.id_modalidade = m.id_modalidade 
        LEFT JOIN sexo s ON l.id_sexo = s.id_sexo
        LEFT JOIN equipes e ON l.id_equipe = e.id_equipe
        LEFT JOIN categoria g ON l.id_categoria = g.id_categoria 
        WHERE l.nome LIKE :nome";

    if ($id_equipe_logada !== null) {
        $sql .= " AND l.id_equipe = :id_equipe";
    }

    try {
        $bd = $this->conectar();
        $query = $bd->prepare($sql);
        $query->bindValue(':nome', "%" . $this->getNome() . "%", PDO::PARAM_STR);

        if ($id_equipe_logada !== null) {
            $query->bindValue(':id_equipe', $id_equipe_logada, PDO::PARAM_INT);
        }

        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}
    
    
    public function alterarLutador(
    $id_lutador, $nome, $altura, $id_equipe, $id_modalidade,
    $id_categoria, $id_sexo, $imagem = null,
    $vitorias, $derrotas, $empates
) {
    // Setters para todos os campos
    $this->setIdLutador($id_lutador);
    $this->setNome($nome);
    $this->setAltura($altura);
    $this->setIdEquipe($id_equipe);
    $this->setIdModalidade($id_modalidade);
    $this->setIdCategoria($id_categoria);
    $this->setIdSexo($id_sexo);
    $this->setImagem($imagem); // Adicionado o setter para a imagem
    $this->setVitorias($vitorias);
    $this->setDerrotas($derrotas);
    $this->setEmpates($empates);

    // SQL (já estava correto)
    $sql = "UPDATE lutadores SET 
                nome = :nome, 
                altura = :altura, 
                id_equipe = :id_equipe, 
                id_modalidade = :id_modalidade, 
                id_categoria = :id_categoria,  
                id_sexo = :id_sexo,
                vitorias = :vitorias,
                derrotas = :derrotas,
                empates = :empates
            ";

    if ($imagem) {
        $sql .= ", imagem = :imagem";
    }
    $sql .= " WHERE id_lutador = :id_lutador";

    try {
        $bd = $this->conectar();
        $query = $bd->prepare($sql);

        // Binds para todos os valores
        $query->bindValue(':id_lutador', $this->getIdLutador(), PDO::PARAM_INT);
        $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
        $query->bindValue(':altura', $this->getAltura(), PDO::PARAM_STR);
        $query->bindValue(':id_equipe', $this->getIdEquipe(), PDO::PARAM_INT);
        $query->bindValue(':id_modalidade', $this->getIdModalidade(), PDO::PARAM_INT);
        $query->bindValue(':id_categoria', $this->getIdCategoria(), PDO::PARAM_INT);
        $query->bindValue(':id_sexo', $this->getIdSexo(), PDO::PARAM_INT);
        $query->bindValue(':vitorias', $this->getVitorias(), PDO::PARAM_INT);
        $query->bindValue(':derrotas', $this->getDerrotas(), PDO::PARAM_INT);
        $query->bindValue(':empates', $this->getEmpates(), PDO::PARAM_INT);

        if ($imagem) {
            $query->bindValue(':imagem', $this->getImagem(), PDO::PARAM_STR);
        }
        $sqlEquipe = "SELECT id_modalidade FROM equipes WHERE id_equipe = :id_equipe";
$queryEquipe = $bd->prepare($sqlEquipe);
$queryEquipe->bindValue(':id_equipe', $this->getIdEquipe(), PDO::PARAM_INT);
$queryEquipe->execute();
$equipe_modalidade_id = $queryEquipe->fetchColumn();

if ($equipe_modalidade_id != $this->getIdModalidade()) {
    return "Regra de Negócio: A modalidade do lutador não corresponde à modalidade da equipe.";
}

        return $query->execute();

    } catch (PDOException $e) {
        error_log("Erro ao alterar lutador: " . $e->getMessage()); // Adiciona log de erro
        return false;
    }
}

    //metodo excluir autor
    public function excluirLutador($id_lutador){
        $this->setIdLutador($id_lutador);
        try {
            $bd = $this->conectar();
            $sql = "DELETE FROM lutadores WHERE id_lutador = :id_lutador";
            $query = $bd->prepare($sql);
            $query->bindValue(':id_lutador', $this->getIdLutador(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            error_log("Erro ao excluir lutador: " . $e->getMessage());
            return false;
        }
    }

    public function getConfrontosFuturos($id_lutador) {
        try {
            $bd = $this->conectar();
            $sql = "SELECT c.id, c.data_confronto, c.local, 
                           c.lutador1_id, c.lutador2_id,
                           l2.nome as oponente 
                    FROM chaves c
                    LEFT JOIN lutadores l2 ON (
                        CASE 
                            WHEN c.lutador1_id = :id_lutador THEN c.lutador2_id 
                            ELSE c.lutador1_id 
                        END
                    ) = l2.id_lutador
                    WHERE (c.lutador1_id = :id_lutador OR c.lutador2_id = :id_lutador) 
                    AND c.data_confronto > NOW()";
            $query = $bd->prepare($sql);
            $query->bindValue(':id_lutador', $id_lutador, PDO::PARAM_INT);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getLutadorById($id_lutador) {
        try {
            $bd = $this->conectar();
            $sql = "SELECT * FROM lutadores WHERE id_lutador = :id_lutador";
            $query = $bd->prepare($sql);
            $query->bindValue(':id_lutador', $id_lutador, PDO::PARAM_INT);
            $query->execute();
            return $query->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return null;
        }
    }

    public function getLutadoresCompativeis($id_categoria, $id_sexo, $ids_a_excluir) {
        try {
            $bd = $this->conectar();
            if (empty($ids_a_excluir)) {
                return [];
            }
            $placeholders = implode(',', array_fill(0, count($ids_a_excluir), '?'));
            $sql = "SELECT id_lutador, nome FROM lutadores 
                    WHERE id_categoria = ? AND id_sexo = ?
                    AND id_lutador NOT IN ($placeholders)";
            
            $query = $bd->prepare($sql);
            $params = [$id_categoria, $id_sexo, ...$ids_a_excluir];
            $query->execute($params);
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro em getLutadoresCompativeis: " . $e->getMessage());
            return [];
        }
    }

    public function substituirEExcluirLutador($id_antigo, $id_novo, $id_chave) {
        try {
            $bd = $this->conectar();
            $bd->beginTransaction();

            // Atualiza a chave
            $sql_update = "UPDATE chaves 
                           SET lutador1_id = CASE WHEN lutador1_id = :id_antigo THEN :id_novo ELSE lutador1_id END,
                               lutador2_id = CASE WHEN lutador2_id = :id_antigo THEN :id_novo ELSE lutador2_id END
                           WHERE id = :id_chave";
            $query_update = $bd->prepare($sql_update);
            $query_update->execute([':id_antigo' => $id_antigo, ':id_novo' => $id_novo, ':id_chave' => $id_chave]);

            // Exclui o lutador antigo
            $sql_delete = "DELETE FROM lutadores WHERE id_lutador = :id_antigo";
            $query_delete = $bd->prepare($sql_delete);
            $query_delete->execute([':id_antigo' => $id_antigo]);

            $bd->commit();
            return true;
        } catch (PDOException $e) {
            $bd->rollBack();
            return false;
        }
    }
    
    // NOVO MÉTODO PARA ATUALIZAR O CARTEL
    public function atualizarCartel($id_lutador, $resultado) {
        $sql = "";
        if ($resultado == 'vitoria') {
            $sql = "UPDATE lutadores SET vitorias = vitorias + 1 WHERE id_lutador = :id_lutador";
        } elseif ($resultado == 'derrota') {
            $sql = "UPDATE lutadores SET derrotas = derrotas + 1 WHERE id_lutador = :id_lutador";
        } elseif ($resultado == 'empate') {
            $sql = "UPDATE lutadores SET empates = empates + 1 WHERE id_lutador = :id_lutador";
        }

        if ($sql) {
            try {
                $bd = $this->conectar();
                $query = $bd->prepare($sql);
                $query->bindValue(':id_lutador', $id_lutador, PDO::PARAM_INT);
                return $query->execute();
            } catch (PDOException $e) {
                error_log("Erro ao atualizar cartel: " . $e->getMessage());
                return false;
            }
        }
        return false;
    }


    //metodo consultar Geral
    public function consultarGeral($palavra)
    {
        // ATUALIZAÇÃO: Adicionar vitorias, derrotas e empates ao SELECT
        $sql = "SELECT 
                l.imagem, 
                l.nome, 
                l.vitorias,
                l.derrotas,
                l.empates,
                m.nome AS modalidade, 
                e.nome AS equipe, 
                s.tipo AS sexo,
                g.peso
            FROM lutadores AS l
            LEFT JOIN modalidade m ON l.id_modalidade = m.id_modalidade
            LEFT JOIN sexo s ON l.id_sexo = s.id_sexo
            LEFT JOIN equipes e ON l.id_equipe = e.id_equipe
            LEFT JOIN categoria g ON l.id_categoria = g.id_categoria
            WHERE l.nome LIKE :palavra 
            OR m.nome LIKE :palavra  
            OR e.nome LIKE :palavra  
            OR g.peso LIKE :palavra;
            OR s.tipo LIKE :palavra;
";

        //ordenar a tabela
        $sql .= " order by nome ";

        //executa a query
        try {
            //conectar com o banco
            $bd = $this->conectar();
            //preparar o sql
            $query = $bd->prepare($sql);
            //blidagem dos dados
            $query->bindValue(':palavra', "%" . $palavra . "%", PDO::PARAM_STR);
            //excutar a query
            $query->execute();
            //retorna o resultado
            $resultado = $query->fetchAll(PDO::FETCH_OBJ);
            return $resultado;

        } catch (PDOException $e) {
            print "Erro ao consultar" . $e->getMessage();
            die();
            return false;
        }
    }
    
    // ==========================================================
    // MÉTODO MODIFICADO - ESTA É A VERSÃO CORRETA
    // ==========================================================
    public function gerarRelatorioLutadores() {
        // A query agora busca os dados diretamente da tabela 'lutadores'
        // e calcula o total de lutas somando as colunas do cartel.
        $sql = "SELECT 
                    l.id_lutador,
                    l.nome,
                    l.imagem,
                    e.nome as equipe,
                    (l.vitorias + l.derrotas + l.empates) as total_lutas,
                    l.vitorias,
                    l.derrotas
                FROM lutadores l
                LEFT JOIN equipes e ON l.id_equipe = e.id_equipe
                ORDER BY l.nome";
        
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de lutadores: " . $e->getMessage());
            return [];
        }
    }

    public function getHistoricoLutador($id_lutador) {
        // A query agora busca da nova tabela 'historico_lutas'
        $sql = "SELECT 
                    data_confronto,
                    local,
                    resultado,
                    status,
                    oponente
                FROM historico_lutas
                WHERE lutador_id = :id_lutador
                ORDER BY data_confronto DESC";
        
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_lutador', $id_lutador, PDO::PARAM_INT);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao buscar histórico do lutador: " . $e->getMessage());
            return [];
        }
    }
}
?>