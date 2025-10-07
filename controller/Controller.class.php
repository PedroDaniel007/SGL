<?php
require_once __DIR__ . '/../model/Chaves.class.php'; // Adicione esta linha

// Importa as classes do PHPMailer para o escopo global
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// O caminho __DIR__ . '/../src/...' está correto baseado na sua estrutura de pastas
require_once __DIR__ . '/../src/Exception.php';
require_once __DIR__ . '/../src/PHPMailer.php';
require_once __DIR__ . '/../src/SMTP.php';

//classe de controle
class Controller
{
     public function enviarEmailCadastroEquipe($email, $nome_equipe, $senha)
    {
        $mail = new PHPMailer(true);

        try {
            
            // --- Configurações do Servidor SMTP ---
            // IMPORTANTE: Substitua com os dados do seu e-mail!
            $mail->isSMTP(); 
            $mail->Host       = 'h63.servidorhh.com'; // Servidor SMTP (ex: smtp.gmail.com)
            $mail->SMTPAuth   = true;
            $mail->Username   = 'sgl@tds104-senac.online'; // SEU E-MAIL
            $mail->Password   = 'Sgl!@#$1234';    // SUA SENHA (para Gmail, use "Senha de App")
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            // --- Remetente e Destinatário ---
            $mail->setFrom('sgl@tds104-senac.online', 'Sistema de Lutas SGL'); // Quem está enviando
            $mail->addAddress($email, $nome_equipe);     // Quem vai receber

            // --- Conteúdo do E-mail ---
            $mail->isHTML(true);
            $mail->Subject = 'Bem-vindo! Seus dados de acesso foram criados';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; line-height: 1.6;'>
                    <h2>Ol&aacute;, equipe <strong>" . htmlspecialchars($nome_equipe) . "</strong>!</h2>
                    <p>Seu cadastro em nosso sistema foi realizado com sucesso.</p>
                    <p>Utilize os dados abaixo para seu primeiro acesso:</p>
                    <ul style='list-style-type: none; padding: 0;'>
                        <li><strong>Login (E-mail):</strong> " . htmlspecialchars($email) . "</li>
                        <li><strong>Senha de Acesso:</strong> " . htmlspecialchars($senha) . "</li>
                    </ul>
                    <p>Recomendamos que voc&ecirc; altere sua senha ap&oacute;s o primeiro login.</p>
                    <br>
                    <p>Atenciosamente,<br>
                    <strong>Equipe do Sistema SGL</strong></p>
                </div>";
            $mail->AltBody = "Olá, equipe " . $nome_equipe . "!\nSeu cadastro foi realizado.\nLogin: " . $email . "\nSenha: " . $senha;

            $mail->send();
            return true;
        } catch (Exception $e) {
            // Em um ambiente real, grave o erro em um log em vez de exibi-lo
            error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
            return false;
        }
    }


    //atributos

    //metodos

    public function redirecionar($pagina)
{
    // Garante que a sessão seja iniciada
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $menu = $this->menu();

    // --- LÓGICA ADICIONADA AQUI ---
    // Verificamos se a página que o usuário quer ver é a 'principal'
    if ($pagina === 'principal') {
        // Se for, nós criamos um objeto da classe Chaves
        $objChaves = new Chaves();
        // E chamamos o método para buscar os confrontos do dia,
        // guardando o resultado na variável $confrontosDoDia
        $confrontosDoDia = $objChaves->consultarConfrontosDoDia();
    }
    // --- FIM DA LÓGICA ---

    // Finalmente, incluímos o arquivo da view.
    // Se a página for a 'principal', a variável $confrontosDoDia estará disponível dentro dela.
    include_once 'view/' . $pagina . '.php';
}

    //validar login
    public function validar($email, $senha)
    {
        // Garante que a sessão seja iniciada
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // --- INÍCIO DA VALIDAÇÃO DO GOOGLE reCAPTCHA ---
        
        // 1. Defina sua Chave Secreta
        $chave_secreta = "6LfMtd0rAAAAAINfQghp8nIxzJrj5LXzbONGrnF7";
        
        // 2. Pegue a resposta que o usuário enviou do formulário
        $resposta_recaptcha = $_POST['g-recaptcha-response'];
        
        // 3. Faça a verificação junto à API do Google
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $dados = [
            'secret'   => $chave_secreta,
            'response' => $resposta_recaptcha,
            'remoteip' => $_SERVER['REMOTE_ADDR'] // Opcional, mas recomendado
        ];

        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($dados)
            ]
        ];
        $contexto  = stream_context_create($options);
        $resultado = file_get_contents($url, false, $contexto);
        $resposta_json = json_decode($resultado);

        // 4. Verifique se a resposta foi um sucesso
        if ($resposta_json === null || !$resposta_json->success) {
            // Se a verificação falhou, mostre um erro e pare o processo
            include_once 'login.php';
            $this->mostrarMensagem("A verificação 'Não sou um robô' falhou. Tente novamente.");
            return; // Para a execução
        }

        // --- FIM DA VALIDAÇÃO DO GOOGLE reCAPTCHA ---
        
        // Se o reCAPTCHA passou, a lógica de login continua normalmente...
        $objUsuario = new Usuario();
        $dadosUsuario = $objUsuario->validarLogin($email, $senha);

        if ($dadosUsuario) {
            session_regenerate_id(true);
            $_SESSION['id_usuario'] = $dadosUsuario->id_usuario;
            $_SESSION['email'] = $email;

            if ($dadosUsuario->precisa_trocar_senha == 1) {
                include_once 'view/trocar_senha.php';
                exit();
            }

            $objEquipe = new Equipe();
            $_SESSION['id_equipe'] = $objEquipe->buscarIdEquipePorUsuario($dadosUsuario->id_usuario);
            
            $menu = $this->menu();
            $objChaves = new Chaves();
            $confrontosDoDia = $objChaves->consultarConfrontosDoDia();
            include_once 'view/principal.php';
        } else {
            include_once 'login.php';
            $this->mostrarMensagem("Login ou senha inválido");
        }
    }
    public function atualizar_senha($nova_senha, $confirma_senha) {
        session_start();
        
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: login.php');
            exit();
        }
    
        // 1. As senhas digitadas coincidem?
        if ($nova_senha !== $confirma_senha) {
            include_once 'view/trocar_senha.php';
            $this->mostrarMensagem("As senhas não coincidem. Tente novamente.");
            return;
        }
    
        $objUsuario = new Usuario();
        $id_usuario = $_SESSION['id_usuario'];
        
        // 2. A nova senha é diferente da antiga?
        $senha_antiga = $objUsuario->getSenhaAtual($id_usuario);
        if ($senha_antiga && $nova_senha === $senha_antiga) {
            include_once 'view/trocar_senha.php';
            $this->mostrarMensagem("A nova senha não pode ser igual à senha anterior.");
            return;
        }
    
        // 3. A nova senha é forte o suficiente?
        $erros_senha_forte = [];
        if (strlen($nova_senha) < 8) $erros_senha_forte[] = "ter no mínimo 8 caracteres";
        if (!preg_match('/[A-Z]/', $nova_senha)) $erros_senha_forte[] = "ter uma letra maiúscula";
        if (!preg_match('/[a-z]/', $nova_senha)) $erros_senha_forte[] = "ter uma letra minúscula";
        if (!preg_match('/[0-9]/', $nova_senha)) $erros_senha_forte[] = "ter um número";
        if (!preg_match('/[\W_]/', $nova_senha)) $erros_senha_forte[] = "ter um caractere especial (ex: !@#$)";
    
        if (!empty($erros_senha_forte)) {
            $mensagem_erro = "A senha não é forte o suficiente. Ela precisa: " . implode(', ', $erros_senha_forte) . ".";
            include_once 'view/trocar_senha.php';
            $this->mostrarMensagem($mensagem_erro);
            return;
        }
    
        // Se todas as validações passaram, atualiza a senha
        $resultado = $objUsuario->atualizarSenha($id_usuario, $nova_senha);
    
        if ($resultado) {
            session_destroy();
            include_once 'login.php';
            $this->mostrarMensagem("Senha alterada com sucesso! Por favor, faça o login novamente.");
        } else {
            include_once 'view/trocar_senha.php';
            $this->mostrarMensagem("Ocorreu um erro ao tentar alterar a senha.");
        }
    }

    public function inserir_lutador($nome, $altura, $id_equipe, $id_modalidade, 
    $id_categoria,  $id_sexo, $imagem,
    $vitorias, $derrotas, $empates)
    {
        // A parte de upload do arquivo não muda
        $local = "assets/fotos/";
        $nome_arquivo = $imagem['name'];
        $codigo = strtoupper(substr(md5(date("YmdHis")), 1, 7));
        $caminho_imagem = $local . $codigo . $nome_arquivo;
        move_uploaded_file($imagem['tmp_name'], $local . $codigo . $nome_arquivo);
        
        // Instancia a classe Lutador
        $objLutador = new Lutador();
    
        // --- A LÓGICA CORRIGIDA ESTÁ AQUI ---
        // Chama o método para inserir o lutador e guarda o resultado em uma variável
        $resultado = $objLutador->inserirLutador($nome, $altura, $id_equipe, $id_modalidade, 
        $id_categoria,  $id_sexo, $caminho_imagem,
        $vitorias, $derrotas, $empates);
        
        session_start();
        $menu = $this->menu();
        include_once 'view/consultar_lutador.php';
    
        // A verificação agora é estrita (=== true). Isso diferencia o sucesso de uma mensagem de erro.
        if ($resultado === true) {
            // Se o resultado for exatamente 'true', a inserção foi um sucesso.
            $this->mostrarMensagem("Lutador inserido com sucesso!");
        } else {
            // Caso contrário, pode ser uma mensagem de erro (string) ou 'false'.
            // Se for uma string (nossa mensagem customizada da Model), exibe ela.
            // Se não for, exibe a mensagem de erro genérica.
            $mensagemErro = is_string($resultado) ? $resultado : "Erro ao inserir lutador!";
            $this->mostrarMensagem($mensagemErro);
        }
    }

