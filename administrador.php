<?php
require_once "./funcoes/verificar_adm.php";
require_once "./funcoes/sessao.php";
require_once "../turismo/conexao.php";
require_once "./classes/clientes.php";
require_once "./classes/reservas.php";

verificarAdmin();

$objCliente = new Cliente($conexao);
$objReserva = new Reserva($conexao);

// Lógica para confirmar pagamento
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'confirmar_pagamento') {
    header('Content-Type: application/json');
    $id_res = intval($_POST['id_reserva']);
    $resultado = $objReserva->atualizarStatus($id_res, 'Confirmada');
    echo json_encode(['status' => $resultado ? 'success' : 'error']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'criar_cliente') {
    header('Content-Type: application/json');
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $nacionalidade = $_POST['nacionalidade'];
    $genero = $_POST['genero'];
    $tipo = $_POST['tipo'];
    $resultado = $objCliente->criar($nome, $email, $senha, $telefone, $nacionalidade, $genero, $tipo);
    echo json_encode(['status' => $resultado ? 'success' : 'error']);
    exit;
}

$listaClientes = $objCliente->listarTodos();

$sqlRes = "SELECT r.*, c.nome AS nome_cliente, p.destino AS provincia, p.nome AS tipo_local 
           FROM reservas r 
           JOIN clientes c ON r.clientes_id_clientes = c.id_clientes 
           JOIN pacote_viagem p ON r.pacote_viagem_id_pacote_viagem = p.id_pacote_viagem 
           ORDER BY r.id_reservas DESC";
$resReservas = $conexao->query($sqlRes);
$listaReservas = $resReservas ? $resReservas->fetch_all(MYSQLI_ASSOC) : [];

$totalFaturamento = 0;
foreach ($listaReservas as $r) {
    if ($r['status'] == 'Confirmada') $totalFaturamento += $r['valor_total'];
}

$contagemNacionais = 0;
$contagemInternacionais = 0;
foreach ($listaClientes as $c) {
    $t = isset($c['tipo']) ? trim(strtolower($c['tipo'])) : '';
    if ($t == 'nacional') $contagemNacionais++;
    elseif ($t == 'internacional') $contagemInternacionais++;
}
?>
<!DOCTYPE html>
<html lang="pt-ao">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master ADM | Palanca Negra 360°</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../turismo/css/administrador.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .stat-card h3 {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .stat-card .value {
            font-size: 26px;
            font-weight: 700;
            color: #002d4b;
        }

        .sidebar a.active {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            color: #fff !important;
        }

        .btn-acao {
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            color: white;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-ver {
            background: #002d4b;
        }

        .btn-confirmar {
            background: #10b981;
        }

        .btn-apagar {
            background: #ff4d4d;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-pendente {
            background: #fff9e6;
            color: #bc6c25;
        }

        .badge-pago {
            background: #eafaf1;
            color: #2ecc71;
        }
    </style>
</head>

<body>

    <div id="toast">Operação realizada com sucesso!</div>

    <div class="modal" id="modalDetalhes">
        <div class="modal-content">
            <h3>Detalhes do Registro</h3><br>
            <div id="corpoDetalhes" class="modal-detalhes-corpo"></div>
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="btn btn-primary" onclick="closeM('modalDetalhes')">Fechar</button>
            </div>
        </div>
    </div>

    <div class="modal" id="modalCliente">
        <div class="modal-content">
            <h3>Novo Registro de Cliente</h3><br>
            <form id="formCliente">
                <input type="hidden" name="acao" value="criar_cliente">
                <div class="form-grid">
                    <div style="grid-column: span 2;" class="form-group"><label>Nome</label><input type="text" name="nome" required></div>
                    <div class="form-group"><label>Gênero</label><select name="genero">
                            <option>Masculino</option>
                            <option>Feminino</option>
                        </select></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Senha</label><input type="password" name="senha" required></div>
                    <div class="form-group"><label>Telefone</label><input type="tel" name="telefone" required></div>
                    <div class="form-group"><label>Nacionalidade</label><input type="text" name="nacionalidade" required></div>
                    <div class="form-group"><label>Tipo</label><select name="tipo">
                            <option value="Nacional">Nacional</option>
                            <option value="Internacional">Internacional</option>
                        </select></div>
                </div>
                <div style="margin-top:20px; text-align:right;">
                    <button type="button" class="btn" onclick="closeM('modalCliente')">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <aside class="sidebar">
        <h2>PALANCA<span>360</span></h2><br>
        <a onclick="nav('dash')" id="m-dash" class="active">Dashboard</a>
        <a onclick="nav('util')" id="m-util">Clientes</a>
        <a onclick="nav('reservas')" id="m-reservas">Reservas</a>
        <a onclick="nav('pagamentos')" id="m-pagamentos">Pagamentos</a>
        <a href="terminar_sessao.php" style="margin-top: auto; color: #ff4d4d; text-decoration: none; padding: 10px; display: block;">Sair</a>
    </aside>

    <main class="main-content">
        <section id="dash" class="tab-content active">
            <h1>Balanço Geral do Sistema</h1>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Usuários Ativos</h3>
                    <div class="value"><?php echo count($listaClientes); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Reservas</h3>
                    <div class="value"><?php echo count($listaReservas); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Faturamento (Confirmado)</h3>
                    <div class="value"><?php echo number_format($totalFaturamento, 2, ',', '.'); ?> Kz</div>
                </div>
                <div class="stat-card">
                    <h3>Nacionais</h3>
                    <div class="value"><?php echo $contagemNacionais; ?></div>
                </div>
            </div>

            <div class="charts-grid">
                <div class="card">
                    <h4>Reservas por Categoria</h4>
                    <div class="chart-container"><canvas id="c1"></canvas></div>
                </div>
                <div class="card">
                    <h4>Origem dos Turistas</h4>
                    <div class="chart-container"><canvas id="c2"></canvas></div>
                </div>
            </div>

            <div class="card">
                <h4>Últimos Clientes Registrados</h4>
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Nacionalidade</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($listaClientes, 0, 5) as $cli): ?>
                            <tr>
                                <td><strong><?php echo $cli['nome']; ?></strong></td>
                                <td><?php echo $cli['email']; ?></td>
                                <td><?php echo $cli['nacionalidade'] ?? 'N/A'; ?></td>
                                <td><button class="btn-acao btn-ver" onclick='verDados(<?php echo json_encode($cli); ?>)'>Ver</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="util" class="tab-content">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h1>Gestão de Clientes</h1>
                <button class="btn btn-primary" onclick="openM('modalCliente')">+ Novo Registro</button>
            </div>
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Gênero</th>
                            <th>Email</th>
                            <th>Nacionalidade</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listaClientes as $cli): ?>
                            <tr>
                                <td><strong><?php echo $cli['nome']; ?></strong></td>
                                <td><?php echo $cli['genero'] ?? 'N/A'; ?></td>
                                <td><?php echo $cli['email']; ?></td>
                                <td><?php echo $cli['nacionalidade'] ?? 'N/A'; ?></td>
                                <td>
                                    <button class="btn-acao btn-ver" onclick='verDados(<?php echo json_encode($cli); ?>)'>Detalhes</button>
                                    <button class="btn-acao btn-apagar" onclick="apagar('cliente', <?php echo $cli['id_clientes']; ?>)">Apagar</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="reservas" class="tab-content">
            <h1>Gestão de Reservas</h1>
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Província</th>
                            <th>Data</th>
                            <th>Preço</th>
                            <th>Status</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listaReservas as $res): ?>
                            <tr>
                                <td><?php echo $res['nome_cliente']; ?></td>
                                <td><?php echo $res['provincia']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($res['data_reserva'])); ?></td>
                                <td><?php echo number_format($res['valor_total'], 2, ',', '.'); ?> Kz</td>
                                <td><span class="badge <?php echo $res['status'] == 'Confirmada' ? 'badge-pago' : 'badge-pendente'; ?>"><?php echo $res['status']; ?></span></td>
                                <td><button class="btn-acao btn-apagar" onclick="apagar('reserva', <?php echo $res['id_reservas']; ?>)">Apagar</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="pagamentos" class="tab-content">
            <h1>Confirmação de Pagamentos</h1>
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Valor</th>
                            <th>Status</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $pendentes = 0;
                        foreach ($listaReservas as $res):
                            if ($res['status'] == 'Pendente'):
                                $pendentes++;
                        ?>
                                <tr>
                                    <td>#<?php echo $res['id_reservas']; ?></td>
                                    <td><?php echo $res['nome_cliente']; ?></td>
                                    <td><strong><?php echo number_format($res['valor_total'], 2, ',', '.'); ?> Kz</strong></td>
                                    <td><span class="badge badge-pendente">Aguardando</span></td>
                                    <td>
                                        <button class="btn-acao btn-confirmar" onclick="confirmarPagamento(<?php echo $res['id_reservas']; ?>)">Confirmar Recebimento</button>
                                    </td>
                                </tr>
                        <?php
                            endif;
                        endforeach;
                        if ($pendentes == 0) echo "<tr><td colspan='5' style='text-align:center;'>Nenhum pagamento pendente no momento.</td></tr>";
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        function nav(id) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.sidebar a').forEach(el => el.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            document.getElementById('m-' + id).classList.add('active');
        }

        function openM(id) {
            document.getElementById(id).style.display = 'flex';
        }

        function closeM(id) {
            document.getElementById(id).style.display = 'none';
        }

        function verDados(obj) {
            let h = "";
            for (let k in obj) {
                if (k !== 'senha') h += `<p><strong>${k.toUpperCase()}:</strong> ${obj[k]}</p>`;
            }
            document.getElementById('corpoDetalhes').innerHTML = h;
            openM('modalDetalhes');
        }

        function confirmarPagamento(id) {
            if (confirm("Deseja confirmar o recebimento deste pagamento? A reserva será validada.")) {
                const fd = new FormData();
                fd.append('acao', 'confirmar_pagamento');
                fd.append('id_reserva', id);

                fetch(window.location.href, {
                        method: 'POST',
                        body: fd
                    })
                    .then(r => r.json()).then(d => {
                        if (d.status === 'success') {
                            alert("Pagamento confirmado com sucesso!");
                            location.reload();
                        }
                    });
            }
        }

        function apagar(t, id) {
            if (confirm("Confirmar exclusão?")) {
                fetch(`./funcoes/apagar_registro.php?tipo=${t}&id=${id}`)
                    .then(r => r.json()).then(d => {
                        if (d.status === 'success') location.reload();
                    });
            }
        }

        document.getElementById('formCliente').onsubmit = function(e) {
            e.preventDefault();
            fetch(window.location.href, {
                    method: 'POST',
                    body: new FormData(this)
                })
                .then(r => r.json()).then(d => {
                    if (d.status === 'success') location.reload();
                });
        };

        window.onload = () => {
            new Chart(document.getElementById('c1'), {
                type: 'bar',
                data: {
                    labels: ['Reservas'],
                    datasets: [{
                        label: 'Total',
                        data: [<?php echo count($listaReservas); ?>],
                        backgroundColor: '#fe0049'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
            new Chart(document.getElementById('c2'), {
                type: 'doughnut',
                data: {
                    labels: ['Nacionais', 'Internacionais'],
                    datasets: [{
                        data: [<?php echo $contagemNacionais; ?>, <?php echo $contagemInternacionais; ?>],
                        backgroundColor: ['#10b981', '#002d4b']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        };
    </script>
</body>

</html>