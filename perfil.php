<?php
include_once "./funcoes/sessao.php";

// Redireciona se não estiver logado
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit;
}

// Preparação das iniciais para o avatar grande
$nome_completo = $_SESSION['nome'];
$partes_nome = explode(" ", $nome_completo);
$primeira_letra = mb_substr($partes_nome[0], 0, 1);
$ultima_letra = (count($partes_nome) > 1) ? mb_substr(end($partes_nome), 0, 1) : "";
$iniciais = strtoupper($primeira_letra . $ultima_letra);
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil | Palanca 360°</title>
    <link rel="stylesheet" href="./../turismo/css/pagina-inicial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #d4a373;
            /* Cor de destaque baseada em tons de terra/Angola */
            --accent: #bc6c25;
            --dark: #1a1a1a;
            --glass: rgba(255, 255, 255, 0.95);
        }

        body {
            background: #f4f4f4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .profile-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            background: url('imagens/bg-perfil.jpg') no-repeat center center/cover;
            position: relative;
        }

        .profile-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
        }

        .profile-card {
            background: var(--glass);
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .profile-header {
            margin-bottom: 30px;
        }

        .big-avatar {
            width: 100px;
            height: 100px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0 auto 20px;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .profile-info {
            text-align: left;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .info-group {
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .info-group:last-child {
            border-bottom: none;
        }

        .label {
            display: block;
            font-size: 0.8rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .value {
            display: block;
            font-size: 1.1rem;
            color: var(--dark);
            font-weight: 600;
        }

        .profile-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-main {
            background: var(--primary);
            color: white;
        }

        .btn-main:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 2px solid #ddd;
            color: #666;
        }

        .btn-outline:hover {
            background: #eee;
            color: var(--dark);
        }

        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <a href="index.php" class="back-home">
        <i class="fa-solid fa-arrow-left"></i> Voltar ao Início
    </a>

    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="big-avatar">
                    <?php echo $iniciais; ?>
                </div>
                <h2>Olá, <?php echo explode(" ", $_SESSION['nome'])[0]; ?>!</h2>
                <p style="color: #666;">Bem-vindo ao seu painel pessoal.</p>
            </div>

            <div class="profile-info">
                <div class="info-group">
                    <span class="label">Nome Completo</span>
                    <span class="value"><?php echo $_SESSION['nome']; ?></span>
                </div>
                <div class="info-group">
                    <span class="label">E-mail</span>
                    <span class="value"><?php echo isset($_SESSION['email']) ? $_SESSION['email'] : 'Não informado'; ?></span>
                </div>
                <div class="info-group">
                    <span class="label">Status da Conta</span>
                    <span class="value" style="color: #2ecc71;"><i class="fa-solid fa-circle-check"></i> Ativa</span>
                </div>
            </div>

            <div class="profile-actions">
                <a href="editar-perfil.php" class="btn btn-main">
                    <i class="fa-solid fa-user-pen"></i> Editar Perfil
                </a>
                <a href="terminar_sessao.php" class="btn btn-outline" style="color: #e74c3c; border-color: #fadbd8;">
                    <i class="fa-solid fa-right-from-bracket"></i> Terminar Sessão
                </a>
            </div>
        </div>
    </div>

    <footer style="background: #0a0a0a; color: white; padding: 20px; text-align: center; font-size: 0.8rem;">
        <p>&copy; 2026 Palanca Negra 360°. Todos os direitos reservados.</p>
    </footer>

</body>

</html>