public function consultar_lutador($nome)
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    $menu = $this->menu();
    $objLutador = new Lutador();

    $id_equipe_a_filtrar = null;
    // --- ALTERAÇÃO AQUI ---
    // Se o usuário logado NÃO for o admin, pegamos o id_equipe da sessão para usar como filtro
    if (isset($_SESSION['email']) && $_SESSION['email'] != 'poatan@gmail.com') {
        $id_equipe_a_filtrar = $_SESSION['id_equipe'] ?? null;
    }

    // Passamos o ID da equipe (ou null se for admin) para o método de consulta
    $resultado = $objLutador->consultarLutador($nome, $id_equipe_a_filtrar);

    include_once 'view/consultar_lutador.php';

    // A mensagem de "nenhum lutador encontrado" continua funcionando como antes
    if (empty($resultado) && isset($_POST['consultar_lutador'])) {
        $this->mostrarMensagem("Nenhum lutador foi encontrado com os critérios informados.");
    }
}



    //excluir autor
    public function excluir_lutador($id_lutador)
    {
        $objLutador = new Lutador();
        if ($objLutador->excluirLutador($id_lutador)) {
            session_start();
            $menu = $this->menu();
            include_once 'view/consultar_lutador.php';
            $this->mostrarMensagem("Lutador excluído com sucesso!");
        } else {
            session_start();
            $menu = $this->menu();
            include_once 'view/consultar_lutador.php';
            $this->mostrarMensagem("Erro ao excluir lutador.");
        }
    }

    public function substituir_e_excluir_lutador($id_lutador_antigo, $id_lutador_novo, $id_chave)
    {
        $objLutador = new Lutador();
        if ($objLutador->substituirEExcluirLutador($id_lutador_antigo, $id_lutador_novo, $id_chave)) {
            session_start();
            $menu = $this->menu();
            include_once 'view/consultar_lutador.php';
            $this->mostrarMensagem("Lutador substituído e excluído com sucesso!");
        } else {
            session_start();
            $menu = $this->menu();
            include_once 'view/consultar_lutador.php';
            $this->mostrarMensagem("Erro ao substituir e excluir o lutador.");
        }
    }

    public function alterar_lutador(
    $id_lutador, $nome, $altura, $id_equipe, $id_modalidade,
    $id_categoria, $id_sexo, $imagem, $imagem_antiga,
    $vitorias, $derrotas, $empates
) {
    $caminho_imagem = $imagem_antiga;
    if (isset($imagem['name']) && $imagem['name'] != '') {
        $local = "assets/fotos/";
        $nome_arquivo = $imagem['name'];
        $codigo = strtoupper(substr(md5(date("YmdHis")), 1, 7));
        $caminho_imagem = $local . $codigo . $nome_arquivo;
        move_uploaded_file($imagem['tmp_name'], $caminho_imagem);
    }

    $objLutador = new Lutador();
    
    // Chama o método e armazena o resultado
    $resultado = $objLutador->alterarLutador(
        $id_lutador, $nome, $altura, $id_equipe, $id_modalidade,
        $id_categoria, $id_sexo, $caminho_imagem,
        $vitorias, $derrotas, $empates
    );

    session_start();
    $menu = $this->menu();
    // Incluímos a view aqui para recarregar a página com os dados atualizados ou mostrar o erro.
    include_once 'view/consultar_lutador.php'; 

    if ($resultado === true) {
        $this->mostrarMensagem("Lutador alterado com sucesso!");
    } else {
        // Se o resultado não for 'true', pode ser uma string de erro ou 'false'.
        // Exibimos a mensagem específica se ela existir, senão, uma mensagem genérica.
        $mensagemErro = is_string($resultado) ? $resultado : "Erro ao alterar lutador!";
        $this->mostrarMensagem($mensagemErro);
    }
}

    public function cadastroUsuario($senha, $email) {
        $objUsuario = new Usuario();
        
        
        if ($objUsuario->inserirUsuario($senha, $email)) {
            session_start();
            $this->mostrarMensagem("Usuário cadastrado com sucesso!");
            include_once 'login.php';
           // header("Location: login.php"); // Redireciona para o login
            exit();
        } else {
            session_start();
            $this->mostrarMensagem("Erro ao cadastrar usuário!");
            header("Location: login.php"); // Redireciona para o login
            exit();
        }
    }
    



    public function menu()
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    $email = htmlspecialchars($_SESSION['email'] ?? 'Usuário');
    
    // Variável para verificar se o usuário é o administrador
    $isAdmin = (isset($_SESSION['email']) && $_SESSION['email'] == 'poatan@gmail.com');

    // Inicia a construção do menu
    $menuHtml = '
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand navbar-brand-custom" href="index.php?pagina=principal">SGL</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?pagina=principal">Início</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownLutador" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                             Lutador
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownLutador">
                            <li><a class="dropdown-item" href="index.php?pagina=consultar_lutador"><i class="bi bi-search me-2"></i>Consultar</a></li>
                            <li><a class="dropdown-item" href="index.php?pagina=inserir_lutador"><i class="bi bi-file-earmark-plus me-2"></i>Inserir</a></li>
                        </ul>
                    </li>';

    // ---- LÓGICA DE PERMISSÃO PARA O MENU ----

    // Se for o admin, adiciona o menu de Equipes
    if ($isAdmin) {
        $menuHtml .= '
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownEquipes" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Equipes
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownEquipes">
                            <li><a class="dropdown-item" href="index.php?pagina=consultar_equipe"><i class="bi bi-search me-2"></i>Consultar</a></li>
                            <li><a class="dropdown-item" href="index.php?pagina=inserir_equipe"><i class="bi bi-file-earmark-plus me-2"></i>Inserir</a></li>
                        </ul>
                    </li>';
    }

    // Menu de Confrontos com lógica
    $menuHtml .= '
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownChaves" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Confrontos
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownChaves">
                            <li><a class="dropdown-item" href="index.php?pagina=consultar_chave"><i class="bi bi-search me-2"></i>Consultar</a></li>';
    
    // Se for o admin, adiciona o link para inserir confrontos
    if ($isAdmin) {
        $menuHtml .= '<li><a class="dropdown-item" href="index.php?pagina=inserir_chave"><i class="bi bi-file-earmark-plus me-2"></i>Inserir</a></li>';
    }
    
    // Fecha o dropdown de Confrontos
    $menuHtml .= '      </ul>
                    </li>';

    // Adiciona o menu de Relatórios se for admin (AGORA NO LUGAR CORRETO)
    if ($isAdmin) {
        $menuHtml .= '
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownRelatorios" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Relatórios
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownRelatorios">
                            <li><a class="dropdown-item" href="index.php?pagina=relatorio_lutadores"><i class="bi bi-file-text me-2"></i>Lutadores</a></li>
                        </ul>
                    </li>';
    }
                        
    $menuHtml .= '</ul>';

    // ---- FIM DA LÓGICA DE PERMISSÃO ----

    // Parte final do menu (usuário e sair)
    $menuHtml .= '
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i> ' . $email . '
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownUser">
                            <li><a class="dropdown-item text-danger danger-text fw-bold" href="index.php?pagina=sair"><i class="bi bi-box-arrow-right me-2"></i>Sair</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>';

    return $menuHtml;
}

