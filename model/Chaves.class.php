<?php
include_once "Conexao.class.php";
include_once "Lutador.class.php"; // IMPORTANTE: Incluir a classe Lutador


class Chaves extends Conexao {
    private $id;
    private $lutador1_id;
    private $lutador2_id;
    private $id_modalidade;
    private $id_categoria;
    private $data_confronto;
    private $local;

    // Getters e Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getLutador1Id() { return $this->lutador1_id; }
    public function setLutador1Id($lutador1_id) { $this->lutador1_id = $lutador1_id; }

    public function getLutador2Id() { return $this->lutador2_id; }
    public function setLutador2Id($lutador2_id) { $this->lutador2_id = $lutador2_id; }

    public function getIdModalidade() { return $this->id_modalidade; }
    public function setIdModalidade($id_modalidade) { $this->id_modalidade = $id_modalidade; }

    public function getIdCategoria() { return $this->id_categoria; }
    public function setIdCategoria($id_categoria) { $this->id_categoria = $id_categoria; }
    
    public function getDataConfronto() { return $this->data_confronto; }
    public function setDataConfronto($data_confronto) { $this->data_confronto = $data_confronto; }

    public function getLocal() { return $this->local; }
    public function setLocal($local) { $this->local = $local; }
     // Métodos para carregar os formulários
    public function listarLutadores() {
        try { $bd = $this->conectar(); $query = $bd->query("SELECT id_lutador, nome FROM lutadores ORDER BY nome ASC"); return $query->fetchAll(PDO::FETCH_OBJ); } catch (PDOException $e) { return []; }
    }
    public function listarModalidades() {
        try { $bd = $this->conectar(); $query = $bd->query("SELECT id_modalidade, nome FROM modalidade ORDER BY nome ASC"); return $query->fetchAll(PDO::FETCH_OBJ); } catch (PDOException $e) { return []; }
    }
    public function listarCategorias() {
        try { $bd = $this->conectar(); $query = $bd->query("SELECT id_categoria, peso FROM categoria ORDER BY id_categoria ASC"); return $query->fetchAll(PDO::FETCH_OBJ); } catch (PDOException $e) { return []; }
    }
    public function listarSexos() {
        try { $bd = $this->conectar(); $query = $bd->query("SELECT id_sexo, tipo FROM sexo ORDER BY tipo ASC"); return $query->fetchAll(PDO::FETCH_OBJ); } catch (PDOException $e) { return []; }
    }
    
