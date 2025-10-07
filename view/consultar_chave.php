<?php
// Este código deve ser incluído após o $menu e $resultado já estarem definidos
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Consultar Confrontos</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Bebas+Neue&display=swap" rel="stylesheet" />

  <style>
    /* --- ESTILO CORRIGIDO E UNIFICADO --- */
    body { 
        background-color: #101010;
        color: white;
        font-family: 'Poppins', sans-serif;
    }

    /* --- Barra de Navegação Principal --- */
    .navbar-custom {
        background: rgba(18, 18, 18, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(220, 53, 69, 0.3);
        padding: 0.5rem 2rem;
        position: relative;
        z-index: 1000;
    }

    /* --- Logo / Marca --- */
    .navbar-brand-custom {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2.5rem;
        color: #fff !important;
        letter-spacing: 2px;
        text-shadow: 0 0 8px rgba(220, 53, 69, 0.6);
        transition: all 0.3s ease;
    }
    .navbar-brand-custom:hover {
        color: #dc3545 !important;
        text-shadow: 0 0 15px rgba(220, 53, 69, 0.9);
    }

    /* --- Links de Navegação --- */
    .nav-link {
        color: #a0a0a0 !important;
        font-weight: 600;
        text-transform: uppercase;
        margin: 0 10px;
        position: relative;
        transition: color 0.3s ease;
        padding-bottom: 8px;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 3px;
        background-color: #dc3545;
        transition: width 0.3s ease;
    }

    .nav-link:hover, .nav-link.active {
        color: #ffffff !important;
    }
    .nav-link:hover::after, .nav-link.active::after {
        width: 60%;
    }

    /* --- Menu Dropdown --- */
    .dropdown-menu {
        background: rgba(25, 25, 25, 0.9);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(220, 53, 69, 0.3);
        border-radius: 0.5rem;
        padding: 0.5rem 0;
        z-index: 9999 !important;
    }
    .dropdown-item {
        color: #a0a0a0 !important;
        font-weight: 600;
        transition: all 0.2s ease;
        padding: 0.5rem 1.5rem;
    }
    .dropdown-item:hover {
        background-color: rgba(220, 53, 69, 0.3);
        color: #ffffff !important;
    }

    /* --- Estilos da Página --- */
    .card-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(220, 53, 69, 0.2); }
    h2 { font-weight: 600; color: #ffffff; text-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
    .form-label { color: #c0c0c0; }
    .form-control { background-color: rgba(0, 0, 0, 0.3); color: #ffffff; border-color: rgba(255, 255, 255, 0.2); }
    .form-control:focus { background-color: rgba(0, 0, 0, 0.2); color: #ffffff; border-color: #dc3545; box-shadow: 0 0 15px rgba(220, 53, 69, 0.5); }
    .btn-custom-red { background: #dc3545; color: white; font-weight: 600; padding: 10px 25px; text-transform: uppercase; transition: 0.3s ease; border-radius: 8px; border: none; }
    .btn-custom-red:hover { background: #c82333; transform: translateY(-2px); }
    .table-custom { background-color: rgba(18, 18, 18, 0.75); color: #f0f0f0; border-radius: 10px; }
    .table-custom th { color: #dc3545; text-transform: uppercase; font-weight: 600; background-color: rgba(220, 53, 69, 0.1); }
    .table-custom td, .table-custom th { vertical-align: middle; border-top: 1px solid rgba(255, 255, 255, 0.1); }
    
    .table-custom tbody tr:hover {
        background-color: transparent;
    }
    
    .actions-container {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .btn-action {
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        margin: 0 3px;
        transition: all 0.3s ease-in-out;
        border: none;
        overflow: hidden;
        width: 45px;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-action span {
        display: inline-block;
        width: 0;
        opacity: 0;
        transition: all 0.3s ease-in-out;
        vertical-align: middle;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    
    .btn-action:hover span {
        width: auto;
        opacity: 1;
        margin-left: 8px;
    }
    
    .btn-action:disabled {
        background-color: #343a40;
        cursor: not-allowed;
        opacity: 0.5;
    }

    .btn-action:disabled:hover {
        transform: none;
        box-shadow: none;
        width: 45px;
        background-color: #343a40;
    }

    .btn-action:disabled:hover span {
        width: 0;
        opacity: 0;
        margin-left: 0;
    }
    
    .btn-action-result:hover { width: 210px; }
    .btn-action-edit:hover { width: 110px; }
    .btn-action-delete:hover { width: 110px; }
    
    .btn-action-edit { background-color: #0d6efd; }
    .btn-action-edit:hover { background-color: #3b8aff; }
    .btn-action-delete { background-color: #dc3545; }
    .btn-action-delete:hover { background-color: #e75a68; }
    .btn-action-result { background-color: #198754; }
    .btn-action-result:hover { background-color: #20c997; }

    .modal-content { background: rgba(30, 30, 60, 0.9); backdrop-filter: blur(15px); color: #f0f0f0; border-radius: 15px; border: 1px solid rgba(220, 53, 69, 0.2); }
    .modal-header, .modal-footer { border-color: rgba(220, 53, 69, 0.3) !important; }
    .modal-title { color: #ffffff; font-weight: 600; }
    .modal-header .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    .modal-footer .btn { font-weight: 600; text-transform: uppercase; padding: 8px 20px; border-radius: 6px; }
    .fighter-cell { display: flex; align-items: center; justify-content: flex-start; }
    .fighter-cell.fighter-2 { justify-content: flex-end; text-align: right; }
    .fighter-cell img { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.2); }
    .fighter-cell strong { font-size: 1.1rem; }
    .vs-cell { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; color: #dc3545; text-align: center; }
    .winner { color: #198754; font-weight: bold; }
    .avatar-placeholder { width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.2rem; border: 2px solid rgba(255, 255, 255, 0.2); }
    .avatar-placeholder span { line-height: 1; }
  </style>
</head>
<body>

  <?php echo $menu; ?>

  <div class="container mt-5">
    <div class="card card-custom">
      <h2 class="text-center mb-4"><i class="bi bi-search"></i> Consultar Confrontos</h2>
      <form method="post" action="index.php">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="nome" class="form-label"><i class="bi bi-person"></i> Nome do Lutador</label>
            <input type="text" name="nome" id="nome" class="form-control" placeholder="Digite o nome...">
          </div>
          <div class="col-md-6 d-flex align-items-end">
            <button type="submit" name="consultar_chave" class="btn btn-custom-red w-100">
              <i class="bi bi-search"></i> Consultar
            </button>
          </div>
        </div>
      </form>
    </div>

    <div class="mt-4 table-responsive">
        <table class="table table-dark table-custom shadow">
            <thead>
                <tr>
                    <th class="text-start">Lutador 1</th>
                    <th class="text-center" style="width: 5%;">VS</th>
                    <th class="text-end">Lutador 2</th>
                    <th class="text-center">Detalhes do Evento</th>
                    <?php if ($isAdmin): ?>
                        <th class="text-center">Ações</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($resultado)): foreach ($resultado as $valor): ?>
                    <?php
                        $confrontoPassado = strtotime($valor->data_confronto) < time();
                    ?>
                    <tr>
                        <td>
                            <div class="fighter-cell">
                                <?php echo $this->getAvatar($valor->lutador1, $valor->imagem1); ?>
                                <div class="ms-3">
                                    <strong class="<?= ($valor->vencedor_id == $valor->lutador1_id && $valor->resultado != 'Empate') ? 'winner' : '' ?>">
                                        <?= htmlspecialchars($valor->lutador1) ?>
                                        <?php if ($valor->vencedor_id == $valor->lutador1_id && $valor->resultado != 'Empate'): ?>
                                            <i class="bi bi-trophy-fill text-warning"></i> <small class="text-white-50">(<?= htmlspecialchars($valor->resultado) ?>)</small>
                                        <?php endif; ?>
                                    </strong>
                                </div>
                            </div>
                        </td>
                        <td class="vs-cell">VS</td>
                        <td>
                            <div class="fighter-cell fighter-2">
                                <div class="me-3 text-end">
                                    <strong class="<?= ($valor->vencedor_id == $valor->lutador2_id && $valor->resultado != 'Empate') ? 'winner' : '' ?>">
                                        <?php if ($valor->vencedor_id == $valor->lutador2_id && $valor->resultado != 'Empate'): ?>
                                            <small class="text-white-50">(<?= htmlspecialchars($valor->resultado) ?>)</small> <i class="bi bi-trophy-fill text-warning"></i>
                                        <?php endif; ?>
                                        <?= htmlspecialchars($valor->lutador2) ?>
                                    </strong>
                                </div>
                                <?php echo $this->getAvatar($valor->lutador2, $valor->imagem2); ?>
                            </div>
                        </td>
                        <td class="text-center">
                            <i class="bi bi-calendar-event"></i> <?= !empty($valor->data_confronto) ? htmlspecialchars(date('d/m/Y H:i', strtotime($valor->data_confronto))) : 'N/D' ?><br>
                            <small class="text-white-50"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($valor->local ?: 'N/D') ?></small><br>
                            <span class="badge bg-secondary"><?= htmlspecialchars($valor->modalidade) ?> / <?= htmlspecialchars($valor->categoria) ?></span>
                            <?php if ($valor->resultado == 'Empate'): ?>
                                <br><span class="badge bg-warning text-dark mt-1">Empate</span>
                            <?php endif; ?>
                        </td>
                        <?php if ($isAdmin): ?>
                            <td class="text-center actions-container">
                                <?php
                                    $podeRegistrar = ($confrontoPassado && empty($valor->vencedor_id) && $valor->resultado !== 'Empate');
                                    $disabledAttr = !$podeRegistrar ? 'disabled' : '';
                                    $modalAttr = $podeRegistrar ? 'data-bs-toggle="modal" data-bs-target="#registrarResultadoModal' . $valor->id . '"' : '';
                                ?>
                                <button class="btn btn-sm btn-action btn-action-result" <?= $modalAttr ?> <?= $disabledAttr ?>>
                                    <i class="bi bi-trophy"></i><span>Registrar Resultado</span>
                                </button>
                                
                                <button class="btn btn-sm btn-action btn-action-edit" data-bs-toggle="modal" data-bs-target="#alterar_chave<?= $valor->id ?>">
                                    <i class="bi bi-pencil-square"></i><span>Alterar</span>
                                </button>
                                
                                <button class="btn btn-sm btn-action btn-action-delete" data-bs-toggle="modal" data-bs-target="#excluir_chave<?= $valor->id ?>">
                                    <i class="bi bi-x-square-fill"></i><span>Excluir</span>
                                </button>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <?php
    if (!empty($resultado) && $isAdmin) {
        foreach ($resultado as $valor) {
            $this->modal_registrar_resultado($valor);
            $this->modal_alterar_chave($valor->id, $valor->lutador1_id, $valor->lutador2_id, $valor->id_modalidade, $valor->id_categoria, $valor->data_confronto, $valor->local);
            $this->modal_excluir_chave($valor->id, $valor->lutador1, $valor->lutador2);
        }
    }
    ?>

    <div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="imageZoomModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-secondary">
          <div class="modal-header border-secondary">
            <h5 class="modal-title" id="imageZoomModalLabel">Imagem</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center p-2">
            <img src="" id="zoomedImage" class="img-fluid rounded" alt="Imagem Ampliada" style="max-height: 80vh;">
          </div>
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
                const imgSrc = this.getAttribute('src');
                const imgName = this.getAttribute('data-name') || 'Imagem';
                
                modalImage.setAttribute('src', imgSrc);
                modalTitle.textContent = imgName;
                
                imageZoomModal.show();
            });
            image.style.cursor = 'pointer';
        });
    });
    </script>
</body>
</html>