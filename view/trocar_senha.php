<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Defina sua Nova Senha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: url('view/img/luta.png') no-repeat center center/cover; height: 100vh; display: flex; justify-content: center; align-items: center; position: relative; }
        body::after { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: -1; }
        .change-password-box { background: rgba(0, 0, 0, 0.8); padding: 30px; border-radius: 10px; color: white; box-shadow: 0 0 10px rgba(255, 0, 0, 0.7); width: 450px; }
        .form-control { background-color: rgba(0, 0, 0, 0.4); border: 1px solid rgba(255, 255, 255, 0.2); color: #ffffff !important; transition: all 0.3s ease; padding-right: 40px; }
        .form-control::placeholder { color: #a0a0a0; }
        .form-control:focus { background-color: rgba(0, 0, 0, 0.3); border-color: #dc3545; box-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
        .input-group-password { position: relative; }
        .password-toggle-icon { position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #a0a0a0; z-index: 100; }
        .password-toggle-icon:hover { color: #ffffff; }

        /* Estilos para a validação da senha */
        #password-strength { list-style-type: none; padding-left: 0; font-size: 0.9rem; }
        #password-strength li { margin-bottom: 5px; transition: color 0.3s; }
        .invalid { color: #dc3545; }
        .valid { color: #198754; }
        .valid::before { content: '✓ '; }
        .invalid::before { content: '✗ '; }
    </style>
</head>
<body>
    <div class="change-password-box">
        <h3 class="text-center">Definir Nova Senha</h3>
        <p class="text-white-50 text-center">Para sua segurança, crie uma senha forte.</p>
        
        <form action="index.php" method="post" id="form-senha">
            <div class="mb-3 text-start input-group-password">
                <label for="nova_senha" class="form-label">Nova Senha</label>
                <input type="password" id="nova_senha" class="form-control form-control-lg" name="nova_senha" required>
                <i class="bi bi-eye-slash-fill password-toggle-icon" id="toggleNovaSenha"></i>
            </div>
            
            <ul id="password-strength" class="mt-2 mb-3">
                <li id="length" class="invalid">Mínimo 8 caracteres</li>
                <li id="uppercase" class="invalid">Uma letra maiúscula</li>
                <li id="lowercase" class="invalid">Uma letra minúscula</li>
                <li id="number" class="invalid">Um número</li>
                <li id="special" class="invalid">Um caractere especial (!@#$)</li>
            </ul>

            <div class="mb-3 text-start input-group-password">
                <label for="confirma_senha" class="form-label">Confirme a Nova Senha</label>
                <input type="password" id="confirma_senha" class="form-control form-control-lg" name="confirma_senha" required>
                <i class="bi bi-eye-slash-fill password-toggle-icon" id="toggleConfirmaSenha"></i>
            </div>
             <div id="confirm-message" class="form-text"></div>


            <button name="atualizar_senha" class="btn btn-danger btn-lg w-100 mt-3" type="submit">Salvar Nova Senha</button>
        </form>
    </div>

    <script>
        // Função para alternar a visibilidade da senha
        function togglePasswordVisibility(inputId, toggleId) {
            const inputField = document.getElementById(inputId);
            const toggleIcon = document.getElementById(toggleId);

            toggleIcon.addEventListener('click', function () {
                const type = inputField.getAttribute('type') === 'password' ? 'text' : 'password';
                inputField.setAttribute('type', type);
                this.classList.toggle('bi-eye-slash-fill');
                this.classList.toggle('bi-eye-fill');
            });
        }

        togglePasswordVisibility('nova_senha', 'toggleNovaSenha');
        togglePasswordVisibility('confirma_senha', 'toggleConfirmaSenha');

        const novaSenhaInput = document.getElementById('nova_senha');
        const confirmaSenhaInput = document.getElementById('confirma_senha');
        const confirmMessage = document.getElementById('confirm-message');

        const lengthCheck = document.getElementById('length');
        const uppercaseCheck = document.getElementById('uppercase');
        const lowercaseCheck = document.getElementById('lowercase');
        const numberCheck = document.getElementById('number');
        const specialCheck = document.getElementById('special');

        novaSenhaInput.addEventListener('input', () => {
            const pass = novaSenhaInput.value;
            // Valida o comprimento
            if (pass.length >= 8) setValid(lengthCheck); else setInvalid(lengthCheck);
            // Valida letra maiúscula
            if (/[A-Z]/.test(pass)) setValid(uppercaseCheck); else setInvalid(uppercaseCheck);
            // Valida letra minúscula
            if (/[a-z]/.test(pass)) setValid(lowercaseCheck); else setInvalid(lowercaseCheck);
            // Valida número
            if (/[0-9]/.test(pass)) setValid(numberCheck); else setInvalid(numberCheck);
            // Valida caractere especial
            if (/[\W_]/.test(pass)) setValid(specialCheck); else setInvalid(specialCheck);

            checkPasswordsMatch();
        });

        confirmaSenhaInput.addEventListener('input', checkPasswordsMatch);

        function checkPasswordsMatch() {
            if (confirmaSenhaInput.value === "") {
                confirmMessage.textContent = "";
            } else if (novaSenhaInput.value === confirmaSenhaInput.value) {
                confirmMessage.textContent = "As senhas coincidem!";
                confirmMessage.className = 'form-text text-success';
            } else {
                confirmMessage.textContent = "As senhas não coincidem.";
                confirmMessage.className = 'form-text text-danger';
            }
        }
        
        function setValid(element) {
            element.classList.remove('invalid');
            element.classList.add('valid');
        }

        function setInvalid(element) {
            element.classList.remove('valid');
            element.classList.add('invalid');
        }
    </script>
</body>
</html>