public function mostrarMensagem($mensagem)
{
    // Estilos CSS para o novo modal com efeito de vidro
    $estilos = "
    <style>
        .modal-content-custom {
            background: rgba(30, 30, 30, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #f0f0f0;
        }
        .modal-header-custom {
            border-bottom: 1px solid rgba(220, 53, 69, 0.4) !important;
            color: #ffffff;
            font-weight: 600;
        }
        .modal-custom-icon {
            font-size: 1.2rem;
            margin-right: 10px;
            color: #dc3545; /* Vermelho */
        }
        .modal-body-custom .alert-custom {
            background-color: rgba(0,0,0,0.2);
            border-left: 4px solid #dc3545;
            padding: 15px;
            color: #f8f9fa;
            font-size: 1.1rem;
        }
        .btn-close-white {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
    </style>
    ";

    // Estrutura HTML do modal com as novas classes
    $html = '
    <div class="modal fade" id="mensagem" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title" id="modalLabel">
                        <i class="bi bi-info-circle-fill modal-custom-icon"></i>
                        Aviso do Sistema
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body modal-body-custom">
                    <div class="alert-custom" role="alert">
                        ' . htmlspecialchars($mensagem) . '
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
    ';

    // Script para exibir o modal
    $script = '
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var myModal = new bootstrap.Modal(document.getElementById("mensagem"));
            myModal.show();
        });
    </script>
    ';
    
    // Imprime tudo na tela
    echo $estilos . $html . $script;
}

