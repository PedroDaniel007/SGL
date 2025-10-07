<?php
// A sua lógica de controller para preparar as variáveis $menu, $lutador e $historico deve vir antes de incluir este ficheiro.
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Detalhes de <?= htmlspecialchars($lutador->nome ?? 'Lutador') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Bebas+Neue&display=swap" rel="stylesheet">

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
        /* Estilos gerais e da barra de navegação (semelhantes aos outros ficheiros) */
        body { 
            background-color: #101010; 
            color: white; 
            font-family: 'Poppins', sans-serif; 
        }

        .navbar-custom {
            background: rgba(18, 18, 18, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(220, 53, 69, 0.3);
            padding: 0.5rem 2rem;
        }
        .navbar-brand-custom {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            color: #fff !important;
            letter-spacing: 2px;
            text-shadow: 0 0 8px rgba(220, 53, 69, 0.6);
        }
        .nav-link {
            color: #a0a0a0 !important;
            font-weight: 600;
            text-transform: uppercase;
            margin: 0 10px;
        }

        /* Estilos da Página */
        .card-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(220, 53, 69, 0.2); }
        h2, h4 { font-weight: 600; color: #ffffff !important; text-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
        .table-custom { background-color: rgba(18, 18, 18, 0.75); color: #f0f0f0; border-radius: 10px; }
        .table-custom th { color: #dc3545; text-transform: uppercase; font-weight: 600; background-color: rgba(220, 53, 69, 0.1); }
        .table-custom td, .table-custom th { vertical-align: middle; border-top: 1px solid rgba(255, 255, 255, 0.1); }

        .resultado-vitoria { color: #198754; font-weight: bold; }
        .resultado-derrota { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    
    <?php echo $menu; ?>

   <div class="container mt-5">
        <div class="card card-custom">
            <div class="text-center">
                <h2>Histórico de Lutas</h2>
                <h4><?= htmlspecialchars($lutador->nome ?? 'Lutador') ?></h4>
            </div>

            <a href="index.php?pagina=relatorio_lutadores" class="btn btn-sm btn-outline-secondary mb-3" style="width: fit-content;"><i class="bi bi-arrow-left"></i> Voltar para o Relatório</a>
            
            <div class="table-responsive">
                <table class="table table-borderless table-dark table-custom shadow">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Oponente</th>
                            <th>Resultado</th>
                            <th>Evento/Local</th>
                        </tr>
                    </thead>
                    <tbody>
    <?php if (!empty($historico)): foreach ($historico as $luta): ?>
        <tr>
            <td><?= htmlspecialchars(date('d/m/Y', strtotime($luta->data_confronto))) ?></td>
            <td><?= htmlspecialchars($luta->oponente) ?></td>
            <td class="<?= strtolower($luta->status) == 'vitória' ? 'resultado-vitoria' : 'resultado-derrota' ?>">
                <?= htmlspecialchars($luta->status) ?>
                <small class="d-block text-white-50"><?= htmlspecialchars($luta->resultado) ?></small>
            </td>
            <td><?= htmlspecialchars($luta->local) ?></td>
        </tr>
    <?php endforeach; else: ?>
        <tr>
            <td colspan="4" class="text-center">Nenhuma luta encontrada no histórico deste lutador.</td>
        </tr>
    <?php endif; ?>
</tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>