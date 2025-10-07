<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Consultar Equipe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Bebas+Neue&display=swap" rel="stylesheet" />

    <style>
        body { background-color: #101010; color: white; font-family: 'Poppins', sans-serif; }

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

        /* --- ESTILOS GERAIS PARA CONTEÚDO --- */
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
        
        /* --- ESTILO PARA BOTÕES DE AÇÃO NA TABELA --- */
        .btn-action { color: white; padding: 6px 12px; border-radius: 6px; border: none; font-weight: 600; margin: 0 3px; transition: all 0.2s ease-in-out; }
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.3); }
        .btn-action-edit { background-color: #0d6efd; }
        .btn-action-edit:hover { background-color: #3b8aff; }
        .btn-action-delete { background-color: #dc3545; }
        .btn-action-delete:hover { background-color: #e75a68; }

        /* --- ESTILO PARA MODAIS (EFEITO VIDRO) --- */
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
        body.modal-open { overflow-y: auto !important; padding-right: 0 !important; }

        /* --- ESTILOS VISUAIS PARA A TABELA DE EQUIPES --- */
        .team-cell { display: flex; align-items: center; }
        .team-cell img, .avatar-placeholder { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.2); }
        .team-cell .team-info { margin-left: 15px; }
        .team-cell .team-info strong { font-size: 1.1rem; display: block; }
        .team-cell .team-info small { color: #a0a0a0; }
        .avatar-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .avatar-placeholder span {
            line-height: 1;
        }
    </style>
</head>

<body>

    <?php print $menu; ?>

    <div class="container mt-5">
        <div class="card card-custom">
            <h2 class="text-center"><i class="bi bi-search"></i> Consultar Equipes</h2>
            <form method="post" action="index.php" class="mt-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nome" class="form-label"><i class="bi bi-people-fill"></i> Nome da Equipe</label>
                        <input type="text" name="nome" class="form-control" id="nome" placeholder="Digite o nome..." />
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" name="consultar_equipe" class="btn btn-danger w-100">
                            <i class="bi bi-search"></i> Consultar
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="mt-4 table-responsive">
            <table class="table table-custom table-dark shadow">
                <thead>
                    <tr>
                        <th>Equipe (ID: <?= htmlspecialchars($valor->id_equipe ?? '') ?>)</th>
                        <th>Detalhes</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($resultado)): foreach ($resultado as $valor): ?>
                        <tr>
                            <td>
                                <div class="team-cell">
                                    <?php echo $this->getAvatar($valor->nome, $valor->foto); ?>
                                    <div class="team-info">
                                        <strong><?= htmlspecialchars($valor->nome) ?></strong>
                                        <small><i class="bi bi-envelope-fill"></i> <?= htmlspecialchars($valor->email) ?></small>
                                    </div>
                                </div>
                            </td>
                            
                            <td>
                                <i class="bi bi-telephone-fill"></i> <?= htmlspecialchars($valor->contato) ?><br>
                                <span class="badge bg-secondary mt-1"><?= htmlspecialchars($valor->modalidade) ?></span>
                            </td>
                            
                            <td class="text-center">
                                <button type="button" class="btn btn-action btn-action-edit" data-bs-toggle="modal" data-bs-target="#alterar_equipe<?= $valor->id_equipe ?>">
                                    <i class="bi bi-pencil-square"></i> Alterar
                                </button>
                                <button type="button" class="btn btn-action btn-action-delete" data-bs-toggle="modal" data-bs-target="#excluir_equipe<?= $valor->id_equipe ?>">
                                    <i class="bi bi-x-square-fill"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
    if (!empty($resultado)) {
        foreach ($resultado as $valor) {
            $this->modal_excluir_equipe($valor->id_equipe, $valor->nome);
            $this->modal_alterar_equipe($valor->id_equipe, $valor->contato, $valor->nome, $valor->email);
        }
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>