<?php
include_once "./funcoes/sessao.php";
require_once "../turismo/conexao.php";
require_once "./classes/reservas.php";

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

$id_reserva = isset($_GET['id']) ? intval($_GET['id']) : 0;

$objReserva = new Reserva($conexao);
$dados = $objReserva->buscarPorId($id_reserva);

if (!$dados || $dados['clientes_id_clientes'] != $_SESSION['id_usuario']) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento da Reserva | Palanca 360°</title>
    <link rel="stylesheet" href="./../turismo/css/pagina-inicial.css">
    <style>
        :root {
            --primary: #d4a373;
            --accent: #bc6c25;
            --success: #2ecc71;
            --bg-body: #f8f9fa;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container-pagamento {
            padding: 80px 20px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .card-pagamento {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .topo-pagamento {
            background: var(--primary);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .topo-pagamento h2 {
            margin: 15px 0 5px;
            font-size: 2rem;
        }

        .corpo-pagamento {
            padding: 50px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .secao-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .detalhes-reserva {
            background: #fdfaf7;
            padding: 30px;
            border-radius: 12px;
        }

        .detalhes-reserva h3 {
            margin-bottom: 20px;
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detalhes-reserva p {
            margin: 10px 0;
            color: #444;
            font-size: 1.05rem;
        }

        .preco-total {
            font-size: 1.8rem;
            color: var(--accent);
            font-weight: 800;
            margin-top: 20px !important;
        }

        .metodo-pagamento {
            border: 2px solid var(--primary);
            padding: 25px;
            border-radius: 12px;
            background: #fffcf9;
            height: fit-content;
        }

        .iban-box {
            background: #f1f1f1;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 1.1rem;
            margin: 15px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
            color: #333;
        }

        .btn-confirmar {
            grid-column: span 2;
            width: 100%;
            padding: 20px;
            background: var(--success);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            margin-top: 10px;
        }

        .btn-confirmar:hover {
            background: #27ae60;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        .alerta-pagamento {
            grid-column: span 2;
            font-size: 0.95rem;
            color: #777;
            text-align: center;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }

        @media (max-width: 850px) {
            .corpo-pagamento {
                grid-template-columns: 1fr;
            }

            .btn-confirmar,
            .alerta-pagamento {
                grid-column: span 1;
            }
        }
    </style>
</head>

<body>

    <div class="container-pagamento">
        <div class="card-pagamento">
            <div class="topo-pagamento">
                <i class="fa-solid fa-receipt fa-4x"></i>
                <h2>Resumo da Reserva #<?php echo $dados['id_reservas']; ?></h2>
                <p>Finalize o pagamento para confirmar a sua experiência no Palanca 360°</p>
            </div>

            <div class="corpo-pagamento">
                <div class="secao-info">
                    <div class="detalhes-reserva">
                        <h3><i class="fa-solid fa-plane-departure"></i> <?php echo htmlspecialchars($dados['pacote_nome']); ?></h3>
                        <p><strong>Titular:</strong> <?php echo htmlspecialchars($dados['cliente_nome']); ?></p>
                        <p><strong>Lugares:</strong> <?php echo $dados['quantidade_pessoas']; ?> Pessoa(s)</p>
                        <p class="preco-total">
                            Total: <?php echo number_format($dados['valor_total'], 2, ',', '.'); ?> Kz
                        </p>
                    </div>
                </div>

                <div class="secao-metodo">
                    <div class="metodo-pagamento">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <i class="fa-solid fa-university fa-2x" style="color: var(--accent);"></i>
                            <strong style="font-size: 1.1rem;">Transferência / Multicaixa</strong>
                        </div>

                        <p style="font-size: 0.9rem; color: #666;">Efetue o pagamento para o IBAN abaixo:</p>

                        <div class="iban-box">
                            <span id="iban-text">AO06 0000 0000 1234 5678 9012 3</span>
                            <i class="fa-regular fa-copy" style="cursor: pointer; color: var(--accent);" title="Copiar IBAN" onclick="copyIban()"></i>
                        </div>

                        <p style="font-size: 0.85rem; line-height: 1.6;">
                            <strong>Banco:</strong> BAI<br>
                            <strong>Titular:</strong> Palanca 360 Lda.
                        </p>
                    </div>
                </div>

                <a href="minhas_reservas.php" class="btn-confirmar">
                    <i class="fa-solid fa-check-circle"></i> Confirmar Pagamento Realizado
                </a>

                <div class="alerta-pagamento">
                    <p><i class="fa-solid fa-circle-info"></i> Envie o comprovativo via WhatsApp para agilizar a validação do seu status de "Pendente".</p>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="index.php" style="color: #666; text-decoration: none; font-weight: 500;">
                <i class="fa-solid fa-arrow-left"></i> Voltar para a Página Inicial
            </a>
        </div>
    </div>

    <script>
        function copyIban() {
            const iban = document.getElementById('iban-text').innerText;
            navigator.clipboard.writeText(iban).then(() => {
                alert("IBAN copiado com sucesso!");
            });
        }
    </script>

</body>

</html> 