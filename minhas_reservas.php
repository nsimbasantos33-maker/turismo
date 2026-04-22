<?php
include_once "./funcoes/sessao.php";
require_once "../turismo/conexao.php";
require_once "./classes/reservas.php";

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

$objReserva = new Reserva($conexao);
$todasReservas = $objReserva->listarPorCliente($_SESSION['id_usuario']);

$minhasReservas = array_filter($todasReservas, function ($reserva) {
    return $reserva['status'] !== 'Cancelada';
});
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Reservas | Palanca 360°</title>
    <link rel="stylesheet" href="./../turismo/css/principal.css">
    
    <style>
        :root {
            --primary: #d4a373;
            --accent: #bc6c25;
            --success-light: #e8f5e9;
            --success-text: #2e7d32;
            --pending-light: #fff3e0;
            --pending-text: #ef6c00;
            --danger: #e74c3c;
            --dark: #121212;
            --gray: #f1f3f5;
        }

        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        /* Bloqueio de Scroll */
        body.modal-open {
            overflow: hidden;
        }

        .container-reservas {
            padding: 60px 5%;
            max-width: 1300px;
            margin: 0 auto;
        }

        .header-secao {
            text-align: center;
            margin-bottom: 50px;
        }

        .titulo-pagina {
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .subtitulo {
            color: #888;
            font-size: 1.1rem;
        }

        .reservas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
        }

        .reserva-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            border: 1px solid #eee;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .reserva-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }

        .card-top-right {
            position: absolute;
            top: 25px;
            right: 25px;
            text-align: right;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .status-badge {
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }

        .status-Confirmada { background: var(--success-light); color: var(--success-text); }
        .status-Pendente { background: var(--pending-light); color: var(--pending-text); }

        .price-tag { display: block; }
        .price-label {
            display: block;
            font-size: 0.65rem;
            color: #aaa;
            text-transform: uppercase;
        }
        .price-value {
            font-size: 1.1rem;
            color: var(--dark);
        }

        .id-reserva {
            font-size: 0.75rem;
            color: var(--primary);
            margin-bottom: 5px;
            display: block;
        }

        .nome-pacote {
            font-size: 1.4rem;
            color: var(--dark);
            margin: 0 0 5px 0;
            max-width: 60%;
        }

        .destino-info {
            color: var(--accent);
            font-size: 0.9rem;
            margin-bottom: 25px;
            display: block;
        }

        .detalhes-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding-top: 20px;
            border-top: 1px solid #f8f9fa;
            margin-bottom: 25px;
        }

        .info-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #bbb;
            margin-bottom: 4px;
            display: block;
        }

        .info-valor {
            font-size: 0.95rem;
            color: #444;
        }

        .card-actions {
            display: flex;
            gap: 12px;
            margin-top: auto;
        }

        .btn-card {
            flex: 1;
            padding: 14px;
            border-radius: 50px;
            text-align: center;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s ease;
            cursor: pointer;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-detalhes { background: var(--gray); color: var(--dark); }
        .btn-cancelar { background: #fff0f0; color: var(--danger); }

        /* Toast Modal Customizado */
        .toast-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(4px);
        }

        .toast-box {
            background: white;
            padding: 25px;
            border-radius: 24px;
            width: 90%;
            max-width: 350px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .toast-title {
            font-size: 1.1rem;
            color: var(--dark);
            margin-bottom: 20px;
            display: block;
        }

        .toast-actions {
            display: flex;
            gap: 10px;
        }

        .btn-toast {
            flex: 1;
            padding: 12px;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 0.85rem;
        }

        .btn-sim { background: var(--danger); color: white; }
        .btn-nao { background: var(--gray); color: var(--dark); }

        @media (max-width: 480px) {
            .reservas-grid { grid-template-columns: 1fr; }
            .nome-pacote { max-width: 100%; margin-top: 40px; }
        }
    </style>
</head>

<body>
    <div id="cancelToast" class="toast-overlay">
        <div class="toast-box">
            <span class="toast-title">Tens a certeza que queres cancelar esta reserva?</span>
            <div class="toast-actions">
                <button id="confirmBtn" class="btn-toast btn-sim">Sim, cancelar</button>
                <button onclick="closeToast()" class="btn-toast btn-nao">Não</button>
            </div>
        </div>
    </div>

    <div class="container-reservas">
        <div class="header-secao">
            <h2 class="titulo-pagina">Minhas Viagens</h2>
            <p class="subtitulo">Acompanhe seus próximos destinos</p>
        </div>

        <?php if (empty($minhasReservas)): ?>
            <div style="text-align: center; padding: 80px; background: white; border-radius: 30px;">
                <h3 style="color: #ccc;">Nenhuma reserva ativa.</h3>
                <a href="index.php" style="color: var(--accent); text-decoration: none;">Explorar</a>
            </div>
        <?php else: ?>
            <div class="reservas-grid">
                <?php foreach ($minhasReservas as $reserva): ?>
                    <div class="reserva-card">
                        <div class="card-top-right">
                            <span class="status-badge status-<?php echo $reserva['status']; ?>">
                                <?php echo $reserva['status']; ?>
                            </span>
                            <div class="price-tag">
                                <span class="price-label">Total</span>
                                <span class="price-value"><?php echo number_format($reserva['valor_total'], 2, ',', '.'); ?> Kz</span>
                            </div>
                        </div>

                        <span class="id-reserva">RESERVA <?php echo $reserva['id_reservas']; ?></span>
                        <h3 class="nome-pacote"><?php echo htmlspecialchars($reserva['pacote_nome']); ?></h3>
                        <span class="destino-info">
                            <i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($reserva['destino']); ?>
                        </span>

                        <div class="detalhes-info">
                            <div class="info-item">
                                <span class="info-label">Partida</span>
                                <span class="info-valor"><?php echo date('d/m/Y', strtotime($reserva['data_inicio'])); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Grupo</span>
                                <span class="info-valor"><?php echo $reserva['quantidade_pessoas']; ?> Pessoa(s)</span>
                            </div>
                        </div>

                        <div class="card-actions">
                            <a href="detalhes_reserva.php?id=<?php echo $reserva['id_reservas']; ?>" class="btn-card btn-detalhes">
                                <i class="fa-solid fa-circle-info"></i> Detalhes
                            </a>
                            <button onclick="openToast(<?php echo $reserva['id_reservas']; ?>)" class="btn-card btn-cancelar">
                                <i class="fa-solid fa-xmark"></i> Cancelar
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const toast = document.getElementById('cancelToast');
        const confirmBtn = document.getElementById('confirmBtn');

        function openToast(id) {
            toast.style.display = 'flex';
            document.body.classList.add('modal-open'); // Bloqueia o scroll
            confirmBtn.onclick = function() {
                window.location.href = "processar_cancelamento.php?id=" + id;
            };
        }

        function closeToast() {
            toast.style.display = 'none';
            document.body.classList.remove('modal-open'); // Libera o scroll
        }

        // Fecha o toast se clicar fora da box
        window.onclick = function(event) {
            if (event.target == toast) {
                closeToast();
            }
        }
    </script>
</body>
</html>