public function modal_excluir_ou_substituir_lutador($id_lutador, $nome) {
    $objLutador = new Lutador();
    $confrontosFuturos = $objLutador->getConfrontosFuturos($id_lutador);

    echo '<div class="modal fade" id="excluir_ou_substituir_lutador' . $id_lutador . '" tabindex="-1" aria-hidden="true">';
    echo '    <div class="modal-dialog">';
    echo '        <div class="modal-content">';
    echo '            <div class="modal-header">';
    echo '                <h5 class="modal-title">Excluir Lutador</h5>';
    echo '                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
    echo '            </div>';

    if (empty($confrontosFuturos)) {
        // --- CASO 1: EXCLUSÃO SIMPLES ---
        echo '            <div class="modal-body">';
        echo '                <p>Tem certeza que deseja excluir o lutador <strong>' . htmlspecialchars($nome) . '</strong>?</p>';
        echo '            </div>';
        echo '            <form method="post" action="index.php">';
        echo '                <div class="modal-footer">';
        echo '                    <input type="hidden" name="id_lutador" value="' . $id_lutador . '">';
        echo '                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        echo '                    <button type="submit" name="excluir_lutador" class="btn btn-danger">Excluir</button>';
        echo '                </div>';
        echo '            </form>';
    } else {
        // --- CASO 2: SUBSTITUIÇÃO NECESSÁRIA ---
        if (count($confrontosFuturos) > 1) {
            // --- CASO 2A: MÚLTIPLOS CONFRONTOS ---
            echo '            <div class="modal-body">';
            echo '                <p>O lutador <strong>' . htmlspecialchars($nome) . '</strong> não pode ser excluído diretamente pois está agendado em múltiplos confrontos futuros.</p>';
            echo '                <p class="text-white-50">Por favor, vá para a tela de "Consultar Confrontos" e remova ou substitua este lutador de cada evento antes de tentar excluí-lo novamente.</p>';
            echo '            </div>';
            echo '            <div class="modal-footer">';
            echo '                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Entendi</button>';
            echo '            </div>';
        } else {
            // --- CASO 2B: APENAS UM CONFRONTO ---
            $confronto = $confrontosFuturos[0];
            $lutador = $objLutador->getLutadorById($id_lutador);

            $oponente_id = ($confronto->lutador1_id == $id_lutador) ? $confronto->lutador2_id : $confronto->lutador1_id;
            $substitutos = $objLutador->getLutadoresCompativeis($lutador->id_categoria, $lutador->id_sexo, [$id_lutador, $oponente_id]);

            if (empty($substitutos)) {
                // --- SEM SUBSTITUTOS ---
                echo '            <div class="modal-body">';
                echo '                <p>O lutador <strong>' . htmlspecialchars($nome) . '</strong> não pode ser excluído pois está no confronto contra <strong>' . htmlspecialchars($confronto->oponente) . '</strong> e não há substitutos compatíveis disponíveis.</p>';
                echo '            </div>';
                echo '            <div class="modal-footer">';
                echo '                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
                echo '            </div>';
            } else {
                // --- COM SUBSTITUTOS ---
                echo '            <div class="modal-body">';
                echo '                <p>O lutador <strong>' . htmlspecialchars($nome) . '</strong> tem um confronto futuro contra <strong>' . htmlspecialchars($confronto->oponente) . '</strong>.</p>';
                echo '                <p>Para excluí-lo, você deve escolher um substituto:</p>';
                echo '            </div>';
                echo '            <form method="post" action="index.php">';
                echo '                <div class="modal-body">';
                echo '                    <input type="hidden" name="id_lutador_antigo" value="' . $id_lutador . '">';
                echo '                    <input type="hidden" name="id_chave" value="' . $confronto->id . '">';
                echo '                    <select name="id_lutador_novo" class="form-select" required>';
                echo '                        <option value="" disabled selected>Selecione um substituto</option>';
                foreach ($substitutos as $sub) {
                    echo '                        <option value="' . $sub->id_lutador . '">' . htmlspecialchars($sub->nome) . '</option>';
                }
                echo '                    </select>';
                echo '                </div>';
                echo '                <div class="modal-footer">';
                echo '                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
                echo '                    <button type="submit" name="substituir_e_excluir_lutador" class="btn btn-primary">Substituir e Excluir</button>';
                echo '                </div>';
                echo '            </form>';
            }
        }
    }
    echo '        </div>';
    echo '    </div>';
    echo '</div>';
}


    public function modal_alterar_lutador($lutador)
{
    $objLutador = new Lutador();
    $equipes = $objLutador->listarEquipes();
    $modalidades = $objLutador->listarModalidades();
    $categorias = $objLutador->listarCategorias();
    $sexos = $objLutador->listarSexos();

    // Início do Modal
    echo '
    <div class="modal fade" id="alterar_lutador' . $lutador->id_lutador . '" tabindex="-1" aria-labelledby="modalLabel' . $lutador->id_lutador . '" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title" id="modalLabel' . $lutador->id_lutador . '"><i class="bi bi-pencil-square me-2"></i>Alterar Lutador</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <form method="post" action="index.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id_lutador" value="' . $lutador->id_lutador . '">
                    <input type="hidden" name="imagem_antiga" value="' . $lutador->imagem . '">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control" value="' . htmlspecialchars($lutador->nome) . '" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Altura (m)</label>
                            <input type="text" name="altura" class="form-control" value="' . htmlspecialchars($lutador->altura) . '" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Equipe</label>
                            <select name="id_equipe" class="form-select">';
    foreach ($equipes as $equipe) {
        $selected = ($equipe->id_equipe == $lutador->id_equipe) ? "selected" : "";
        echo '<option value="' . $equipe->id_equipe . '" ' . $selected . '>' . htmlspecialchars($equipe->nome) . '</option>';
    }
    echo '
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Modalidade</label>
                            <select name="id_modalidade" class="form-select">';
    foreach ($modalidades as $modalidade) {
        $selected = ($modalidade->id_modalidade == $lutador->id_modalidade) ? "selected" : "";
        echo '<option value="' . $modalidade->id_modalidade . '" ' . $selected . '>' . htmlspecialchars($modalidade->nome) . '</option>';
    }
    echo '
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Categoria</label>
                            <select name="id_categoria" class="form-select">';
    foreach ($categorias as $categoria) {
        $selected = ($categoria->id_categoria == $lutador->id_categoria) ? "selected" : "";
        echo '<option value="' . $categoria->id_categoria . '" ' . $selected . '>' . htmlspecialchars($categoria->peso) . '</option>';
    }
    echo '
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Sexo</label>
                            <select name="id_sexo" class="form-select">';
    foreach ($sexos as $sexo) {
        $selected = ($sexo->id_sexo == $lutador->id_sexo) ? "selected" : "";
        echo '<option value="' . $sexo->id_sexo . '" ' . $selected . '>' . htmlspecialchars($sexo->tipo) . '</option>';
    }
    echo '
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-2" style="border-color: rgba(220, 53, 69, 0.4);"></div>

                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-trophy-fill"></i> Vitórias</label>
                            <input type="number" name="vitorias" class="form-control" value="' . htmlspecialchars($lutador->vitorias) . '" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-x-octagon-fill"></i> Derrotas</label>
                            <input type="number" name="derrotas" class="form-control" value="' . htmlspecialchars($lutador->derrotas) . '" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-dash-circle-fill"></i> Empates</label>
                            <input type="number" name="empates" class="form-control" value="' . htmlspecialchars($lutador->empates) . '" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label"><i class="bi bi-image"></i> Alterar Foto</label>
                            <input type="file" name="imagem" class="form-control">
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" name="alterar_lutador" class="btn btn-custom-red"><i class="bi bi-check-circle"></i> Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>';
}

    public function consultar_geral($palavra)
    {
        session_start();
    
        // 1. Busca por Lutadores
        $objLutador = new Lutador();
        $_SESSION['resultado_lutadores'] = $objLutador->consultarGeral($palavra);
    
        // 2. Busca por Confrontos
        $objChave = new Chaves();
        $_SESSION['resultado_chaves'] = $objChave->consultarGeralChaves($palavra);
    
        // 3. Define qual aba deve ficar ativa com base nos resultados
        if (!empty($_SESSION['resultado_lutadores'])) {
            $_SESSION['active_tab'] = 'lutadores';
        } elseif (!empty($_SESSION['resultado_chaves'])) {
            $_SESSION['active_tab'] = 'confrontos';
        } else {
            $_SESSION['active_tab'] = 'lutadores'; // Padrão
        }
    
        // 4. Redireciona de volta para a página pública
        header("location: lutadores.php");
        exit();
    }

    public function inserir_equipe($nome_equipe, $senha, $email, $contato, $id_modalidade, $foto)
{
    // Instancia os models que vamos usar para as verificações
    $objUsuario = new Usuario();
    $objEquipe = new Equipe();

    // --- ETAPA 1: VERIFICAÇÕES ---

    // Primeiro, verifica se o e-mail já está cadastrado
    if ($objUsuario->consultarUsuarioPorEmail($email)) {
        session_start();
        $menu = $this->menu();
        include_once 'view/consultar_equipe.php'; // Redireciona de volta para a tela de consulta
        $this->mostrarMensagem("Erro: O e-mail informado já está cadastrado no sistema.");
        return; // Para a execução
    }

    // Segundo, verifica se o nome da equipe já existe
    if ($objEquipe->verificarNomeEquipeExistente($nome_equipe)) {
        session_start();
        $menu = $this->menu();
        include_once 'view/consultar_equipe.php'; // Redireciona de volta para a tela de consulta
        $this->mostrarMensagem("Erro: Já existe uma equipe cadastrada com este nome.");
        return; // Para a execução
    }

    // --- ETAPA 2: UPLOAD E INSERÇÃO (só executa se as verificações passarem) ---

    // Lógica de upload do arquivo
    $local = "assets/fotos/";
    $nome_arquivo = $foto['name'];
    $codigo = strtoupper(substr(md5(date("YmdHis")), 1, 7));
    $caminho_imagem = $local . $codigo . $nome_arquivo;

    if (!move_uploaded_file($foto['tmp_name'], $caminho_imagem)) {
        session_start();
        $menu = $this->menu();
        include_once 'view/consultar_equipe.php';
        $this->mostrarMensagem("Falha ao fazer upload da imagem.");
        return;
    }

    // Insere o usuário, pois já sabemos que o e-mail é único
    $id_usuario = $objUsuario->inserirUsuario($senha, $email);

    if ($id_usuario) {
        // Se o usuário foi criado, insere a equipe
        $resultadoEquipe = $objEquipe->inserirEquipe($id_usuario, $nome_equipe, $contato, $id_modalidade, $caminho_imagem);
        
        session_start();
        $menu = $this->menu();
        include_once 'view/consultar_equipe.php';

        if ($resultadoEquipe) {
            $emailEnviado = $this->enviarEmailCadastroEquipe($email, $nome_equipe, $senha);
            if ($emailEnviado) {
                $this->mostrarMensagem("Equipe inserida com sucesso! Um e-mail com os dados de acesso foi enviado.");
            } else {
                $this->mostrarMensagem("Equipe inserida com sucesso, mas houve uma falha ao enviar o e-mail de confirmação.");
            }
        } else {
            // Este erro é improvável agora, mas é bom manter
            $this->mostrarMensagem("Erro ao inserir os dados da equipe.");
        }
    } else {
        // Falha ao criar o usuário por outro motivo
        session_start();
        $menu = $this->menu();
        include_once 'view/consultar_equipe.php';
        $this->mostrarMensagem("Ocorreu um erro inesperado ao criar o usuário.");
    }
}

         public function consultar_equipe($nome_equipe, $id_usuario, $id_modalidade, $contato, $foto)
    {
        $menu = $this->menu(); // CORREÇÃO: Garante que o menu exista
        $objEquipe = new Equipe();
        $resultado = $objEquipe->consultarEquipe($nome_equipe, $id_usuario, $id_modalidade, $contato, $foto);
        if (empty($resultado)) { $this->mostrarMensagem("Nenhuma equipe encontrada."); }
        include_once 'view/consultar_equipe.php';
    }

    public function excluir_equipe($id_equipe)
    {
        $objEquipe = new Equipe();
        $resultado = $objEquipe->excluirEquipe($id_equipe);
    
        session_start();
        $menu = $this->menu();
        include_once 'view/consultar_equipe.php'; // Recarrega a página de consulta
    
        // --- LÓGICA DE MENSAGEM MELHORADA ---
        if ($resultado === true) {
            // Se o resultado for exatamente 'true', a exclusão foi um sucesso.
            $this->mostrarMensagem("Equipe excluída com sucesso!");
        } else {
            // Caso contrário, o resultado é uma string com a mensagem de erro.
            // Se a mensagem for uma string, exibe ela. Senão, exibe uma mensagem genérica.
            $mensagemErro = is_string($resultado) ? $resultado : "Erro ao excluir equipe!";
            $this->mostrarMensagem($mensagemErro);
        }
    }
    public function alterar_equipe($id_equipe, $contato, $nome_equipe, $email, $senha) {
        $objEquipe = new Equipe();
        $resultado = $objEquipe->alterarEquipe($id_equipe, $contato, $nome_equipe, $email, $senha);
    
        session_start();
        $menu = $this->menu();
        include_once 'view/consultar_equipe.php';
    
        if ($resultado === true) {
            // Se a alteração foi bem-sucedida, verifica se uma nova senha foi passada
            if (!empty($senha)) {
                // Se sim, envia o e-mail de notificação
                $emailEnviado = $this->enviarEmailAlteracaoSenhaAdmin($email, $nome_equipe, $senha);
                if ($emailEnviado) {
                    $this->mostrarMensagem("Equipe alterada com sucesso! Um e-mail com a nova senha temporária foi enviado.");
                } else {
                    $this->mostrarMensagem("Equipe alterada com sucesso, mas houve uma falha ao enviar o e-mail com a nova senha.");
                }
            } else {
                // Se nenhuma senha foi alterada, apenas mostra a mensagem de sucesso
                $this->mostrarMensagem("Equipe alterada com sucesso!");
            }
        } else {
            $mensagemErro = is_string($resultado) ? $resultado : "Erro ao alterar equipe.";
            $this->mostrarMensagem($mensagemErro);
        }
    }
    
        public function modal_excluir_equipe($id_equipe, $nome_equipe)
        {
            echo '<div class="modal fade" id="excluir_equipe' . $id_equipe . '" tabindex="-1" aria-labelledby="modalLabel' . $id_equipe . '" aria-hidden="true">';
            echo '    <div class="modal-dialog">';
            echo '        <div class="modal-content">';
            echo '            <div class="modal-header">';
            echo '                <h5 class="modal-title fs-5" id="modalLabel' . $id_equipe . '">Excluir Equipe</h5>';
            echo '                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
            echo '            </div>';
            echo '            <div class="modal-body">';
            echo '                <p class="text-light">Tem certeza que deseja excluir equipe <strong>' . $nome_equipe . '</strong>?</p>';
            echo '            </div>';
            echo '            <form method="post" action="index.php">';
            echo '                <div class="modal-footer">';
            echo '                    <input type="hidden" name="id_equipe" value="' . $id_equipe . '">';
            echo '                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
            echo '                    <button type="submit" name="excluir_equipe" class="btn btn-danger">Excluir</button>';
            echo '                </div>';
            echo '            </form>';
            echo '        </div>';
            echo '    </div>';
            echo '</div>';
        }

        public function modal_alterar_equipe($id_equipe, $contato, $nome_equipe, $email)
{
    // Adicionados campos de e-mail e senha ao modal
    echo '<div class="modal fade" id="alterar_equipe' . $id_equipe . '" tabindex="-1" aria-labelledby="modalLabelEquipe' . $id_equipe . '" aria-hidden="true">';
    echo '    <div class="modal-dialog modal-lg">'; // Aumentado para modal-lg para melhor layout
    echo '        <div class="modal-content">';
    echo '            <div class="modal-header">';
    echo '                <h5 class="modal-title fs-5" id="modalLabelEquipe' . $id_equipe . '"><i class="bi bi-pencil-square"></i> Alterar Dados da Equipe</h5>';
    echo '                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
    echo '            </div>';
    echo '            <form method="post" action="index.php">';
    echo '                <div class="modal-body">';
    echo '                    <div class="row g-3">';
    echo '                        <div class="col-md-6">';
    echo '                            <label class="form-label" for="nome' . $id_equipe . '">Nome da Equipe</label>';
    echo '                            <input type="text" id="nome' . $id_equipe . '" name="nome" class="form-control" value="' . htmlspecialchars($nome_equipe) . '" required>';
    echo '                        </div>';
    echo '                        <div class="col-md-6">';
    echo '                            <label class="form-label" for="contato' . $id_equipe . '">Contato</label>';
    echo '                            <input type="text" id="contato' . $id_equipe . '" name="contato" class="form-control" value="' . htmlspecialchars($contato) . '" required>';
    echo '                        </div>';
    echo '                        <div class="col-md-6">';
    echo '                            <label class="form-label" for="email' . $id_equipe . '">E-mail de Acesso</label>';
    echo '                            <input type="email" id="email' . $id_equipe . '" name="email" class="form-control" value="' . htmlspecialchars($email) . '" required>';
    echo '                        </div>';
    echo '                        <div class="col-md-6">';
    echo '                            <label class="form-label" for="senha' . $id_equipe . '">Nova Senha</label>';
    echo '                            <input type="password" id="senha' . $id_equipe . '" name="senha" class="form-control" placeholder="Deixe em branco para não alterar">';
    echo '                        </div>';
    echo '                    </div>';
    echo '                </div>';
    echo '                <div class="modal-footer">';
    echo '                    <input type="hidden" name="id_equipe" value="' . $id_equipe . '">';
    echo '                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
    echo '                    <button type="submit" name="alterar_equipe" class="btn btn-primary">Salvar Alterações</button>';
    echo '                </div>';
    echo '            </form>';
    echo '        </div>';
    echo '    </div>';
    echo '</div>';

    // Script de máscara para o campo de contato
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            const contatoInput = document.getElementById("contato' . $id_equipe . '");
            if(contatoInput) {
                contatoInput.addEventListener("input", function(event) {
                    let value = event.target.value.replace(/\D/g, "");
                    value = value.slice(0, 11);
                    if (value.length > 10) { value = value.replace(/^(\d{2})(\d{5})(\d{4})$/, "($1) $2-$3"); } 
                    else if (value.length > 6) { value = value.replace(/^(\d{2})(\d{4})(\d{0,4})$/, "($1) $2-$3"); } 
                    else if (value.length > 2) { value = value.replace(/^(\d{2})(\d*)$/, "($1) $2"); } 
                    else if (value.length > 0) { value = value.replace(/^(\d*)$/, "($1"); }
                    event.target.value = value;
                });
            }
        });
    </script>';
}

       public function inserir_chave($lutador1_id, $lutador2_id, $id_modalidade, $id_categoria, $id_sexo, $data_confronto, $local)
{
    if ($lutador1_id === $lutador2_id) {
        $this->mostrarErroInsercao("Um lutador não pode lutar contra si mesmo.");
        return;
    }

    $objChaves = new Chaves();
    // Agora passamos a data e o local para o Model
    $resultadoInsercao = $objChaves->inserirChave($lutador1_id, $lutador2_id, $id_modalidade, $id_categoria, $data_confronto, $local);

    session_start();
    $menu = $this->menu();
    
    if ($resultadoInsercao === true) {
        $resultado = $objChaves->consultarChaves(); 
        include_once 'view/consultar_chave.php';
        $this->mostrarMensagem("Confronto inserido com sucesso!");
    } else {
        $this->mostrarErroInsercao("Falha ao inserir: " . $resultadoInsercao); 
    }
}