    public function registrarResultado($id_chave, $vencedor_id, $resultado_texto) {
        try {
            $bd = $this->conectar();
            $bd->beginTransaction();
    
            // 1. Busca os detalhes do confronto ANTES de qualquer alteração
            $sqlInfo = "SELECT c.lutador1_id, l1.nome as nome1, c.lutador2_id, l2.nome as nome2, c.local, c.data_confronto
                        FROM chaves c
                        JOIN lutadores l1 ON c.lutador1_id = l1.id_lutador
                        JOIN lutadores l2 ON c.lutador2_id = l2.id_lutador
                        WHERE c.id = :id_chave";
            $queryInfo = $bd->prepare($sqlInfo);
            $queryInfo->bindValue(':id_chave', $id_chave, PDO::PARAM_INT);
            $queryInfo->execute();
            $confronto = $queryInfo->fetch(PDO::FETCH_OBJ);
    
            if (!$confronto) {
                throw new Exception("Confronto não encontrado.");
            }
    
            // 2. Atualiza a tabela 'chaves' com o resultado
            $sql = "UPDATE chaves SET vencedor_id = :vencedor_id, resultado = :resultado WHERE id = :id_chave";
            $query = $bd->prepare($sql);
            
            if ($vencedor_id === null) {
                $query->bindValue(':vencedor_id', null, PDO::PARAM_NULL);
            } else {
                $query->bindValue(':vencedor_id', $vencedor_id, PDO::PARAM_INT);
            }
            $query->bindValue(':resultado', $resultado_texto, PDO::PARAM_STR);
            $query->bindValue(':id_chave', $id_chave, PDO::PARAM_INT);
            $query->execute();
    
            // 3. Atualiza o cartel na tabela 'lutadores'
            $objLutador = new Lutador();
            if (strtolower($resultado_texto) == 'empate') {
                $objLutador->atualizarCartel($confronto->lutador1_id, 'empate');
                $objLutador->atualizarCartel($confronto->lutador2_id, 'empate');
            } else {
                $perdedor_id = ($vencedor_id == $confronto->lutador1_id) ? $confronto->lutador2_id : $confronto->lutador1_id;
                $objLutador->atualizarCartel($vencedor_id, 'vitoria');
                $objLutador->atualizarCartel($perdedor_id, 'derrota');
            }
            
            // 4. INSERE OS DADOS NA NOVA TABELA DE HISTÓRICO
            $sqlHistorico = "INSERT INTO historico_lutas (lutador_id, oponente, resultado, status, local, data_confronto)
                             VALUES (:lutador_id, :oponente, :resultado, :status, :local, :data_confronto)";
            $queryHistorico = $bd->prepare($sqlHistorico);
    
            // Define os status e oponentes
            $status1 = 'Empate';
            $status2 = 'Empate';
            if (strtolower($resultado_texto) != 'empate') {
                $status1 = ($vencedor_id == $confronto->lutador1_id) ? 'Vitória' : 'Derrota';
                $status2 = ($vencedor_id == $confronto->lutador2_id) ? 'Vitória' : 'Derrota';
            }
    
            // Grava o histórico para o Lutador 1
            $queryHistorico->execute([
                ':lutador_id' => $confronto->lutador1_id,
                ':oponente' => $confronto->nome2,
                ':resultado' => $resultado_texto,
                ':status' => $status1,
                ':local' => $confronto->local,
                ':data_confronto' => $confronto->data_confronto
            ]);
    
            // Grava o histórico para o Lutador 2
            $queryHistorico->execute([
                ':lutador_id' => $confronto->lutador2_id,
                ':oponente' => $confronto->nome1,
                ':resultado' => $resultado_texto,
                ':status' => $status2,
                ':local' => $confronto->local,
                ':data_confronto' => $confronto->data_confronto
            ]);
    
            $bd->commit();
            return true;
    
        } catch (Exception $e) { // Use 'Exception' para capturar erros genéricos também
            if ($bd->inTransaction()) {
                $bd->rollBack();
            }
            error_log("Erro ao registrar resultado: " . $e->getMessage());
            return false;
        }
    }
    

