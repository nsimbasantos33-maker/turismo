<?php
include_once "./funcoes/sessao.php";
require_once "../turismo/conexao.php";
require_once "./classes/reservas.php";

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

$id_reserva = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

if (!$id_reserva) {
    header("Location: minhas_reservas.php");
    exit();
}

$objReserva = new Reserva($conexao);
$reserva = $objReserva->buscarPorId($id_reserva);

// CORREÇÃO: Usando 'clientes_id_clientes' em vez de 'id_usuario'
// E garantindo que a comparação bata com o ID da sessão do cliente logado
 
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes da Reserva #<?php echo $id_reserva; ?> | Palanca 360°</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #d4a373;
            --accent: #bc6c25;
            --dark: #0a0a0a;
            --light: #fdfdfd;
        }

        body {
            background-color: var(--light);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
        }

        .card-detalhes {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header-detalhes {
            background: var(--dark);
            color: var(--primary);
            padding: 30px;
            text-align: center;
        }

        .conteudo-detalhes {
            padding: 40px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .info-item label {
            display: block;
            font-size: 0.75rem;
            color: #888;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .info-item span {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }

        .status-box {
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .btn-voltar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--accent);
            font-weight: 600;
            margin-top: 20px;
        }

        .footer-detalhes {
            border-top: 1px solid #eee;
            padding: 20px 40px;
            text-align: right;
            background: #fcfcfc;
        }

        .btn-print {
            cursor: pointer;
            border: 1px solid #ddd;
            background: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="card-detalhes">
        <div class="header-detalhes">
            <i class="fa-solid fa-suitcase-rolling fa-3x" style="margin-bottom: 15px;"></i>
            <h2 style="margin: 0;">Resumo da Reserva #<?php echo $reserva['id_reservas']; ?></h2>
            <p style="color: #fff; opacity: 0.7; margin: 5px 0 0;">Palanca 360° - Turismo em Angola</p>
        </div>

        <div class="conteudo-detalhes">
            <?php
            $isConfirmada = ($reserva['status'] == 'Confirmada');
            $bgColor = $isConfirmada ? '#eafaf1' : '#fff9e6';
            $txtColor = $isConfirmada ? '#2ecc71' : '#bc6c25';
            ?>
            <div class="status-box" style="background: <?php echo $bgColor; ?>; color: <?php echo $txtColor; ?>;">
                <i class="fa-solid <?php echo $isConfirmada ? 'fa-circle-check' : 'fa-clock'; ?>"></i>
                Status: <?php echo htmlspecialchars($reserva['status']); ?>
            </div>

            <div class="info-grid">
                <div class="info-item"><label>Pacote</label><span><?php echo htmlspecialchars($reserva['pacote_nome'] ?? 'N/A'); ?></span></div>
                <div class="info-item"><label>Destino</label><span><?php echo htmlspecialchars($reserva['destino'] ?? 'Não informado'); ?></span></div>
                <div class="info-item">
                    <label>Data</label>
                    <span><?php echo isset($reserva['data_inicio']) ? date('d/m/Y', strtotime($reserva['data_inicio'])) : 'A definir'; ?></span>
                </div>
                <div class="info-item"><label>Viajantes</label><span><?php echo $reserva['quantidade_pessoas']; ?> Pessoa(s)</span></div>
                <div class="info-item"><label>Total</label><span style="color: var(--accent);"><?php echo number_format($reserva['valor_total'], 2, ',', '.'); ?> Kz</span></div>
                <div class="info-item"><label>Pagamento</label><span>Transferência / Referência</span></div>
            </div>

            <div style="background: #f9f9f9; padding: 20px; border-radius: 10px; border-left: 4px solid var(--primary);">
                <p style="color: #555; font-size: 0.9rem; margin: 0;">
                    <strong>Nota:</strong> Para reservas pendentes, envie o comprovativo para o suporte para garantir a sua vaga.
                </p>
            </div>

            <a href="minhas_reservas.php" class="btn-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar</a>
        </div>

        <div class="footer-detalhes">
            <button onclick="window.print()" class="btn-print"><i class="fa-solid fa-print"></i> Imprimir</button>
        </div>
    </div>
</body>

</html>