// Crie ou substitua este método auxiliar para evitar código repetido
private function mostrarErroInsercao($mensagem) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $menu = $this->menu();
    $objChaves = new Chaves();
    // Recarrega os dados necessários para o formulário
    $resultadoLutadores = $objChaves->listarLutadores();
    $resultadoModalidade = $objChaves->listarModalidades();
    $resultadoCategoria = $objChaves->listarCategorias();
    $resultadoSexo = $objChaves->listarSexos();
    // Inclui a view de inserção para que o usuário possa corrigir
    include_once 'view/inserir_chave.php';
    $this->mostrarMensagem($mensagem);
}   
public function consultar_chave($nome_lutador) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $menu = $this->menu();
    $objChaves = new Chaves();
    $resultado = $objChaves->consultarChaves($nome_lutador);
    $isAdmin = (isset($_SESSION['email']) && $_SESSION['email'] == 'poatan@gmail.com');

    // Sempre renderiza a view
    include_once 'view/consultar_chave.php';

    // Mostra a mensagem APÓS renderizar a view
    if (empty($resultado) && isset($_POST['consultar_chave'])) {
        $this->mostrarMensagem("Nenhum confronto encontrado.");
    }
}


    public function excluir_chave($id)
    {
        session_start();
        // --- INÍCIO DA VERIFICAÇÃO DE PERMISSÃO ---
        if (!isset($_SESSION['email']) || $_SESSION['email'] != 'poatan@gmail.com') {
            $menu = $this->menu();
            $this->consultar_chave(''); // Recarrega a consulta para exibir a view
            $this->mostrarMensagem("Acesso negado. Você não tem permissão para excluir confrontos.");
            return; // Interrompe a execução do método
        }
        // --- FIM DA VERIFICAÇÃO ---
    
        $objChaves = new Chaves();
    
        // Corrigido para não chamar a exclusão duas vezes
        if ($objChaves->excluirChave($id)) {
            $menu = $this->menu();
            include_once 'view/consultar_chave.php';
            $this->mostrarMensagem("Confronto excluido com sucesso!");
        } else {
            $menu = $this->menu();
            include_once 'view/consultar_chave.php';
            $this->mostrarMensagem("Erro ao excluir confronto!");
        }
    }
  public function modal_excluir_chave($id_chave, $lutador1, $lutador2)
{
    // Prepara os nomes para exibição segura, com um valor padrão caso sejam nulos
    $nome1 = htmlspecialchars($lutador1 ?? 'Lutador indefinido');
    $nome2 = htmlspecialchars($lutador2 ?? 'Lutador indefinido');

    // A ID do modal ('excluir_chave' . $id_chave) deve corresponder ao 'data-bs-target' do botão na tabela
    echo '
    <div class="modal fade" id="excluir_chave' . $id_chave . '" tabindex="-1" aria-labelledby="modalLabel' . $id_chave . '" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel' . $id_chave . '"><i class="bi bi-trash-fill me-2"></i>Confirmar Exclusão</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body text-center">
                    <p class="fs-5">Você tem certeza que deseja excluir permanentemente o confronto entre:</p>
                    <p class="display-6 fw-bold" style="color: #00BFFF;">' . $nome1 . '<br><span class="text-danger fs-3">vs</span><br>' . $nome2 . '</p>
                    <p class="small text-white-50 mt-3">Esta ação não poderá ser desfeita.</p>
                </div>
                
                <form method="post" action="index.php">
                    <div class="modal-footer">
                        <input type="hidden" name="id_chave" value="' . $id_chave . '">
                        
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="excluir_chave_confirmado" class="btn btn-danger">Sim, Excluir Confronto</button>
                    </div>
                </form>

            </div>
        </div>
    </div>';
}
public function registrar_resultado($id_chave, $vencedor_id, $resultado) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['email']) || $_SESSION['email'] != 'poatan@gmail.com') {
        $this->consultar_chave('');
        $this->mostrarMensagem("Acesso negado.");
        return;
    }
    
    // Se o resultado for Empate, o vencedor DEVE ser nulo.
    if ($resultado === 'Empate') {
        $vencedor_id = null;
    }

    // Se não for empate, o vencedor é obrigatório.
    if ($resultado !== 'Empate' && empty($vencedor_id)) {
        $this->consultar_chave('');
        $this->mostrarMensagem("Erro: Para este resultado, é obrigatório selecionar um vencedor.");
        return;
    }
    
    $objChaves = new Chaves();
    if ($objChaves->registrarResultado($id_chave, $vencedor_id, $resultado)) {
        $this->consultar_chave(''); 
        $this->mostrarMensagem("Resultado registrado com sucesso!");
    } else {
        $this->consultar_chave('');
        $this->mostrarMensagem("Erro ao registrar o resultado.");
    }
}