    public function inserirChave($lutador1_id, $lutador2_id, $id_modalidade, $id_categoria, $data_confronto, $local) 
    {
        try {
            $bd = $this->conectar();

            // ==========================================================
            // ETAPA 1: VALIDAÇÃO DE DATA E HORA
            // ==========================================================
            $agora = new DateTime();
            $dataConfrontoObj = new DateTime($data_confronto);

            if ($dataConfrontoObj < $agora) {
                return "Regra de Negócio: Não é possível inserir confrontos em datas ou horários passados.";
            }

            $sqlConflito = "SELECT data_confronto FROM chaves WHERE DATE(data_confronto) = DATE(:data_confronto)";
            $queryConflito = $bd->prepare($sqlConflito);
            $queryConflito->bindValue(':data_confronto', $data_confronto);
            $queryConflito->execute();
            $confrontosNoDia = $queryConflito->fetchAll(PDO::FETCH_COLUMN);

            foreach ($confrontosNoDia as $confrontoExistente) {
                $existenteObj = new DateTime($confrontoExistente);
                $diferenca = abs($dataConfrontoObj->getTimestamp() - $existenteObj->getTimestamp()) / 60;
                if ($diferenca < 15) {
                    return "Regra de Negócio: O novo confronto deve ter um intervalo de pelo menos 15 minutos de outros confrontos no mesmo dia.";
                }
            }

            // ==========================================================
            // ETAPA 2: VALIDAÇÃO DE SEXO (Como já estava)
            // ==========================================================
            $sqlSexo = "SELECT id_sexo FROM lutadores WHERE id_lutador IN (?, ?)";
            $querySexo = $bd->prepare($sqlSexo);
            $querySexo->execute([$lutador1_id, $lutador2_id]);
            $sexos = $querySexo->fetchAll(PDO::FETCH_COLUMN);
    
            if (count(array_unique($sexos)) > 1) {
                return "Regra de Negócio: Lutadores devem ser do mesmo sexo.";
            }
            
            // ==========================================================
            // ETAPA 3: VALIDAÇÃO DE CATEGORIA DE PESO
            // ==========================================================
            $sqlCategoria = "SELECT id_categoria FROM lutadores WHERE id_lutador IN (?, ?)";
            $queryCategoria = $bd->prepare($sqlCategoria);
            $queryCategoria->execute([$lutador1_id, $lutador2_id]);
            $categorias = $queryCategoria->fetchAll(PDO::FETCH_COLUMN);
    
            if (count(array_unique($categorias)) > 1) {
                return "Regra de Negócio: O peso não bateu. Os lutadores devem ser da mesma categoria.";
            }
    
            // ==========================================================
            // ETAPA 4: NOVA VALIDAÇÃO DE GÊNERO DA CATEGORIA
            // ==========================================================
            $sqlCategoriaSexo = "SELECT id_sexo FROM categoria WHERE id_categoria = ?";
            $queryCategoriaSexo = $bd->prepare($sqlCategoriaSexo);
            $queryCategoriaSexo->execute([$id_categoria]);
            $categoria_sexo_id = $queryCategoriaSexo->fetchColumn();
    
            // $sexos[0] contém o ID do sexo dos lutadores (já validado que são iguais)
            if ($categoria_sexo_id !== false && $categoria_sexo_id != $sexos[0]) {
                return "Regra de Negócio: O gênero dos lutadores não é compatível com o gênero desta categoria.";
            }
    
            // ==========================================================
            // ETAPA 5: VALIDAÇÃO CONDICIONAL DE MODALIDADE
            // ==========================================================
            $sqlMmaId = "SELECT id_modalidade FROM modalidade WHERE nome LIKE '%MMA%' LIMIT 1";
            $queryMmaId = $bd->query($sqlMmaId);
            $mma_id = $queryMmaId->fetchColumn();
    
            if ($id_modalidade != $mma_id) {
                $sqlModalidade = "SELECT id_modalidade FROM lutadores WHERE id_lutador IN (?, ?)";
                $queryModalidade = $bd->prepare($sqlModalidade);
                $queryModalidade->execute([$lutador1_id, $lutador2_id]);
                $modalidadesLutadores = $queryModalidade->fetchAll(PDO::FETCH_COLUMN);
    
                if (count(array_unique($modalidadesLutadores)) > 1) {
                    return "Regra de Negócio: Modalidades diferentes. Para este tipo de confronto, os lutadores devem ser da mesma modalidade.";
                }
            }
            
            // ==========================================================
            // ETAPA FINAL: Se todas as validações passaram, insere o confronto
            // ==========================================================
            $sql = "INSERT INTO chaves (lutador1_id, lutador2_id, id_modalidade, id_categoria, data_confronto, local) 
                    VALUES (:lutador1_id, :lutador2_id, :id_modalidade, :id_categoria, :data_confronto, :local)";
    
            $query = $bd->prepare($sql);
            $query->bindValue(':lutador1_id', $lutador1_id, PDO::PARAM_INT);
            $query->bindValue(':lutador2_id', $lutador2_id, PDO::PARAM_INT);
            $query->bindValue(':id_modalidade', $id_modalidade, PDO::PARAM_INT);
            $query->bindValue(':id_categoria', $id_categoria, PDO::PARAM_INT);
            $query->bindValue(':data_confronto', $data_confronto);
            $query->bindValue(':local', $local, PDO::PARAM_STR);
            
            if ($query->execute()) {
                return true;
            } else {
                return "Erro ao inserir o confronto no banco de dados.";
            }
    
        } catch (PDOException $e) {
            error_log("Erro PDO ao inserir chave: " . $e->getMessage());
            return "Erro de banco de dados. Contate o administrador.";
        }
    }

