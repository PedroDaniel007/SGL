<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Lutas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
        body {
            background: url('view/img/luta.png') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        body::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;    
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }
        .login-box {
            background: rgba(0, 0, 0, 0.8);
            padding: 30px;
            border-radius: 10px;
            color: white;
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.7);
            position: relative;
            z-index: 1;
            width: 350px;
        }
        .login-box h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white !important;
            padding-right: 40px; /* Espaço para o ícone */
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
            border-color: #dc3545;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7) !important;
        }
        .tab-content {
            margin-top: 20px;
        }
        .nav-pills .nav-link {
            color: white;
        }
        .nav-pills .nav-link.active {
            background-color: red;
        }

        /* --- ESTILOS PARA O BOTÃO DE VER SENHA --- */
        .input-group-password {
            position: relative;
        }
        .password-toggle-icon {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #a0a0a0;
            z-index: 100;
        }
        
        /* --- ESTILO PARA O LINK DE VOLTAR --- */
        .back-link {
            display: block;
            margin-top: 15px;
            color: #ccc;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-box text-center">
        <h3>Acesso</h3>
        <form action="index.php" method="post">
            <div class="mb-3">
                <label for="email" class="form-label float-start">Login</label>
                <input type="email" id="email" class="form-control form-control-lg" name="email" required>
            </div>
            <div class="mb-3 input-group-password">
                <label for="password" class="form-label float-start">Senha</label>
                <input type="password" id="password" class="form-control form-control-lg" name="senha" required>
                <i class="bi bi-eye-slash-fill password-toggle-icon" id="togglePassword"></i>
            </div>

            <div class="mb-3 d-flex justify-content-center">
                <div class="g-recaptcha" data-sitekey="6LfMtd0rAAAAACLZ0qyyV5qdm3M9G0bFkclfFawB"></div>
            </div>

            <button name="login" class="btn btn-danger btn-lg w-100" type="submit">Login</button>

            <a href="index.php?pagina=esqueci_senha" class="back-link mt-2 d-block text-center">
                <i class="bi bi-key"></i> Esqueci minha senha
            </a>
            <a href="lutadores.php" class="back-link">
                <i class="bi bi-arrow-left-circle"></i> Voltar para a consulta pública
            </a>
        </form>
    </div>

    <script>
        // (Seu JavaScript para o olho da senha continua igual)
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye-slash-fill');
            this.classList.toggle('bi-eye-fill');
        });
    </script>
</body>
</html>