public function modal_registrar_resultado($confronto) {
    // Adicionei um ID único aos selects para o JavaScript funcionar
    echo '
    <div class="modal fade" id="registrarResultadoModal' . $confronto->id . '" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="post" action="index.php">
            <div class="modal-header">
              <h5 class="modal-title"><i class="bi bi-trophy-fill"></i> Registrar Resultado</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <p>Defina o resultado para o confronto:</p>
              <p class="fs-5"><strong>' . htmlspecialchars($confronto->lutador1) . '</strong> vs <strong>' . htmlspecialchars($confronto->lutador2) . '</strong></p>
              <input type="hidden" name="id_chave" value="' . $confronto->id . '">

              <div class="mb-3">
                <label class="form-label">Vencedor</label>
                <select name="vencedor_id" id="vencedorSelect' . $confronto->id . '" class="form-select" required>
                  <option value="" disabled selected>Selecione o vencedor</option>
                  <option value="' . $confronto->lutador1_id . '">' . htmlspecialchars($confronto->lutador1) . '</option>
                  <option value="' . $confronto->lutador2_id . '">' . htmlspecialchars($confronto->lutador2) . '</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Método da Vitória</label>
                <select name="resultado" id="resultadoSelect' . $confronto->id . '" class="form-select" required>
                    <option value="" disabled selected>Selecione o resultado</option>
                    <option value="Nocaute">Nocaute (KO)</option>
                    <option value="Nocaute Técnico">Nocaute Técnico (TKO)</option>
                    <option value="Finalização">Finalização</option>
                    <option value="Decisão Unânime">Decisão Unânime</option>
                    <option value="Decisão Dividida">Decisão Dividida</option>
                    <option value="Decisão Majoritária">Decisão Majoritária</option>
                    <option value="Empate">Empate</option>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" name="registrar_resultado" class="btn btn-primary">Salvar Resultado</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    
    <script>
    // Este script agora é adicionado junto com o modal
    document.addEventListener("DOMContentLoaded", function() {
        const resultadoSelect = document.getElementById("resultadoSelect' . $confronto->id . '");
        const vencedorSelect = document.getElementById("vencedorSelect' . $confronto->id . '");

        if (resultadoSelect && vencedorSelect) {
            resultadoSelect.addEventListener("change", function() {
                if (this.value === "Empate") {
                    vencedorSelect.value = ""; // Limpa a seleção
                    vencedorSelect.required = false; // Não é mais obrigatório
                    vencedorSelect.disabled = true; // Desabilita o campo
                } else {
                    vencedorSelect.required = true;
                    vencedorSelect.disabled = false;
                }
            });
        }
    });
    </script>';
}