    // ===== MÉTODO ALTERAR CORRIGIDO E ADICIONADO =====
    public function alterarChave($id, $lutador1_id, $lutador2_id, $id_modalidade, $id_categoria, $data_confronto, $local) {
    try {
        $bd = $this->conectar();

        // --- INÍCIO DAS VALIDAÇÕES (COPIADAS DE INSERIRCHAVE) ---
        // ==========================================================
        // ETAPA 1: VALIDAÇÃO DE DATA E HORA
        // ==========================================================
        $agora = new DateTime();
        $dataConfrontoObj = new DateTime($data_confronto);

        if ($dataConfrontoObj < $agora) {
            return "Regra de Negócio: Não é possível alterar confrontos para datas ou horários passados.";
        }

        $sqlConflito = "SELECT data_confronto FROM chaves WHERE DATE(data_confronto) = DATE(:data_confronto) AND id != :id";
        $queryConflito = $bd->prepare($sqlConflito);
        $queryConflito->bindValue(':data_confronto', $data_confronto);
        $queryConflito->bindValue(':id', $id, PDO::PARAM_INT);
        $queryConflito->execute();
        $confrontosNoDia = $queryConflito->fetchAll(PDO::FETCH_COLUMN);

        foreach ($confrontosNoDia as $confrontoExistente) {
            $existenteObj = new DateTime($confrontoExistente);
            $diferenca = abs($dataConfrontoObj->getTimestamp() - $existenteObj->getTimestamp()) / 60;
            if ($diferenca < 15) {
                return "Regra de Negócio: O confronto deve ter um intervalo de pelo menos 15 minutos de outros confrontos no mesmo dia.";
            }
        }

        // VALIDAÇÃO 2: Lutadores devem ser do mesmo sexo
        $sqlSexo = "SELECT id_sexo FROM lutadores WHERE id_lutador IN (?, ?)";
        $querySexo = $bd->prepare($sqlSexo);
        $querySexo->execute([$lutador1_id, $lutador2_id]);
        $sexos = $querySexo->fetchAll(PDO::FETCH_COLUMN);
        if (count(array_unique($sexos)) > 1) {
            return "Regra de Negócio: Lutadores devem ser do mesmo sexo.";
        }

        // VALIDAÇÃO 3: Lutadores devem ser da mesma categoria de peso
        $sqlCategoria = "SELECT id_categoria FROM lutadores WHERE id_lutador IN (?, ?)";
        $queryCategoria = $bd->prepare($sqlCategoria);
        $queryCategoria->execute([$lutador1_id, $lutador2_id]);
        $categorias = $queryCategoria->fetchAll(PDO::FETCH_COLUMN);
        if (count(array_unique($categorias)) > 1) {
            return "Regra de Negócio: O peso não bateu. Os lutadores devem ser da mesma categoria.";
        }
        
        // VALIDAÇÃO 4: Gênero dos lutadores deve ser o mesmo da categoria
        $sqlCategoriaSexo = "SELECT id_sexo FROM categoria WHERE id_categoria = ?";
        $queryCategoriaSexo = $bd->prepare($sqlCategoriaSexo);
        $queryCategoriaSexo->execute([$id_categoria]);
        $categoria_sexo_id = $queryCategoriaSexo->fetchColumn();
        if ($categoria_sexo_id !== false && $categoria_sexo_id != $sexos[0]) {
            return "Regra de Negócio: O gênero dos lutadores não é compatível com o gênero desta categoria.";
        }

        // --- FIM DAS VALIDAÇÕES ---

        // Se todas as validações passaram, executa a alteração
        $sql = "UPDATE chaves SET lutador1_id = :lutador1_id, lutador2_id = :lutador2_id, id_modalidade = :id_modalidade, id_categoria = :id_categoria, data_confronto = :data_confronto, local = :local WHERE id = :id";
        
        $query = $bd->prepare($sql);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->bindValue(':lutador1_id', $lutador1_id, PDO::PARAM_INT);
        $query->bindValue(':lutador2_id', $lutador2_id, PDO::PARAM_INT);
        $query->bindValue(':id_modalidade', $id_modalidade, PDO::PARAM_INT);
        $query->bindValue(':id_categoria', $id_categoria, PDO::PARAM_INT);
        $query->bindValue(':data_confronto', $data_confronto);
        $query->bindValue(':local', $local, PDO::PARAM_STR);
        
        if ($query->execute()) {
            return true;
        } else {
            return "Erro ao atualizar o confronto no banco de dados.";
        }
        
    } catch (PDOException $e) {
        error_log("Erro ao alterar chave: " . $e->getMessage());
        return "Erro de banco de dados. Contate o administrador.";
    }
}
   public function getUltimaLuta($id_lutador) {
    // Adicionado vencedor_id ao SELECT
    $sql = "SELECT data_confronto, resultado, vencedor_id
            FROM chaves 
            WHERE (lutador1_id = :id_lutador OR lutador2_id = :id_lutador) 
              AND data_confronto < NOW() 
            ORDER BY data_confronto DESC 
            LIMIT 1";
    try {
        $bd = $this->conectar();
        $query = $bd->prepare($sql);
        $query->bindValue(':id_lutador', $id_lutador, PDO::PARAM_INT);
        $query->execute();
        return $query->fetch(PDO::FETCH_OBJ);
    } catch (PDOException $e) {
        error_log("Erro ao buscar última luta: " . $e->getMessage());
        return null;
    }
}

