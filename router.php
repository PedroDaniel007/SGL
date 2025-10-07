<?php
// router.php - CÓDIGO CORRIGIDO E FINAL

// O autoload.php já foi incluído no index.php
// PASSO 1: Criar o Controller APENAS UMA VEZ.
$objController = new Controller();

// PASSO 2: Verificar se a requisição é um POST (envio de formulário).
// Se for, o script vai processar a ação e PARAR.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- PROCESSA APENAS UMA AÇÃO E PARA ---
    // Usar 'elseif' é crucial para garantir que apenas uma ação seja executada.
    

    if (isset($_POST['login'])) {
        $objController->validar(htmlspecialchars($_POST['email']), htmlspecialchars($_POST['senha']));
    }
    // ROTA CORRIGIDA E MOVIDA PARA O LUGAR CERTO
    elseif (isset($_POST['solicitar_nova_senha'])) {
        $objController->solicitar_nova_senha(htmlspecialchars($_POST['email_recuperacao']));
    }
    elseif (isset($_POST['consultar_geral'])) {
        $objController->consultar_geral(htmlspecialchars($_POST['palavra']));
    }
    elseif (isset($_POST['inserir_lutador'])) {
    $objController->inserir_lutador(
        htmlspecialchars($_POST['nome_lutador']),
        htmlspecialchars($_POST['altura']),
        htmlspecialchars($_POST['id_equipe']),
        htmlspecialchars($_POST['id_modalidade']),
        htmlspecialchars($_POST['id_categoria']),
        htmlspecialchars($_POST['id_sexo']),
        $_FILES['imagem'],
        // Adicionar os novos campos aqui
        htmlspecialchars($_POST['vitorias']),
        htmlspecialchars($_POST['derrotas']),
        htmlspecialchars($_POST['empates'])
    );
    }
    elseif (isset($_POST['consultar_lutador'])) {
        $objController->consultar_lutador(htmlspecialchars($_POST['nome']));
    }
    elseif (isset($_POST['excluir_lutador'])) {
        $objController->excluir_lutador(htmlspecialchars($_POST['id_lutador']));
    }
    elseif (isset($_POST['substituir_e_excluir_lutador'])) {
        $objController->substituir_e_excluir_lutador(
            htmlspecialchars($_POST['id_lutador_antigo']),
            htmlspecialchars($_POST['id_lutador_novo']),
            htmlspecialchars($_POST['id_chave'])
        );
    }
    elseif (isset($_POST['alterar_lutador'])) {
    $objController->alterar_lutador(
        htmlspecialchars($_POST['id_lutador']),
        htmlspecialchars($_POST['nome']),
        htmlspecialchars($_POST['altura']),
        htmlspecialchars($_POST['id_equipe']),
        htmlspecialchars($_POST['id_modalidade']),
        htmlspecialchars($_POST['id_categoria']),
        htmlspecialchars($_POST['id_sexo']),
        $_FILES['imagem'],
        htmlspecialchars($_POST['imagem_antiga']),
        // --- ADICIONE ESTAS 3 LINHAS ---
        htmlspecialchars($_POST['vitorias']),
        htmlspecialchars($_POST['derrotas']),
        htmlspecialchars($_POST['empates'])
    );
    }
    elseif (isset($_POST['inserir_equipe'])) {
        $objController->inserir_equipe(
            htmlspecialchars($_POST['nome']),
            htmlspecialchars($_POST['senha']),
            htmlspecialchars($_POST['email']),
            htmlspecialchars($_POST['contato']),
            htmlspecialchars($_POST['id_modalidade']),
            $_FILES['foto']
        );
    }
    elseif (isset($_POST['consultar_equipe'])) {
        $objController->consultar_equipe(htmlspecialchars($_POST['nome']), null, null, null, null);
    }
    elseif (isset($_POST['excluir_equipe'])) {
        $objController->excluir_equipe(htmlspecialchars($_POST['id_equipe']));
    }
    elseif (isset($_POST['alterar_equipe'])) {
        $objController->alterar_equipe(
            htmlspecialchars($_POST['id_equipe']),
            htmlspecialchars($_POST['contato']),
            htmlspecialchars($_POST['nome']),
            htmlspecialchars($_POST['email']),
            $_POST['senha'] // Não usar htmlspecialchars na senha antes de criptografar
        );
    }
    elseif (isset($_POST['inserir_chave'])) {
        // CORRIGIDO PARA RECEBER OS 7 PARÂMETROS
        $objController->inserir_chave(
            htmlspecialchars($_POST['lutador1_id']),
            htmlspecialchars($_POST['lutador2_id']),
            htmlspecialchars($_POST['id_modalidade']),
            htmlspecialchars($_POST['id_categoria']),
            htmlspecialchars($_POST['id_sexo']),
            htmlspecialchars($_POST['data_confronto']),
            htmlspecialchars($_POST['local'])
        );
    }
    elseif (isset($_POST['consultar_chave'])) {
        $objController->consultar_chave(htmlspecialchars($_POST['nome']));
    }
    elseif (isset($_POST['excluir_chave_confirmado'])) {
        $objController->excluir_chave(htmlspecialchars($_POST['id_chave']));
    }
   elseif (isset($_POST['alterar_chave'])) {
        // CORRIGIDO PARA RECEBER OS 7 PARÂMETROS
        $objController->alterar_chave(
            (int)$_POST['id'],
            (int)$_POST['lutador1_id'],
            (int)$_POST['lutador2_id'],
            (int)$_POST['id_modalidade'],
            (int)$_POST['id_categoria'],
            htmlspecialchars($_POST['data_confronto']),
            htmlspecialchars($_POST['local'])
        );
    }

    elseif (isset($_POST['consultar_geral'])) {
    $objController->consultar_geral(htmlspecialchars($_POST['palavra']));
}
// ADICIONE ESTA NOVA ROTA ABAIXO
elseif (isset($_POST['consultar_geral_chaves'])) {
    $objController->consultar_geral_chaves(htmlspecialchars($_POST['palavra_chave']));
}
// ...
elseif (isset($_POST['atualizar_senha'])) {
    $objController->atualizar_senha(
        htmlspecialchars($_POST['nova_senha']),
        htmlspecialchars($_POST['confirma_senha'])
    );
}
elseif (isset($_POST['verificar_disponibilidade'])) {
    $objController->verificar_disponibilidade_lutador();
}
elseif (isset($_POST['registrar_resultado'])) {
    $objController->registrar_resultado(
        htmlspecialchars($_POST['id_chave']),
        htmlspecialchars($_POST['vencedor_id'] ?? null), // Lida com o caso de ser nulo
        htmlspecialchars($_POST['resultado'])
    );
}

} else {
    // PASSO 3: Se NÃO for um POST, então é uma requisição GET para carregar uma página.
    $pagina = $_GET['pagina'] ?? 'login'; // Página padrão é 'login'

    // Garante que a sessão seja iniciada
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Regras de acesso - ADICIONADO 'esqueci_senha' ÀS PÁGINAS PÚBLICAS
    $paginas_publicas = ['login', 'lutadores', 'esqueci_senha'];
    if (!isset($_SESSION['email']) && !in_array($pagina, $paginas_publicas)) {
        header('Location: login.php');
        exit();
    }

    if ($pagina === 'sair') {
        session_destroy();
        header('Location: login.php');
        exit();

        
    } elseif ($pagina === 'relatorio_lutadores') {
        $objController->relatorio_lutadores();
    } elseif ($pagina === 'detalhes_lutador' && isset($_GET['id'])) {
        $objController->detalhes_lutador(htmlspecialchars($_GET['id']));
    } else {
        // Carrega a página solicitada
        $objController->redirecionar($pagina);
    }
}


?>