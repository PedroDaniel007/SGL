<?php
// Inclui as classes necessárias COM O CAMINHO CORRETO
// A classe Lutador NÃO é declarada aqui, pois o autoload já cuida disso.
include_once "model/Conexao.class.php";
include_once "model/Equipe.class.php";

// Objeto para buscar as listas para os selects
$objLutador = new Lutador();
$resultadoEquipes = $objLutador->listarEquipes();
$resultadoModalidade = $objLutador->listarModalidades();
$resultadoCategoria = $objLutador->listarCategorias();
$resultadoSexo = $objLutador->listarSexos();

// --- LÓGICA DE VERIFICAÇÃO DE PERMISSÃO ---
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$isAdmin = (isset($_SESSION['email']) && $_SESSION['email'] == 'poatan@gmail.com');
$id_equipe_logada = null;
$nome_equipe_logada = null;

if (!$isAdmin && isset($_SESSION['id_equipe'])) {
    $id_equipe_logada = $_SESSION['id_equipe'];
    $objEquipe = new Equipe();
    $equipe_logada = $objEquipe->getEquipeById($id_equipe_logada);
    if ($equipe_logada) {
        $nome_equipe_logada = $equipe_logada->nome;
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Bebas+Neue&display=swap" rel="stylesheet">

    <title>Cadastro de Lutador</title>

    <style>
        /* --- ESTILOS --- */
        body { background-color: #101010; color: white; font-family: 'Poppins', sans-serif; }
        .navbar-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid rgba(220, 53, 69, 0.3); padding: 0.5rem 2rem; position: relative; z-index: 1000; }
        .navbar-brand-custom { font-family: 'Bebas Neue', sans-serif; font-size: 2.5rem; color: #fff !important; letter-spacing: 2px; text-shadow: 0 0 8px rgba(220, 53, 69, 0.6); transition: all 0.3s ease; }
        .navbar-brand-custom:hover { color: #dc3545 !important; text-shadow: 0 0 15px rgba(220, 53, 69, 0.9); }
        .nav-link { color: #a0a0a0 !important; font-weight: 600; text-transform: uppercase; margin: 0 10px; position: relative; transition: color 0.3s ease; padding-bottom: 8px; }
        .nav-link::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 0; height: 3px; background-color: #dc3545; transition: width 0.3s ease; }
        .nav-link:hover, .nav-link.active { color: #ffffff !important; }
        .nav-link:hover::after, .nav-link.active::after { width: 60%; }
        .dropdown-menu { background: rgba(25, 25, 25, 0.9); backdrop-filter: blur(5px); border: 1px solid rgba(220, 53, 69, 0.3); border-radius: 0.5rem; padding: 0.5rem 0; z-index: 9999 !important; }
        .dropdown-item { color: #a0a0a0 !important; font-weight: 600; transition: all 0.2s ease; padding: 0.5rem 1.5rem; }
        .dropdown-item:hover { background-color: rgba(220, 53, 69, 0.3); color: #ffffff !important; }
        .card-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(220, 53, 69, 0.2); box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); }
        h2 { font-weight: 600; color: #ffffff !important; text-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
        .form-label { font-weight: 400; color: #c0c0c0; }
        .form-control, .form-select { background-color: rgba(0, 0, 0, 0.3); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; padding: 0.75rem 1rem; transition: all 0.3s ease; }
        .form-control::placeholder { color: #888; }
        .form-control:focus, .form-select:focus { background-color: rgba(0, 0, 0, 0.2); color: #ffffff; border-color: #dc3545; box-shadow: 0 0 15px rgba(220, 53, 69, 0.5); }
        .form-select option { background: #212529; color: #f0f0f0; }
        .form-select { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23cccccc' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"); }
        .form-control[readonly], .form-control:disabled { background-color: rgba(0, 0, 0, 0.5) !important; color: #ffffff !important; border-color: rgba(255, 255, 255, 0.3) !important; opacity: 0.8; }
        .btn { border-radius: 8px; font-weight: 600; padding: 10px 25px; text-transform: uppercase; transition: all 0.3s ease; }
        .btn-custom-red { background: #dc3545; color: white; border: 1px solid #dc3545; }
        .btn-custom-red:hover { background: #c82333; border-color: #c82333; box-shadow: 0 0 15px rgba(220, 53, 69, 0.6); transform: translateY(-2px); }
        .btn-secondary-custom { background-color: transparent; color: #aaa; border: 1px solid #aaa; }
        .btn-secondary-custom:hover { background-color: rgba(255, 255, 255, 0.1); color: white; border-color: white; }
    </style>
</head>
<body>
    <?php print $menu; ?>
    <div class="container my-5">
        <div class="card card-custom">
            <h2 class="text-center mb-4"><i class="bi bi-person-plus-fill"></i> Cadastro de Lutador</h2>
            <form method="post" action="index.php" enctype="multipart/form-data">
                <div class="row g-4">
                    
                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-person"></i> Nome</label>
                        <input type="text" name="nome_lutador" required class="form-control" placeholder="Nome completo">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-rulers"></i> Altura (m)</label>
                        <input type="text" name="altura" class="form-control" id="altura" maxlength="4" placeholder="Ex: 1.75" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-gender-ambiguous"></i> Sexo</label>
                        <select class="form-select" name="id_sexo" required>
                            <option value="" disabled selected>Selecione</option>
                            <?php foreach ($resultadoSexo as $valor): ?>
                                <option value="<?= htmlspecialchars($valor->id_sexo) ?>"><?= htmlspecialchars($valor->tipo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-people"></i> Equipe</label>
                        <?php if ($isAdmin): ?>
                            <select class="form-select" name="id_equipe" required>
                                <option value="" disabled selected>Selecione</option>
                                <?php foreach ($resultadoEquipes as $valor): ?>
                                    <option value="<?= htmlspecialchars($valor->id_equipe) ?>"><?= htmlspecialchars($valor->nome) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="hidden" name="id_equipe" value="<?= htmlspecialchars($id_equipe_logada) ?>">
                            <input type="text" class="form-control" value="<?= htmlspecialchars($nome_equipe_logada) ?>" readonly disabled>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-trophy"></i> Modalidade</label>
                        <select class="form-select" name="id_modalidade" required>
                            <option value="" disabled selected>Selecione</option>
                            <?php foreach ($resultadoModalidade as $valor): ?>
                                <option value="<?= htmlspecialchars($valor->id_modalidade) ?>"><?= htmlspecialchars($valor->nome) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-box"></i> Categoria (Peso)</label>
                        <select class="form-select" name="id_categoria" required>
                            <option value="" disabled selected>Selecione</option>
                            <?php foreach ($resultadoCategoria as $categoria): ?>
                                <option value="<?= htmlspecialchars($categoria->id_categoria) ?>"><?= htmlspecialchars($categoria->peso) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-trophy-fill"></i> Vitórias</label>
                        <input type="number" name="vitorias" class="form-control" placeholder="0" value="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-x-octagon-fill"></i> Derrotas</label>
                        <input type="number" name="derrotas" class="form-control" placeholder="0" value="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="bi bi-dash-circle-fill"></i> Empates</label>
                        <input type="number" name="empates" class="form-control" placeholder="0" value="0" required>
                    </div>
                    
                    <div class="col-md-12">
                        <label for="imagem" class="form-label"><i class="bi bi-image-fill"></i> Foto do Lutador</label>
                        <input class="form-control" type="file" name="imagem" id="imagem" >
                    </div>
                
                    <div class="col-12 text-center mt-4">
                        <button type="reset" class="btn btn-secondary-custom me-2"><i class="bi bi-x-circle"></i> Cancelar</button>
                        <button type="submit" name="inserir_lutador" class="btn btn-custom-red"><i class="bi bi-check-circle"></i> Salvar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Script para formatar o campo de altura
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("altura").addEventListener("input", function(event) {
        let value = event.target.value.replace(/\D/g, ""); // Remove não numéricos
        if (value.length >= 2) {
            value = value.replace(/^(\d)(\d{1,2})/, '$1.$2');
        }
        event.target.value = value.substring(0, 4);
    });
});
</script>

</html>