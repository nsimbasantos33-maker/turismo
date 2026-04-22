<?php
include_once "./funcoes/sessao.php";
require_once "../turismo/conexao.php";
require_once "./classes/pacotes.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Corrigido: Usando $conexao (que vem do conexao.php) e instanciando o objeto corretamente
$objPacotes = new Pacotes($conexao);
$dados = $objPacotes->buscarPorId($id);

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: entrar.php?erro=faca_login");
    exit();
}

if (!$dados) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($dados['nome']); ?> | Palanca 360°</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./../turismo/css/pagina-inicial.css">

    <style>
        :root {
            --primary: #d4a373;
            --accent: #bc6c25;
        }

        .hero-detalhes {
            height: 60vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('imagens/bg-geral.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .container-detalhes {
            padding: 50px 8%;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
        }

        .reserva-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 20px;
            border: 1px solid #eee;
        }

        .btn-reservar {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            border: none;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-reservar:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container-detalhes {
                grid-template-columns: 1fr;
            }

            .hero-detalhes {
                height: 40vh;
            }
        }
    </style>
</head>

<body>

    <section class="hero-detalhes">
        <div>
            <span style="letter-spacing: 3px; font-weight: 600; text-transform: uppercase;">
                <?php echo htmlspecialchars($dados['destino']); ?>, Angola
            </span>
            <h1 style="font-size: 3.5rem; margin-top: 10px;"><?php echo htmlspecialchars($dados['nome']); ?></h1>
        </div>
    </section>

    <div class="container-detalhes">
        <main>
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 20px;">
                Sobre este destino
            </h2>
            <p style="line-height: 1.8; color: #444; font-size: 1.1rem; text-align: justify;">
                <?php echo nl2br(htmlspecialchars($dados['descricao'])); ?>
            </p>

            <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">

            <h3 style="margin-bottom: 15px;"><i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> O que esperar</h3>
            <p style="color: #666; line-height: 1.6;">
                <?php echo !empty($dados['detalhes_destino']) ? nl2br(htmlspecialchars($dados['detalhes_destino'])) : "Prepare-se para uma experiência inesquecível em solo angolano."; ?>
            </p>
        </main>

        <aside>
            <div class="reserva-card">
                <h3 style="margin-top:0; border-bottom: 2px solid var(--primary); padding-bottom: 10px; margin-bottom: 20px;">
                    Informações da Viagem
                </h3>

                <div style="margin-bottom: 15px;">
                    <p style="margin: 5px 0;"><i class="fa-solid fa-calendar-days" style="width: 25px; color: var(--primary);"></i>
                        <strong>Data:</strong> <?php echo date('d/m/Y', strtotime($dados['data_inicio'])); ?>
                    </p>
                    <p style="margin: 5px 0;"><i class="fa-solid fa-clock" style="width: 25px; color: var(--primary);"></i>
                        <strong>Duração:</strong> <?php echo htmlspecialchars($dados['duracao']); ?>
                    </p>
                    <p style="margin: 5px 0;"><i class="fa-solid fa-users" style="width: 25px; color: var(--primary);"></i>
                        <strong>Vagas:</strong> <?php echo intval($dados['vagas_disponiveis']); ?> restantes
                    </p>
                    <p style="margin: 5px 0; font-size: 1.2rem; color: var(--accent);">
                        <strong>Preço:</strong> Kz <?php echo number_format($dados['preco'], 2, ',', '.'); ?>
                    </p>
                </div>

                <form action="processar_reserva.php" method="POST">
                    <input type="hidden" name="id_pacote" value="<?php echo $dados['id_pacote_viagem']; ?>">

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; margin-bottom:5px; font-weight:bold;">Pessoas:</label>
                        <input type="number" name="quantidade" value="1" min="1" max="<?php echo $dados['vagas_disponiveis']; ?>" style="width:100%; padding:10px; border-radius:5px; border:1px solid #ddd;">
                    </div>

                    <button type="submit" class="btn-reservar">
                        <i class="fa-solid fa-ticket"></i> Reservar Agora
                    </button>
                </form>

                <p style="font-size: 0.75rem; color: #888; margin-top: 15px; text-align: center;">
                    * Cancelamento gratuito até 48h antes da partida.
                </p>
            </div>
        </aside>
    </div>

    <footer style="margin-top: 50px; padding: 30px; text-align: center; background: #f9f9f9; border-top: 1px solid #eee;">
        <a href="index.php" style="color: var(--accent); text-decoration: none; font-weight: bold;">
            ← Voltar para a lista de destinos
        </a>
    </footer>

</body>

</html>