public function alterar_chave($id, $lutador1_id, $lutador2_id, $id_modalidade, $id_categoria, $data_confronto, $local) {
    session_start();
    
    if (!isset($_SESSION['email']) || $_SESSION['email'] != 'poatan@gmail.com') {
        $this->consultar_chave('');
        $this->mostrarMensagem("Acesso negado. Você não tem permissão para alterar confrontos.");
        return;
    }

    // Impede que um lutador lute contra si mesmo
    if ($lutador1_id === $lutador2_id) {
        $this->consultar_chave('');
        $this->mostrarMensagem("Erro: Um lutador não pode lutar contra si mesmo.");
        return;
    }

    $objChaves = new Chaves();
    $resultado = $objChaves->alterarChave($id, $lutador1_id, $lutador2_id, $id_modalidade, $id_categoria, $data_confronto, $local);

    // Carrega a view de consulta para exibir o resultado
    $this->consultar_chave('');

    // Verifica o resultado: se for 'true', sucesso. Se for uma string, é uma mensagem de erro.
    if ($resultado === true) {
        $this->mostrarMensagem("Confronto alterado com sucesso!");
    } else {
        // Exibe a mensagem de erro específica retornada pelo Model
        $this->mostrarMensagem("Falha ao alterar: " . $resultado);
    }
}

    // Em: lutas/controller/Controller.class.php

public function modal_alterar_chave($id, $lutador1_id, $lutador2_id, $id_modalidade, $id_categoria, $data_confronto, $local) {
    // Para buscar as listas, instancie a classe que tem esses métodos
    $objChaves = new Chaves();

    // Busca as listas para preencher os selects
    $lutadores = $objChaves->listarLutadores();
    $modalidades = $objChaves->listarModalidades();
    $categorias = $objChaves->listarCategorias();

    echo '
    <div class="modal fade" id="alterar_chave' . $id . '" tabindex="-1" aria-labelledby="modalLabelAlterarChave' . $id . '" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" action="index.php">
            <div class="modal-header">
              <h5 class="modal-title" id="modalLabelAlterarChave' . $id . '">Alterar Confronto</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="id" value="' . $id . '">

              <div class="mb-3">
                <label for="lutador1_id' . $id . '" class="form-label">Lutador 1</label>
                <select class="form-select" id="lutador1_id' . $id . '" name="lutador1_id" required>';
                foreach ($lutadores as $lut) {
                    $selected = ($lut->id_lutador == $lutador1_id) ? 'selected' : '';
                    echo '<option value="' . $lut->id_lutador . '" ' . $selected . '>' . htmlspecialchars($lut->nome) . '</option>';
                }
    echo '      </select>
              </div>

              <div class="mb-3">
                <label for="lutador2_id' . $id . '" class="form-label">Lutador 2</label>
                <select class="form-select" id="lutador2_id' . $id . '" name="lutador2_id" required>';
                foreach ($lutadores as $lut) {
                    $selected = ($lut->id_lutador == $lutador2_id) ? 'selected' : '';
                    echo '<option value="' . $lut->id_lutador . '" ' . $selected . '>' . htmlspecialchars($lut->nome) . '</option>';
                }
    echo '      </select>
              </div>

              <div class="mb-3">
                <label for="id_modalidade' . $id . '" class="form-label">Modalidade</label>
                <select class="form-select" id="id_modalidade' . $id . '" name="id_modalidade" required>';
                foreach ($modalidades as $mod) {
                    $selected = ($mod->id_modalidade == $id_modalidade) ? 'selected' : '';
                    echo '<option value="' . $mod->id_modalidade . '" ' . $selected . '>' . htmlspecialchars($mod->nome) . '</option>';
                }
    echo '      </select>
              </div>

              <div class="mb-3">
                <label for="id_categoria' . $id . '" class="form-label">Categoria</label>
                <select class="form-select" id="id_categoria' . $id . '" name="id_categoria" required>';
                foreach ($categorias as $cat) {
                    $selected = ($cat->id_categoria == $id_categoria) ? 'selected' : '';
                    echo '<option value="' . $cat->id_categoria . '" ' . $selected . '>' . htmlspecialchars($cat->peso) . '</option>';
                }
    echo '      </select>
              </div>

              <div class="mb-3">
                <label for="data_confronto' . $id . '" class="form-label">Data e Hora</label>
                <input type="datetime-local" class="form-control" id="data_confronto' . $id . '" name="data_confronto" value="' . htmlspecialchars($data_confronto) . '">
              </div>

              <div class="mb-3">
                <label for="local' . $id . '" class="form-label">Local</label>
                <input type="text" class="form-control" id="local' . $id . '" name="local" value="' . htmlspecialchars($local) . '">
              </div>

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
              <button type="submit" name="alterar_chave" class="btn btn-primary">Salvar Alterações</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    ';
}

