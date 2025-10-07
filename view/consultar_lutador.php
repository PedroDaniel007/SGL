<?php
// A sua lógica de controller para preparar a variável $menu e $resultado deve vir antes de incluir este ficheiro.
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Consultar Lutador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Bebas+Neue&display=swap" rel="stylesheet">

    <style>
        /* --- ESTILO CORRIGIDO E UNIFICADO --- */
        body { 
            background-color: #101010; 
            color: white; 
            font-family: 'Poppins', sans-serif; 
        }

        /* --- Barra de Navegação Principal (Estilo Antigo/Correto) --- */
        .navbar-custom {
            background: rgba(18, 18, 18, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(220, 53, 69, 0.3);
            padding: 0.5rem 2rem;
            position: relative;
            z-index: 1000;
        }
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
        h2 { font-weight: 600; color: #ffffff !important; text-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
        .form-label { font-weight: 400; color: #c0c0c0; }
        .form-control { background-color: rgba(0, 0, 0, 0.3); color: #ffffff; border-color: rgba(255, 255, 255, 0.2); }
        .form-control:focus { background-color: rgba(0, 0, 0, 0.2); color: #ffffff; border-color: #dc3545; box-shadow: 0 0 15px rgba(220, 53, 69, 0.5); }
        .btn-custom-red { background: #dc3545; color: white; border: none; font-weight: 600; padding: 10px 25px; text-transform: uppercase; transition: all 0.3s ease; border-radius: 8px; }
        .btn-custom-red:hover { background: #c82333; transform: translateY(-2px); }
        .table-custom { background-color: rgba(18, 18, 18, 0.75); color: #f0f0f0; border-radius: 10px; }
        .table-custom th { color: #dc3545; text-transform: uppercase; font-weight: 600; background-color: rgba(220, 53, 69, 0.1); }
        .table-custom td, .table-custom th { vertical-align: middle; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        .table-custom tbody tr:hover { background-color: rgba(255, 255, 255, 0.05); }
        .btn-action { color: white; padding: 6px 12px; border-radius: 6px; border: none; font-weight: 600; margin: 0 3px; transition: all 0.2s ease-in-out; }
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.3); }
        .btn-action-edit { background-color: #0d6efd; }
        .btn-action-edit:hover { background-color: #3b8aff; }
        .btn-action-delete { background-color: #dc3545; }
        .btn-action-delete:hover { background-color: #e75a68; }
        .modal-content { background: rgba(30, 30, 60, 0.9); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); color: #f0f0f0; border-radius: 15px; border: 1px solid rgba(220, 53, 69, 0.2); box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); }
        .modal-header { border-bottom: 1px solid rgba(220, 53, 69, 0.3) !important; }
        .modal-footer { border-top: 1px solid rgba(220, 53, 69, 0.3) !important; }
        .modal-title { color: #ffffff; font-weight: 600; }
        .modal-header .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
        .modal-footer .btn { font-weight: 600; text-transform: uppercase; padding: 8px 20px; border: none; border-radius: 6px; transition: all 0.2s ease-in-out; }
        .modal-footer .btn:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.4); }
        .modal-footer .btn-primary { background-color: #0d6efd; color: white; }
        .modal-footer .btn-primary:hover { background-color: #3b8aff; }
        .modal-footer .btn-danger { background-color: #dc3545; color: white; }
        .modal-footer .btn-danger:hover { background-color: #e75a68; }
        .modal-footer .btn-secondary { background-color: #6c757d; color: white; border: 1px solid #6c757d; }
        .modal-footer .btn-secondary:hover { background-color: #5c636a; }
        
        /* --- ESTILOS VISUAIS PARA A TABELA DE LUTADORES --- */
        .fighter-info-cell { display: flex; align-items: center; }
        .fighter-info-cell img { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.2); }
        .fighter-info-cell .fighter-details { margin-left: 15px; }
        .fighter-info-cell .fighter-details strong { font-size: 1.1rem; display: block; }
        .fighter-info-cell .fighter-details small { color: #a0a0a0; }
        .avatar-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 1.2rem;
    border: 2px solid rgba(255, 255, 255, 0.2);
}
.avatar-placeholder span {
    line-height: 1;
}

    </style>
</head>
<body>
    
    <?php echo $menu; ?>

   <div class="container mt-5">
        <div class="card card-custom">
            <h2 class="text-center mb-4"><i class="bi bi-search"></i> Consultar Lutador</h2>
            <form method="post" action="index.php">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="nome" class="form-label"><i class="bi bi-person"></i> Nome do Lutador</label>
                        <input type="text" name="nome" class="form-control" id="nome" placeholder="Digite o nome...">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" name="consultar_lutador" class="btn btn-custom-red w-100">
                            <i class="bi bi-search"></i> Consultar
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="mt-4 table-responsive">
            <table class="table table-borderless table-dark table-custom shadow">
                <thead>
    <tr>
        <th>Lutador (ID: <?= htmlspecialchars($valor->id_lutador ?? '') ?>)</th>
        <th>Detalhes</th>
        <th class="text-center">Cartel</th> <th class="text-center">Ações</th>
    </tr>
</thead>
                <tbody>
                    <?php if (!empty($resultado)): foreach ($resultado as $valor): ?>
                        <tr>
    <td>
        <div class="fighter-info-cell">
            <?php echo $this->getAvatar($valor->nome, $valor->imagem); ?>
            <div class="fighter-details">
                <strong><?= htmlspecialchars($valor->nome) ?></strong>
                <small><i class="bi bi-shield-fill"></i> <?= htmlspecialchars($valor->equipe) ?></small>
            </div>
        </div>
    </td>
    <td>
        <i class="bi bi-rulers"></i> Altura: <?= htmlspecialchars($valor->altura) ?>m<br>
        <span class="badge bg-secondary mt-1"><?= htmlspecialchars($valor->sexo) ?> / <?= htmlspecialchars($valor->peso) ?></span>
    </td>
    
    <td class="text-center">
        <strong>CARTEL</strong><br>
        <span class="badge bg-success"><?= $valor->vitorias ?> V</span>
        <span class="badge bg-danger"><?= $valor->derrotas ?> D</span>
        <span class="badge bg-warning text-dark"><?= $valor->empates ?> E</span>
    </td>
    
    <td class="text-center">
        <button type="button" class="btn btn-action btn-action-edit" data-bs-toggle="modal" data-bs-target="#alterar_lutador<?= $valor->id_lutador ?>">
            <i class="bi bi-pencil-square"></i> Alterar
        </button>
        <button type="button" class="btn btn-action btn-action-delete" data-bs-toggle="modal" data-bs-target="#excluir_ou_substituir_lutador<?= $valor->id_lutador ?>">
            <i class="bi bi-x-square-fill"></i> Excluir
        </button>
    </td>
</tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div> <?php
    if (!empty($resultado)) {
        foreach ($resultado as $valor) {
            $this->modal_excluir_ou_substituir_lutador($valor->id_lutador, $valor->nome);
            $this->modal_alterar_lutador($valor);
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