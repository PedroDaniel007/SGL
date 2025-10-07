<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Confrontos do Dia</title>
<style>
    body { background-color: #101010; color: white; font-family: 'Poppins', sans-serif; }
    .navbar-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid rgba(220, 53, 69, 0.3); padding: 0.5rem 2rem; position: relative; z-index: 1000; }
    .navbar-brand-custom { font-family: 'Bebas Neue', sans-serif; font-size: 2.5rem; color: #fff !important; text-shadow: 0 0 8px rgba(220, 53, 69, 0.6); }
    .nav-link { color: #a0a0a0 !important; font-weight: 600; text-transform: uppercase; margin: 0 10px; position: relative; padding-bottom: 8px; }
    .nav-link::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 0; height: 3px; background-color: #dc3545; transition: width 0.3s ease; }
    .nav-link:hover, .nav-link.active { color: #ffffff !important; }
    .nav-link:hover::after, .nav-link.active::after { width: 60%; }
    .dropdown-menu { background: rgba(25, 25, 25, 0.9); backdrop-filter: blur(5px); border: 1px solid rgba(220, 53, 69, 0.3); border-radius: 0.5rem; }
    .dropdown-item { color: #a0a0a0; font-weight: 600; transition: all 0.2s ease; padding: 0.5rem 1.5rem; }
    .dropdown-item:hover { background-color: rgba(220, 53, 69, 0.3); color: #ffffff; }
    .card-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(220, 53, 69, 0.2); }
    h2 { font-weight: 600; color: #ffffff; text-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
    .table-custom { border-collapse: separate; border-spacing: 0 0.75rem; background-color: transparent; }
    .table-custom thead { display: none; }
    .table-custom tbody tr { background-color: #212529; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out; }
    .table-custom tbody tr:hover { transform: translateY(-3px); box-shadow: 0 4px 10px rgba(0,0,0,0.4); }
    .table-custom td { border: none; vertical-align: middle; padding: 1rem 1.25rem; color: #adb5bd; font-size: 0.9rem; white-space: nowrap; }
    .table-custom td:first-child { border-top-left-radius: 8px; border-bottom-left-radius: 8px; }
    .table-custom td:last-child { border-top-right-radius: 8px; border-bottom-right-radius: 8px; }
    .profile-pic, .avatar-placeholder { width: 45px; height: 45px; object-fit: cover; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.2); }
    .versus-icon { font-size: 1.5rem; color: #dc3545; }
    .fighter-name { color: #ffffff; font-weight: 600; font-size: 1rem; }
    .winner { color: #198754; }
    .text-warning { color: #ffc107 !important; }
    .no-fights-message { background: rgba(220, 53, 69, 0.1); border-left: 5px solid #dc3545; padding: 20px; font-size: 1.2rem; text-align: center; }
    .avatar-placeholder { display: flex; align-items: center; justify-content: center; font-weight: bold; }
</style>
</head>

<body>
<?php print $menu; ?>

    <div class="container mt-5">
        <div class="card card-custom">
            <h2 class="text-center mb-4"><i class="bi bi-calendar-event"></i> Confrontos Agendados para Hoje</h2>

            <?php if (!empty($confrontosDoDia)): ?>
                <div class="table-responsive">
                    <table class="table table-dark table-custom">
                        <thead>
                            <tr>
                                <th>Lutador 1</th>
                                <th>VS</th>
                                <th>Lutador 2</th>
                                <th>Detalhes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($confrontosDoDia as $confronto): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php echo $this->getAvatar($confronto->lutador1, $confronto->imagem1); ?>
                                            <strong class="fighter-name ms-3 <?= ($confronto->vencedor_id == $confronto->lutador1_id && $confronto->resultado != 'Empate') ? 'winner' : '' ?>">
                                                <?= htmlspecialchars($confronto->lutador1) ?>
                                                <?php if ($confronto->vencedor_id == $confronto->lutador1_id && $confronto->resultado != 'Empate'): ?>
                                                    <i class="bi bi-trophy-fill text-warning"></i> <small>(<?= htmlspecialchars($confronto->resultado) ?>)</small>
                                                <?php endif; ?>
                                            </strong>
                                        </div>
                                    </td>
                                    <td class="text-center" style="width: 5%;">
                                        <i class="bi bi-x-lg versus-icon"></i>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php echo $this->getAvatar($confronto->lutador2, $confronto->imagem2); ?>
                                            <strong class="fighter-name ms-3 <?= ($confronto->vencedor_id == $confronto->lutador2_id && $confronto->resultado != 'Empate') ? 'winner' : '' ?>">
                                                <?= htmlspecialchars($confronto->lutador2) ?>
                                                <?php if ($confronto->vencedor_id == $confronto->lutador2_id && $confronto->resultado != 'Empate'): ?>
                                                    <i class="bi bi-trophy-fill text-warning"></i> <small>(<?= htmlspecialchars($confronto->resultado) ?>)</small>
                                                <?php endif; ?>
                                            </strong>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="bi bi-clock"></i> <?= htmlspecialchars(date('H:i', strtotime($confronto->data_confronto))) ?> | 
                                        <i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($confronto->local) ?><br>
                                        <span class="badge bg-secondary mt-1"><?= htmlspecialchars($confronto->modalidade) ?> / <?= htmlspecialchars($confronto->categoria) ?></span>
                                        <?php if ($confronto->resultado == 'Empate'): ?>
                                            <span class="badge bg-warning text-dark mt-1">Empate</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-fights-message">
                    <p class="mb-0"><i class="bi bi-info-circle-fill me-2"></i>Nenhum confronto agendado para hoje.</p>
                </div>
            <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // A função getAvatar agora está no Controller, então a lógica de zoom deve ser ajustada
        // Esta parte do código assume que a função getAvatar adiciona a classe 'zoomable-image'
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