    // Consultar chaves (com filtro por nome)
    public function consultarChaves($nome_lutador = '') {
        // A query SQL foi corrigida para incluir os campos de imagem
        $sql = "SELECT 
                    c.id, c.data_confronto, c.local, c.vencedor_id, c.resultado,
                    m.nome AS modalidade, 
                    cat.peso AS categoria,
                    lut1.nome AS lutador1,
                    lut1.id_lutador as lutador1_id,
                    lut1.imagem AS imagem1, -- <--- LINHA ADICIONADA
                    lut2.nome AS lutador2,
                    lut2.id_lutador as lutador2_id,
                    lut2.imagem AS imagem2, -- <--- LINHA ADICIONADA
                    s.tipo AS sexo,
                    vencedor.nome as nome_vencedor,
                    c.id_modalidade, -- Adicionado para o modal de alteração
                    c.id_categoria   -- Adicionado para o modal de alteração
                FROM chaves c
                LEFT JOIN lutadores lut1 ON c.lutador1_id = lut1.id_lutador
                LEFT JOIN lutadores lut2 ON c.lutador2_id = lut2.id_lutador
                LEFT JOIN lutadores vencedor ON c.vencedor_id = vencedor.id_lutador
                LEFT JOIN sexo s ON lut1.id_sexo = s.id_sexo
                LEFT JOIN modalidade m ON c.id_modalidade = m.id_modalidade
                LEFT JOIN categoria cat ON c.id_categoria = cat.id_categoria";
        
        if (!empty($nome_lutador)) {
            $sql .= " WHERE lut1.nome LIKE :nome OR lut2.nome LIKE :nome";
        }
    
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            if (!empty($nome_lutador)) {
                $query->bindValue(':nome', '%' . $nome_lutador . '%', PDO::PARAM_STR);
            }
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao consultar chaves: " . $e->getMessage());
            return false;
        }
    }

    // Excluir chave
    public function excluirChave($id) {
        $this->setId($id);
        $sql = "DELETE FROM chaves WHERE id = :id";
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id', $this->getId(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            error_log("Erro ao excluir chave: " . $e->getMessage());
            return false;
        }
    }

    // Consultar confrontos para a página principal
    public function consultarConfrontosAgrupados() {
        $sql = "SELECT 
                    c.id, c.data_confronto, c.local,
                    m.nome AS modalidade, 
                    cat.peso AS categoria,
                    lut1.nome AS lutador1,
                    lut1.imagem AS imagem1,
                    lut2.nome AS lutador2,
                    lut2.imagem AS imagem2,
                    s.tipo AS sexo
                FROM chaves c
                LEFT JOIN lutadores lut1 ON c.lutador1_id = lut1.id_lutador
                LEFT JOIN lutadores lut2 ON c.lutador2_id = lut2.id_lutador
                LEFT JOIN sexo s ON lut1.id_sexo = s.id_sexo
                LEFT JOIN modalidade m ON c.id_modalidade = m.id_modalidade
                LEFT JOIN categoria cat ON c.id_categoria = cat.id_categoria
                ORDER BY cat.peso, m.nome";
        
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao consultar confrontos agrupados: " . $e->getMessage());
            return [];
        }
    }
    public function consultarConfrontosDoDia() {
        $sql = "SELECT 
                    c.id, c.data_confronto, c.local, c.vencedor_id, c.resultado,
                    m.nome AS modalidade, 
                    cat.peso AS categoria,
                    lut1.nome AS lutador1,
                    lut1.id_lutador as lutador1_id,
                    lut1.imagem AS imagem1,
                    lut2.nome AS lutador2,
                    lut2.id_lutador as lutador2_id,
                    lut2.imagem AS imagem2,
                    vencedor.nome as nome_vencedor
                FROM chaves c
                LEFT JOIN lutadores lut1 ON c.lutador1_id = lut1.id_lutador
                LEFT JOIN lutadores lut2 ON c.lutador2_id = lut2.id_lutador
                LEFT JOIN lutadores vencedor ON c.vencedor_id = vencedor.id_lutador
                LEFT JOIN modalidade m ON c.id_modalidade = m.id_modalidade
                LEFT JOIN categoria cat ON c.id_categoria = cat.id_categoria
                WHERE DATE(c.data_confronto) = CURDATE()
                ORDER BY c.data_confronto ASC";
        
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao consultar confrontos do dia: " . $e->getMessage());
            return [];
        }
    }
    
    public function consultarGeralChaves($palavra)
{
    // A query busca em várias colunas de tabelas relacionadas
    $sql = "SELECT 
                c.id, c.data_confronto, c.local, c.vencedor_id, c.resultado, -- <--- CAMPO ADICIONADO AQUI
                m.nome AS modalidade, 
                cat.peso AS categoria,
                lut1.nome AS lutador1,
                lut1.id_lutador as lutador1_id,
                lut1.imagem AS imagem1,
                lut2.nome AS lutador2,
                lut2.id_lutador as lutador2_id,
                lut2.imagem AS imagem2,
                vencedor.nome as nome_vencedor
            FROM chaves c
            LEFT JOIN lutadores lut1 ON c.lutador1_id = lut1.id_lutador
            LEFT JOIN lutadores lut2 ON c.lutador2_id = lut2.id_lutador
            LEFT JOIN lutadores vencedor ON c.vencedor_id = vencedor.id_lutador
            LEFT JOIN modalidade m ON c.id_modalidade = m.id_modalidade
            LEFT JOIN categoria cat ON c.id_categoria = cat.id_categoria
            WHERE lut1.nome LIKE :palavra 
            OR lut2.nome LIKE :palavra  
            OR m.nome LIKE :palavra  
            OR cat.peso LIKE :palavra
            OR c.local LIKE :palavra
            ORDER BY c.data_confronto DESC";

    try {
        $bd = $this->conectar();
        $query = $bd->prepare($sql);
        $query->bindValue(':palavra', "%" . $palavra . "%", PDO::PARAM_STR);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    } catch (PDOException $e) {
        error_log("Erro na consulta geral de chaves: " . $e->getMessage());
        return [];
    }
}
}