public function consultar_geral_chaves($palavra)
{
    $objChave = new Chaves(); // Usa a classe Chaves
    $resultado = $objChave->consultarGeralChaves($palavra); // Usa a nova função

    session_start();
    $_SESSION['resultado_chaves'] = $resultado; // Salva em uma sessão separada
    header("location: confrontos.php"); // Redireciona para a nova página pública
    exit();
}
public function solicitar_nova_senha($email) {
    $objUsuario = new Usuario();
    $usuario = $objUsuario->consultarUsuarioPorEmail($email);

    if ($usuario) {
        // Gera uma senha aleatória simples
        $novaSenha = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 8);
        
        // Atualiza a senha no banco de dados e força a troca no próximo login
        if ($objUsuario->resetarSenha($usuario->id_usuario, $novaSenha)) {
            // Envia o e-mail com a nova senha
            $this->enviarEmailNovaSenha($email, $novaSenha);
        }
    }
    
    // Mostra uma mensagem genérica por segurança
    include_once 'login.php';
    $this->mostrarMensagem("Se seu e-mail estiver em nosso sistema, uma nova senha foi enviada para você.");
}

public function enviarEmailNovaSenha($email, $novaSenha) {
    $mail = new PHPMailer(true);
    try {
        // Configurações do Servidor SMTP (use as suas)
        $mail->isSMTP();
        $mail->Host       = 'h63.servidorhh.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sgl@tds104-senac.online'; // SEU E-MAIL
        $mail->Password   = 'Sgl!@#$1234';    // SUA SENHA DE APP
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remetente e Destinatário
        $mail->setFrom('sgl@tds104-senac.online', 'Sistema de Lutas SGL');
        $mail->addAddress($email);

        // Conteúdo do E-mail
        $mail->isHTML(true);
        $mail->Subject = 'Sua Nova Senha de Acesso - Sistema SGL';
        $mail->Body    = "
            <p>Olá,</p>
            <p>Sua senha foi redefinida. Use a senha temporária abaixo para acessar o sistema:</p>
            <h3 style='text-align:center; letter-spacing: 2px; background-color: #f0f0f0; padding: 10px;'>$novaSenha</h3>
            <p>Por segurança, você será solicitado a criar uma nova senha pessoal após o login.</p>
            <p>Atenciosamente,<br>Equipe do Sistema SGL</p>";
        
        $mail->send();
    } catch (Exception $e) {
        error_log("Erro ao enviar e-mail de nova senha: {$mail->ErrorInfo}");
    }
}
public function getAvatar($nome, $imagem)
    {
        if (!empty($imagem) && file_exists($imagem)) {
            // CORREÇÃO: Adicionada a classe 'profile-pic' para padronizar o tamanho da imagem.
            return '<img src="' . htmlspecialchars($imagem) . '" 
                         alt="Foto de ' . htmlspecialchars($nome) . '" 
                         class="profile-pic zoomable-image" 
                         data-name="' . htmlspecialchars($nome) . '">';
        } else {
            $palavras = explode(' ', trim($nome));
            $iniciais = '';
            if (count($palavras) >= 2) {
                $iniciais = strtoupper(substr($palavras[0], 0, 1) . substr(end($palavras), 0, 1));
            } elseif (count($palavras) > 0 && strlen($palavras[0]) > 0) {
                $iniciais = strtoupper(substr($palavras[0], 0, 1));
            }
            $cor = '343a40';
            return '<div class="avatar-placeholder" style="background-color: #' . $cor . ';"><span>' . $iniciais . '</span></div>';
        }
    }   
public function verificar_disponibilidade_lutador() {
    header('Content-Type: application/json; charset=utf-8');
    $id_lutador = $_POST['id_lutador'] ?? 0;

    if (empty($id_lutador)) {
        echo json_encode(['aviso' => '']);
        return;
    }

    $objChaves = new Chaves();
    $ultima_luta = $objChaves->getUltimaLuta($id_lutador);

    if ($ultima_luta) {
        $data_ultima_luta = new DateTime($ultima_luta->data_confronto);
        $agora = new DateTime();
        $dias_desde_luta = $agora->diff($data_ultima_luta)->days;

        $resultado_luta = $ultima_luta->resultado ?? '';
        $prazo_minimo = 15; 

        if (strpos(strtolower($resultado_luta), 'nocaute') !== false && $ultima_luta->vencedor_id != $id_lutador) {
            $prazo_minimo = 60;
        }

        if ($dias_desde_luta < $prazo_minimo) {
            $dias_restantes = $prazo_minimo - $dias_desde_luta;

            // Lógica da mensagem corrigida
            $texto_resultado = '';
            if (!empty($ultima_luta->resultado)) {
                if ($ultima_luta->resultado === 'Empate') {
                    $texto_resultado = "e a luta terminou em empate";
                } elseif (!empty($ultima_luta->vencedor_id)) {
                    $status = ($ultima_luta->vencedor_id == $id_lutador) ? "ele foi o vencedor" : "ele foi o perdedor";
                    $texto_resultado = "o resultado foi '" . htmlspecialchars($ultima_luta->resultado) . "' e " . $status;
                }
            } else {
                $texto_resultado = "a última luta ainda não teve o resultado registrado";
            }
            
            $mensagem = "Este lutador competiu há $dias_desde_luta dia(s), $texto_resultado. Recomenda-se um descanso de mais $dias_restantes dia(s). Deseja continuar?";
            
            echo json_encode(['aviso' => $mensagem]);
            return;
        }
    }
    

    echo json_encode(['aviso' => '']);
}
public function relatorio_lutadores()
{
    $menu = $this->menu();
    $objLutador = new Lutador();
    $relatorio = $objLutador->gerarRelatorioLutadores();
    include_once 'view/relatorio_lutadores.php';
}

public function detalhes_lutador($id_lutador)
{
    $menu = $this->menu();
    $objLutador = new Lutador();
    $lutador = $objLutador->getLutadorById($id_lutador);
    $historico = $objLutador->getHistoricoLutador($id_lutador);
    include_once 'view/detalhes_lutador.php';
}
public function enviarEmailAlteracaoSenhaAdmin($email, $nome_equipe, $novaSenha) {
    $mail = new PHPMailer(true);
    try {
       
        // Configurações do Servidor SMTP (use as suas)
        $mail->isSMTP();
        $mail->Host       = 'h63.servidorhh.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sgl@tds104-senac.online';
        $mail->Password   = 'Sgl!@#$1234';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remetente e Destinatário
        $mail->setFrom('sgl@tds104-senac.online', 'Sistema de Lutas SGL');
        $mail->addAddress($email, $nome_equipe);

        // Conteúdo do E-mail
        $mail->isHTML(true);
        $mail->Subject = 'Sua senha foi alterada por um administrador - Sistema SGL';
        $mail->Body    = "
            <p>Ol&aacute;, equipe " . htmlspecialchars($nome_equipe) . ".</p>
            <p>Sua senha de acesso foi redefinida por um administrador do sistema. Use a senha tempor&aacute;ria abaixo para acessar:</p>
            <h3 style='text-align:center; letter-spacing: 2px; background-color: #f0f0f0; padding: 10px;'>$novaSenha</h3>
            <p><b>Importante:</b> Por seguran&ccedil;a, voc&ecirc; ser&aacute; obrigado a criar uma nova senha pessoal no seu pr&oacute;ximo login.</p>
            <p>Atenciosamente,<br>Equipe do Sistema SGL</p>";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Erro ao enviar e-mail de alteração de senha pelo admin: {$mail->ErrorInfo}");
        return false;
    }
}

}