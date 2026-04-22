<?php
include_once "./funcoes/sessao.php";
require_once '../turismo/conexao.php';
require_once './classes/destinos.php';
require_once './classes/pacotes.php';

$id_destino = isset($_GET['id']) ? intval($_GET['id']) : 0;
$Destinos = new Destinos($conexao);
$Pacotes = new Pacotes($conexao);
$destino_atual = $Destinos->buscarPorId($id_destino);

if (!$destino_atual) { 
    header("Location: index.php"); 
    exit; 
}

$listaPacotes = $Pacotes->buscarPorDestinoID($id_destino);

$iniciais = "";
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    $partes_nome = explode(" ", $_SESSION['nome']);
    $iniciais = strtoupper(mb_substr($partes_nome[0], 0, 1) . (count($partes_nome) > 1 ? mb_substr(end($partes_nome), 0, 1) : ""));
}

$mapeamentoImagens = [
    "Uíge" => "grutasdonzenzo.jpeg", 
    "Luanda" => "ilhadeluanda.jpeg", 
    "Namibe" => "desertodonamibe.jpg", 
    "Huíla" => "fendadatundavala.jpeg"
];
$imagemBanner = $mapeamentoImagens[$destino_atual['cidade']] ?? "miradourodalua.jpg";
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($destino_atual['cidade']); ?> | Palanca 360°</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./../turismo/css/pagina-inicial.css">
    <style>
        .user-avatar { background: var(--primary); color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%; cursor: pointer; position: relative; }
        .user-modal { display: none; position: absolute; top: 55px; right: 0; background: white; min-width: 200px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-radius: 12px; z-index: 1000; border: 1px solid #eee; }
        .user-modal.show { display: block; }
        .user-modal a { display: flex; align-items: center; padding: 12px 20px; color: #333; text-decoration: none; }
        .package-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; padding: 40px 8%; }
        .package-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; flex-direction: column; }
        .extra-section { padding: 40px 8%; background: #fff; }
        .extra-section h2 { font-size: 1.8rem; margin-bottom: 20px; border-left: 5px solid var(--primary); padding-left: 15px; }
        .price-tag { font-size: 1.25rem; font-weight: 800; color: var(--primary); margin: 10px 0; }
        .btn-detalhes { display: block; text-align: center; background: #f8f9fa; padding: 12px; border-radius: 10px; text-decoration: none; color: #333; font-weight: 600; }
        .no-info-card { grid-column: 1 / -1; background: #f9f9f9; border: 2px dashed #ddd; padding: 40px; text-align: center; border-radius: 20px; color: #888; }
        .no-info-card i { font-size: 3rem; margin-bottom: 15px; display: block; }
    </style>
</head>
<body>

<header style="background: white; padding: 15px 8%; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee;">
    <h1>PALANCA<span style="color: var(--primary);">360°</span></h1>
    <nav style="display:flex; align-items:center; gap:20px;">
        <a href="index.php" style="text-decoration:none; color:#333;">INÍCIO</a>
        <?php if ($iniciais): ?>
            <div class="user-avatar" id="avatarBtn"><?php echo $iniciais; ?>
                <div class="user-modal" id="userModal">
                    <a href="perfil.php"><i class="fa-solid fa-user"></i> Perfil</a>
                    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php" style="text-decoration:none; color:#333; font-weight:600;">ENTRAR</a>
        <?php endif; ?>
    </nav>
</header>

<section style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('imagens/<?php echo $imagemBanner; ?>') center/cover; padding: 80px 8%; color: white; text-align: center;">
    <h2 style="font-size: 3rem;"><?php echo htmlspecialchars($destino_atual['cidade']); ?></h2>
    <p><?php echo htmlspecialchars($destino_atual['descricao']); ?></p>
</section>

<section class="extra-section">
    <h2>Pontos Turísticos</h2>
    <div class="package-grid" style="padding:0;">
        <?php if(!empty($destino_atual['pontos_turisticos'])): ?>
            <?php foreach(explode(';', $destino_atual['pontos_turisticos']) as $ponto): ?>
                <div class="package-card" style="padding:20px; border: 1px solid #eee;">
                    <strong><i class="fa-solid fa-camera"></i> <?php echo trim($ponto); ?></strong>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-info-card">
                <i class="fa-solid fa-map-pin"></i>
                <p>Sem informações sobre pontos turísticos disponíveis para este destino.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="extra-section" style="background:#fcfcfc;">
    <h2>Gastronomia Típica</h2>
    <?php if(!empty($destino_atual['gastronomia'])): ?>
        <div style="display:flex; gap:15px; flex-wrap:wrap;">
            <?php foreach(explode(';', $destino_atual['gastronomia']) as $prato): ?>
                <span style="background:var(--primary); color:white; padding:8px 20px; border-radius:20px; font-weight:600;"><i class="fa-solid fa-utensils"></i> <?php echo trim($prato); ?></span>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-info-card">
            <i class="fa-solid fa-plate-wheat"></i>
            <p>Ainda estamos a listar as delícias locais desta região.</p>
        </div>
    <?php endif; ?>
</section>

<section class="extra-section">
    <h2>Onde Ficar & Comer</h2>
    <div class="package-grid" style="padding:0;">
        <?php if(!empty($destino_atual['alojamento_restauracao'])): ?>
            <?php foreach(explode(';', $destino_atual['alojamento_restauracao']) as $local): ?>
                <div class="package-card" style="padding:20px; border:1px solid #eee;">
                    <strong><i class="fa-solid fa-hotel"></i> <?php echo trim($local); ?></strong>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-info-card">
                <i class="fa-solid fa-bed"></i>
                <p>Nenhuma recomendação de alojamento disponível para este local.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="extra-section">
    <h2>Planos de Viagem Disponíveis</h2>
    <main class="package-grid" style="padding:20px 0;">
        <?php if (!empty($listaPacotes)): ?>
            <?php foreach ($listaPacotes as $pacote): ?>
                <div class="package-card">
                    <div style="padding: 25px;">
                        <h3><?php echo htmlspecialchars($pacote['nome']); ?></h3>
                        <p style="font-size: 0.9rem; color: #666; margin: 10px 0;"><?php echo mb_strimwidth(htmlspecialchars($pacote['descricao']), 0, 100, "..."); ?></p>
                        <div class="price-tag"><?php echo number_format($pacote['preco'], 2, ',', '.'); ?> Kz</div>
                        <a href="detalhes_pacote.php?id=<?php echo $pacote['id_pacote_viagem']; ?>" class="btn-detalhes">Ver Itinerário</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-info-card">
                <i class="fa-solid fa-suitcase-rolling"></i>
                <p>De momento, não existem pacotes de viagem abertos para <?php echo htmlspecialchars($destino_atual['cidade']); ?>.</p>
            </div>
        <?php endif; ?>
    </main>
</section>

<footer style="background: #0a0a0a; color: white; padding: 20px; text-align: center;">
    &copy; 2026 Palanca Negra 360° - Descubra Angola
</footer>

<script>
    const btn = document.getElementById('avatarBtn');
    const modal = document.getElementById('userModal');
    if(btn) {
        btn.onclick = (e) => { 
            e.stopPropagation(); 
            modal.classList.toggle('show'); 
        }
    }
    window.onclick = () => modal?.classList.remove('show');
</script>
</body>
</html>