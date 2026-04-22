<?php
session_start();

require_once '../turismo/conexao.php';
require_once '../turismo/classes/autenticacao.php';

$mensagem_erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = new Usuario($conexao);

    $identificador = isset($_POST['identificador']) ? $_POST['identificador'] : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

    if (!empty($identificador)) {
        $resultado = $usuario->entrar($identificador, $senha);

        if ($resultado) {
            header("Location: " . $resultado['destino']);
            exit();
        } else {
            $mensagem_erro = "Dados incorretos! Verifique os dados introduzidos.";
        }
    } else {
        $mensagem_erro = "Por favor, preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-ao">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Palanca Negra 360°</title>
    <link rel="stylesheet" href="./../turismo/css/login.css">
    <link rel="stylesheet" href="./../turismo/css/principal.css">
</head>

<body>
    <div class="split-screen">
        <div class="left-side">
            <h1>Palanca Negra<br>360°</h1>
            <p>Explore o coração de Angola.</p>
        </div>

        <div class="right-side">
            <div class="login-card">
                <h2>Login</h2>
                <p class="subtitle">Introduza as suas credenciais para aceder.</p>

                <?php if ($mensagem_erro !== ""): ?>
                    <div class="alert"><?php echo $mensagem_erro; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="input-group">
                        <input type="text" name="identificador" placeholder="Usuário ou E-mail" required>
                    </div>

                    <div class="input-group">
                        <input type="password" name="senha" id="senha" placeholder="Palavra-passe" required>
                        <i class="fa-solid fa-eye toggle-password" id="btn-senha" onclick="togglePassword()"></i>
                    </div>

                    <button type="submit">Entrar no Sistema</button>
                </form>

                <div class="footer-links">
                    <p>Não tem uma conta? <a href="criar_conta.php">Criar conta</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('senha');
            const icon = document.getElementById('btn-senha');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>