<?php
// Inclua a classe de conexão
include_once "../model/Chaves.class.php";

$objChaves = new Chaves();
$resultadoModalidade = $objChaves->listarModalidades();
$resultadoCategoria = $objChaves->listarCategorias(); 
$resultadoSexo = $objChaves->listarSexos();
$resultadoLutadores = $objChaves->listarLutadores();   
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Criar Confronto de Luta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Bebas+Neue&display=swap" rel="stylesheet" />

<style>
    /* --- ESTILO CORRIGIDO E UNIFICADO --- */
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

    /* --- ESTILOS DO FORMULÁRIO --- */
    .card-custom { background: rgba(18, 18, 18, 0.75); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(220, 53, 69, 0.2); box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); }
    h2 { font-weight: 600; color: #ffffff !important; text-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
    .form-label { font-weight: 400; color: #c0c0c0; }
    .form-control, .form-select { background-color: rgba(0, 0, 0, 0.3); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; padding: 0.75rem 1rem; transition: all 0.3s ease; }
    .form-control::placeholder { color: #888; }
    .form-control:focus, .form-select:focus { background-color: rgba(0, 0, 0, 0.2); color: #ffffff; border-color: #dc3545; box-shadow: 0 0 15px rgba(220, 53, 69, 0.5); }
    .form-select option { background: #212529; color: #f0f0f0; }
    .form-select { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23cccccc' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"); }
    
    .btn { border-radius: 8px; font-weight: 600; padding: 10px 25px; text-transform: uppercase; transition: all 0.3s ease; }
    .btn-custom-red { background: #dc3545; color: white; border: 1px solid #dc3545; }
    .btn-custom-red:hover { background: #c82333; border-color: #c82333; box-shadow: 0 0 15px rgba(220, 53, 69, 0.6); transform: translateY(-2px); }
    .btn-secondary-custom { background-color: transparent; color: #aaa; border: 1px solid #aaa; }
    .btn-secondary-custom:hover { background-color: rgba(255, 255, 255, 0.1); color: white; border-color: white; }

    /* Ícone do calendário no Chrome/Edge */
    input[type="datetime-local"]::-webkit-calendar-picker-indicator {
        filter: invert(1) sepia(1) saturate(5) hue-rotate(330deg);
        cursor: pointer;
    }
</style>
</head>
<body>
<?php print $menu; ?>

<div class="container my-5">
    <div class="card card-custom">
        <h2 class="text-center mb-4"><i class="bi bi-diagram-3-fill"></i> Criar Confronto</h2>
        <form method="post" action="index.php" id="form-confronto">
            <div class="row g-4">
                
                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-person-standing"></i> Lutador 1</label>
                    <select class="form-select" name="lutador1_id" required>
                        <option selected disabled value="">Selecione o primeiro lutador</option>
                        <?php foreach ($resultadoLutadores as $lutador): ?>
                            <option value="<?= htmlspecialchars($lutador->id_lutador) ?>"><?= htmlspecialchars($lutador->nome) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-person-standing-dress"></i> Lutador 2</label>
                    <select class="form-select" name="lutador2_id" required>
                        <option selected disabled value="">Selecione o segundo lutador</option>
                        <?php foreach ($resultadoLutadores as $lutador): ?>
                            <option value="<?= htmlspecialchars($lutador->id_lutador) ?>"><?= htmlspecialchars($lutador->nome) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-trophy"></i> Modalidade</label>
                    <select class="form-select" name="id_modalidade" required>
                        <option selected disabled value="">Selecione a modalidade</option>
                        <?php foreach ($resultadoModalidade as $valor): ?>
                            <option value="<?= htmlspecialchars($valor->id_modalidade) ?>"><?= htmlspecialchars($valor->nome) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-box"></i> Categoria (Peso)</label>
                    <select class="form-select" name="id_categoria" required>
                        <option selected disabled value="">Selecione a categoria</option>
                        <?php foreach ($resultadoCategoria as $categoria): ?>
                            <option value="<?= htmlspecialchars($categoria->id_categoria) ?>"><?= htmlspecialchars($categoria->peso) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-12">
                     <label class="form-label"><i class="bi bi-gender-ambiguous"></i> Gênero do Confronto</label>
                     <select class="form-select" name="id_sexo" required>
                         <option selected disabled value="">Selecione o gênero</option>
                         <?php foreach ($resultadoSexo as $valor): ?>
                             <option value="<?= htmlspecialchars($valor->id_sexo) ?>"><?= htmlspecialchars($valor->tipo) ?></option>
                         <?php endforeach; ?>
                     </select>
                 </div>

                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-calendar-event"></i> Data e Hora do Confronto</label>
                    <input type="datetime-local" class="form-control" name="data_confronto" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label"><i class="bi bi-geo-alt-fill"></i> Local</label>
                    <input type="text" class="form-control" name="local" placeholder="Ex: Ginásio Municipal" required>
                </div>
                
                <div class="col-12 text-center mt-4">
                    <button type="reset" class="btn btn-secondary-custom me-2"><i class="bi bi-x-circle"></i> Cancelar</button>
                    <button type="submit" name="inserir_chave" class="btn btn-custom-red"><i class="bi bi-check2-circle"></i> Criar Confronto</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="avisoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-warning"></i> Aviso de Descanso</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="aviso-mensagem-container">
                </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmar-confronto">Continuar Mesmo Assim</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const selects = document.querySelectorAll('select[name="lutador1_id"], select[name="lutador2_id"]');
    const avisoModal = new bootstrap.Modal(document.getElementById('avisoModal'));
    const avisoContainer = document.getElementById('aviso-mensagem-container');
    const confirmarConfrontoBtn = document.getElementById('confirmar-confronto');
    const form = document.getElementById('form-confronto');
    
    let formSubmissionAllowed = true;
    let currentSelect = null;

    selects.forEach(select => {
        select.addEventListener('change', function() {
            const id_lutador = this.value;
            currentSelect = this;
            if (!id_lutador) return;

            const formData = new FormData();
            formData.append('id_lutador', id_lutador);
            formData.append('verificar_disponibilidade', '1');

            fetch('index.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log("Resposta do servidor:", data); // Para depuração
                if (data.aviso) {
                    formSubmissionAllowed = false;
                    avisoContainer.innerHTML = '<p>' + data.aviso + '</p>';
                    avisoModal.show();
                }
            })
            .catch(error => {
                console.error('Erro na verificação:', error);
            });
        });
    });

    confirmarConfrontoBtn.addEventListener('click', function() {
        formSubmissionAllowed = true;
        avisoModal.hide();
    });

    form.addEventListener('submit', function(e) {
        if (!formSubmissionAllowed) {
            e.preventDefault();
            console.log("Envio bloqueado. Confirme o aviso no modal.");
            avisoModal.show();
        }
    });

    // Resetar a permissão se o modal for fechado sem confirmação
    document.getElementById('avisoModal').addEventListener('hidden.bs.modal', function () {
        if (!formSubmissionAllowed && currentSelect) {
            currentSelect.value = ""; // Reseta o select que disparou o aviso
        }
        formSubmissionAllowed = true; // Permite o envio para a próxima tentativa
    });
});
</script>
</body>
</html>