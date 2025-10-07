<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: url('view/img/luta.png') no-repeat center center/cover; height: 100vh; display: flex; justify-content: center; align-items: center; position: relative; }
        body::after { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: -1; }
        .recovery-box { background: rgba(0, 0, 0, 0.8); padding: 30px; border-radius: 10px; color: white; box-shadow: 0 0 10px rgba(255, 0, 0, 0.7); width: 400px; }
        .back-link { display: block; margin-top: 15px; color: #ccc; text-decoration: none; }
        
        /* --- ESTILO DO INPUT CORRIGIDO --- */
        .form-control {
            background-color: rgba(0, 0, 0, 0.3); /* Fundo escuro */
            color: #ffffff; /* Texto branco */
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .form-control::placeholder {
            color: #888;
        }
        .form-control:focus {
            background-color: rgba(0, 0, 0, 0.2);
            color: #ffffff;
            border-color: #dc3545; /* Destaque vermelho ao focar */
            box-shadow: 0 0 15px rgba(220, 53, 69, 0.5);
        }
        /* --- FIM DA CORREÇÃO --- */

    </style>
</head>
<body>
    <div class="recovery-box text-center">
        <h3>Recuperar Senha</h3>
        <p class="text-white-50">Digite seu e-mail de cadastro. Se ele for encontrado, uma nova senha será enviada para você.</p>
        <form action="index.php" method="post">
            <div class="mb-3 text-start">
                <label for="email_recuperacao" class="form-label">E-mail</label>
                <input type="email" id="email_recuperacao" class="form-control form-control-lg" name="email_recuperacao" required>
            </div>
            <button name="solicitar_nova_senha" class="btn btn-danger btn-lg w-100" type="submit">Enviar Nova Senha</button>
            <a href="login.php" class="back-link"><i class="bi bi-arrow-left-circle"></i> Voltar para o Login</a>
        </form>
    </div>
</body>
</html>