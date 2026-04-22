<?php
// Conexão e Classe
require_once '../turismo/conexao.php';
require_once '../turismo/classes/autenticacao.php';

$mensagem = ""; 
$tipo_mensagem = ""; 

if (isset($_POST['enviar'])) {
    $usuario = new Usuario($conexao);

    $dados_cliente = [
        'nome'            => $_POST['name'],
        'email'           => $_POST['email'],
        'senha'           => $_POST['senha'],
        'telefone'        => $_POST['telefone'],
        'data_nascimento' => $_POST['data_nascimento'],
        'identificacao'   => $_POST['identificacao'],
    ];

    $resultado = $usuario->criar_conta($dados_cliente);

    if ($resultado === true) {
        $mensagem = "Cadastro realizado com sucesso! Redirecionando...";
        $tipo_mensagem = "sucesso";
        header("Refresh: 2; url=entrar.php");
    } else {
        $mensagem = "Erro: " . $resultado;
        $tipo_mensagem = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palanca Negra 360° | Criar Conta</title>
    <link rel="stylesheet" href="./../turismo/css/criar-conta.css">
    <link rel="stylesheet" href="./../turismo/css/principal.css">

     
</head>

<body>
    <div class="split-screen">
        <div class="left-side">
            <h1>Junte-se a nós</h1>
            <p>Descubra as maravilhas de Angola em 360°.</p>
        </div>

        <div class="right-side">
            <div class="login-card">
                <h2>Criar Conta</h2>
                <p class="subtitle">Preencha os dados abaixo para se registar</p>

                <?php if ($mensagem !== ""): ?>
                    <div class="mensagem <?php echo $tipo_mensagem; ?>">
                        <?php echo $mensagem; ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="">
                    <div class="input-group">
                        <input type="text" name="name" placeholder="Nome Completo" maxlength="150" required>
                    </div>

                    <div class="input-group">
                        <input type="email" name="email" placeholder="E-mail" maxlength="50" required>
                    </div>

                    <div class="input-group">
                        <input type="password" name="senha" placeholder="Senha" required>
                    </div>

                    <div class="input-group">
                        <input type="date" name="data_nascimento" title="Data de Nascimento" required>
                    </div>

                    <div class="input-group">
                        <input type="text" name="identificacao" placeholder="Número do BI" maxlength="45" required>
                    </div>

                    <div class="input-group">
                        <input type="text" name="telefone" placeholder="Telefone" maxlength="15" required>
                    </div>

                    <button type="submit" name="enviar">CADASTRAR</button>
                </form>

                <div class="footer-links">
                    <p>Já tem uma conta? <a href="entrar.php">Faça login</a></p>
                </div>
            </div>
        </div>
    </div>
</body> 

</html>