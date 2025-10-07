<?php
session_start();
error_reporting(~E_ALL & ~E_NOTICE & ~E_WARNING);

require_once 'controller/Controller.class.php';
$objController = new Controller(); 

$active_tab = $_SESSION['active_tab'] ?? 'hoje';

$resultado_lutadores = $_SESSION['resultado_lutadores'] ?? null;
$resultado_chaves = $_SESSION['resultado_chaves'] ?? null;

unset($_SESSION['resultado_lutadores'], $_SESSION['resultado_chaves'], $_SESSION['active_tab']);

require_once 'model/Chaves.class.php';
$objChaves = new Chaves();
$confrontosDoDia = $objChaves->consultarConfrontosDoDia();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Portal SGL - Lutadores e Confrontos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Bebas+Neue&display=swap" rel="stylesheet" />
    <style>
        body { background-color: #101010; color: white; font-family: 'Poppins', sans-serif; }
        .navbar-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(220, 53, 69, 0.3); padding: 0.5rem 2rem; }
        .navbar-brand-custom { font-family: 'Bebas Neue', cursive; font-size: 2.5rem; color: #fff !important; text-shadow: 0 0 8px rgba(220, 53, 69, 0.6); }
        .btn-custom-red { background: #dc3545; color: white; border: none; font-weight: 600; padding: 10px 25px; text-transform: uppercase; border-radius: 8px; transition: all 0.3s ease; }
        .btn-custom-red:hover { background: #c82333; transform: translateY(-2px); }
        .card-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(220, 53, 69, 0.2); }
        h2 { font-weight: 600; color: #fff !important; text-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
        .form-control { background-color: rgba(0, 0, 0, 0.3); color: #fff; border: 1px solid rgba(255, 255, 255, 0.2); }
        .form-control:focus { background-color: rgba(0, 0, 0, 0.2); color: #fff; border-color: #dc3545; box-shadow: 0 0 15px rgba(220, 53, 69, 0.5); }
        .table-custom { background-color: transparent; border-radius: 10px; color: #f0f0f0; border-collapse: separate; border-spacing: 0 1rem; }
        .table-custom thead { display: none; }
        .table-custom tbody tr { background-color: rgba(30, 30, 30, 0.8); border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.3); }
        .table-custom td { border: none; vertical-align: middle; padding: 1rem 1.5rem; }
        .table-custom td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        .table-custom td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
        .nav-pills .nav-link { color: #a0a0a0; font-weight: 600; text-transform: uppercase; }
        .nav-pills .nav-link.active { background-color: #dc3545; color: white; }
        .alert-info { background: rgba(13, 202, 240, 0.1); border-left: 5px solid #0dcaf0; color: #0dcaf0; text-align: center; font-size: 1.1rem; }
        
        .fighter-info-cell { display: flex; align-items: center; }
        .fighter-info-cell img, .fighter-cell img, .avatar-placeholder { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.2); }
        .fighter-info-cell .details { margin-left: 15px; }
        .fighter-info-cell .details strong { font-size: 1.1rem; display: block; }
        .fighter-info-cell .details small { color: #a0a0a0; }
        
        .fighter-cell { display: flex; align-items: center; justify-content: flex-start; }
        .fighter-cell.fighter-2 { justify-content: flex-end; text-align: right; }
        .fighter-cell strong { font-size: 1.1rem; }
        .vs-cell { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; color: #dc3545; text-align: center; }
        .avatar-placeholder { display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.2rem; }
        .avatar-placeholder span { line-height: 1; }
        .winner { color: #198754; font-weight: bold; }
        .text-warning { color: #ffc107 !important; }
        .no-fights-message { background: rgba(220, 53, 69, 0.1); border-left: 5px solid #dc3545; padding: 20px; font-size: 1.2rem; text-align: center; }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand navbar-brand-custom" href="lutadores.php">SGL</a>
            <a href="login.php" class="btn btn-custom-red">Entrar</a>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="card card-custom">
            <h2 class="text-center mb-4">Portal Público de Lutas</h2>
            <form action="index.php" method="post">
                <div class="row g-3">
                    <div class="col-md-9">
                        <input type="text" name="palavra" class="form-control" placeholder="Busque por lutadores, confrontos, equipes, locais..." />
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" name="consultar_geral" class="btn btn-custom-red">
                            <i class="bi bi-search"></i> Consultar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container mt-4">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?php if($active_tab == 'hoje') echo 'active'; ?>" data-bs-toggle="pill" data-bs-target="#pills-hoje" type="button">Confrontos do Dia</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?php if($active_tab == 'lutadores') echo 'active'; ?>" data-bs-toggle="pill" data-bs-target="#pills-lutadores" type="button">Buscar Lutadores</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?php if($active_tab == 'confrontos') echo 'active'; ?>" data-bs-toggle="pill" data-bs-target="#pills-confrontos" type="button">Buscar Confrontos</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade <?php if($active_tab == 'hoje') echo 'show active'; ?>" id="pills-hoje" role="tabpanel">
                <?php if (!empty($confrontosDoDia)): ?>
                    <table class="table table-dark table-custom">
                        <tbody>
                            <?php foreach ($confrontosDoDia as $confronto): ?>
                                <tr>
                                    <td>
                                        <div class="fighter-cell">
                                            <?php echo $objController->getAvatar($confronto->lutador1, $confronto->imagem1); ?>
                                            <strong class="ms-3 <?= ($confronto->vencedor_id == $confronto->lutador1_id && $confronto->resultado != 'Empate') ? 'winner' : '' ?>">
                                                <?= htmlspecialchars($confronto->lutador1) ?>
                                                <?php if ($confronto->vencedor_id == $confronto->lutador1_id && $confronto->resultado != 'Empate'): ?>
                                                    <i class="bi bi-trophy-fill text-warning"></i> <small class="text-white-50">(<?= htmlspecialchars($confronto->resultado) ?>)</small>
                                                <?php endif; ?>
                                            </strong>
                                        </div>
                                    </td>
                                    <td class="vs-cell">VS</td>
                                    <td>
                                        <div class="fighter-cell fighter-2">
                                            <strong class="me-3 <?= ($confronto->vencedor_id == $confronto->lutador2_id && $confronto->resultado != 'Empate') ? 'winner' : '' ?>">
                                                <?php if ($confronto->vencedor_id == $confronto->lutador2_id && $confronto->resultado != 'Empate'): ?>
                                                    <small class="text-white-50">(<?= htmlspecialchars($confronto->resultado) ?>)</small> <i class="bi bi-trophy-fill text-warning"></i>
                                                <?php endif; ?>
                                                <?= htmlspecialchars($confronto->lutador2) ?>
                                            </strong>
                                            <?php echo $objController->getAvatar($confronto->lutador2, $confronto->imagem2); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div><i class="bi bi-clock"></i> <?= htmlspecialchars(date('H:i', strtotime($confronto->data_confronto))) ?></div>
                                        <small class="text-white-50"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($confronto->local) ?></small>
                                    </td>
                                    <td class="text-center">
                                         <span class="badge bg-secondary"><?= htmlspecialchars($confronto->modalidade) ?> / <?= htmlspecialchars($confronto->categoria) ?></span>
                                         <?php if ($confronto->resultado == 'Empate'): ?>
                                            <br><span class="badge bg-warning text-dark mt-1">Empate</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="card card-custom"><div class="no-fights-message"><p class="mb-0"><i class="bi bi-info-circle-fill me-2"></i>Nenhum confronto agendado para hoje.</p></div></div>
                <?php endif; ?>
            </div>
            
            <div class="tab-pane fade <?php if($active_tab == 'lutadores') echo 'show active'; ?>" id="pills-lutadores" role="tabpanel">
                 <?php if ($resultado_lutadores !== null): ?>
                    <?php if (empty($resultado_lutadores)): ?>
                        <div class="alert alert-info">Nenhum lutador encontrado.</div>
                    <?php else: ?>
                        <table class="table table-custom table-dark shadow">
                            <tbody>
                            <?php foreach ($resultado_lutadores as $valor): ?>
                                <tr>
                                    <td>
                                        <div class="fighter-info-cell">
                                            <?php echo $objController->getAvatar($valor->nome, $valor->imagem); ?>
                                            <div class="details">
                                                <strong><?= htmlspecialchars($valor->nome) ?></strong>
                                                <small><i class="bi bi-shield-fill"></i> <?= htmlspecialchars($valor->equipe) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($valor->sexo) ?> / <?= htmlspecialchars($valor->peso) ?></span><br>
                                        <small class="text-white-50">Modalidade: <?= htmlspecialchars($valor->modalidade) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success p-2"><?= $valor->vitorias ?> V</span>
                                        <span class="badge bg-danger p-2"><?= $valor->derrotas ?> D</span>
                                        <span class="badge bg-warning text-dark p-2"><?= $valor->empates ?> E</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-info">Faça uma busca para ver a lista de lutadores.</div>
                <?php endif; ?>
            </div>

            <div class="tab-pane fade <?php if($active_tab == 'confrontos') echo 'show active'; ?>" id="pills-confrontos" role="tabpanel">
                <?php if ($resultado_chaves !== null): ?>
                    <?php if (empty($resultado_chaves)): ?>
                        <div class="alert alert-info">Nenhum confronto encontrado.</div>
                    <?php else: ?>
                        <table class="table table-custom table-dark shadow">
                            <tbody>
                            <?php foreach ($resultado_chaves as $valor): ?>
                                <tr>
                                    <td>
                                        <div class="fighter-cell">
                                            <?php echo $objController->getAvatar($valor->lutador1, $valor->imagem1); ?>
                                            <strong class="ms-3 <?= ($valor->vencedor_id == $valor->lutador1_id && $valor->resultado != 'Empate') ? 'winner' : '' ?>">
                                                <?= htmlspecialchars($valor->lutador1) ?>
                                                <?php if ($valor->vencedor_id == $valor->lutador1_id && $valor->resultado != 'Empate'): ?>
                                                    <i class="bi bi-trophy-fill text-warning"></i> <small class="text-white-50">(<?= htmlspecialchars($valor->resultado) ?>)</small>
                                                <?php endif; ?>
                                            </strong>
                                        </div>
                                    </td>
                                    <td class="vs-cell">VS</td>
                                    <td>
                                        <div class="fighter-cell fighter-2">
                                            <strong class="me-3 <?= ($valor->vencedor_id == $valor->lutador2_id && $valor->resultado != 'Empate') ? 'winner' : '' ?>">
                                                 <?php if ($valor->vencedor_id == $valor->lutador2_id && $valor->resultado != 'Empate'): ?>
                                                    <small class="text-white-50">(<?= htmlspecialchars($valor->resultado) ?>)</small> <i class="bi bi-trophy-fill text-warning"></i>
                                                <?php endif; ?>
                                                <?= htmlspecialchars($valor->lutador2) ?>
                                            </strong>
                                            <?php echo $objController->getAvatar($valor->lutador2, $valor->imagem2); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div><i class="bi bi-calendar-event"></i> <?= htmlspecialchars(date('d/m/Y H:i', strtotime($valor->data_confronto))) ?></div>
                                        <small class="text-white-50"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($valor->local) ?></small><br>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($valor->modalidade) ?> / <?= htmlspecialchars($valor->categoria) ?></span>
                                        <?php if ($valor->resultado == 'Empate'): ?>
                                            <br><span class="badge bg-warning text-dark mt-1">Empate</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                <?php else: ?>
                     <div class="alert alert-info">Faça uma busca para ver a lista de confrontos.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="imageZoomModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-secondary">
          <div class="modal-header border-secondary"><h5 class="modal-title" id="imageZoomModalLabel">Imagem</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
          <div class="modal-body text-center p-2"><img src="" id="zoomedImage" class="img-fluid rounded" alt="Imagem Ampliada" style="max-height: 80vh;"></div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const imageZoomModal = new bootstrap.Modal(document.getElementById('imageZoomModal'));
        const modalImage = document.getElementById('zoomedImage');
        const modalTitle = document.getElementById('imageZoomModalLabel');
        document.querySelectorAll('.zoomable-image').forEach(image => {
            image.addEventListener('click', function() {
                modalImage.setAttribute('src', this.getAttribute('src'));
                modalTitle.textContent = this.getAttribute('data-name') || 'Imagem';
                imageZoomModal.show();
            });
            image.style.cursor = 'pointer';
        });
    });
    </script>
</body>
</html>