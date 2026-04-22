<?php
include_once "./funcoes/sessao.php";
require_once '../turismo/conexao.php';
require_once './classes/pacotes.php';

$termo = isset($_GET['q']) ? $_GET['q'] : '';
$Pacotes = new Pacotes($conexao);
$resultados = [];

if (!empty($termo)) {
    $resultados = $Pacotes->pesquisarPorProvincia($termo);
}

// Mapeamento de imagens para usar como fundo caso o pacote não tenha imagem própria
$mapeamentoImagens = [
    "Bengo"           => "BarradoDande bengo.jpg",
    "Benguela"        => "cristoRei buenguela.jpg",
    "Bié"             => "complexoturisticodechicava bié.jpg",
    "Cabinda"         => "florestamaiombe.jpeg",
    "Cuanza Norte"    => "quedadecalandula.jpg",
    "Cuanza Sul"      => "rapidodokwanza.jpg",
    "Cunene"          => "memorialosoldadodesconhecido.webp",
    "Huambo"          => "albufeiradoGove huambo.jpg",
    "Huíla"           => "fendadatundavala.jpeg",
    "Luanda"          => "ilhadeluanda.jpeg",
    "Lunda Norte"     => "lagoacarumbo.jpg",
    "Lunda Sul"       => "quedadoriochiumbe.jpeg",
    "Malanje"         => "pedrasdepungoandongo.jpg",
    "Namibe"          => "desertodonamibe.jpg",
    "Moxico"          => "albufeiradokuando.jpeg",
    "Uíge"            => "grutasdonzenzo.jpeg",
    "Zaire"           => "FozdoRioCongo zaire.jpg",
    "Cuando Cubango"  => "parquedoiona.jpg"
];

$iniciais = "";
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    $nome_completo = $_SESSION['nome'];
    $partes_nome = explode(" ", $nome_completo);
    $primeira_letra = mb_substr($partes_nome[0], 0, 1);
    $ultima_letra = (count($partes_nome) > 1) ? mb_substr(end($partes_nome), 0, 1) : "";
    $iniciais = strtoupper($primeira_letra . $ultima_letra);
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados para: <?php echo htmlspecialchars($termo); ?> | Palanca 360°</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./../turismo/css/pagina-inicial.css">
    <style>
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding: 40px 8%;
        }

        .package-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
        }

        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .pkg-img {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .pkg-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .price-tag {
            color: var(--primary);
            font-weight: 800;
            font-size: 1.25rem;
        }

        .btn-ver-mais {
            background: var(--accent);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.3s;
            text-align: center;
        }

        .btn-ver-mais:hover {
            background: var(--primary);
            transform: scale(1.02);
        }
    </style>
</head>

<body>

    <header style="background: white; padding: 20px 8%; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; position: sticky; top: 0; z-index: 1000;">
        <h1 style="font-size: 1.5rem; color: #333;">PALANCA<span style="color: var(--primary);">360°</span></h1>
        <nav style="display: flex; gap: 30px; align-items: center;">
            <a href="index.php" style="text-decoration: none; color: #333; font-weight: 600; font-size: 0.9rem;">
                <i class="fa-solid fa-house"></i> INÍCIO
            </a>
        </nav>
    </header>

    <div style="padding: 60px 8% 20px; background: #f8fafc;">
        <h2 style="font-size: 2.2rem; font-family: 'Playfair Display', serif;">Resultados para: <span style="color: var(--primary);">"<?php echo htmlspecialchars($termo); ?>"</span></h2>
        <p style="color: #64748b; font-size: 1.1rem;"><?php echo count($resultados); ?> pacotes encontrados para a sua próxima aventura.</p>
    </div>

    <section class="results-grid">
        <?php if (!empty($resultados)): ?>
            <?php foreach ($resultados as $pacote):
                $provincia = $pacote['cidade']; // Pega o nome da província do pacote
                $imgProvincia = isset($mapeamentoImagens[$provincia]) ? $mapeamentoImagens[$provincia] : "miradourodalua.jpg";
            ?>
                <div class="package-card">
                    <div class="pkg-img" style="background-image: 
                        url('imagens/pacotes/p<?php echo $pacote['id_pacote_viagem']; ?>.jpg'), 
                        url('imagens/<?php echo $imgProvincia; ?>'),
                        url('imagens/miradourodalua.jpg');">
                    </div>

                    <div class="pkg-content">
                        <span style="font-size: 0.75rem; color: var(--primary); text-transform: uppercase; font-weight: 800; letter-spacing: 1px;">
                            <i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($pacote['cidade']); ?>
                        </span>

                        <h3 style="margin: 10px 0; font-size: 1.3rem; color: #1e293b;"><?php echo htmlspecialchars($pacote['nome']); ?></h3>

                        <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 20px; line-height: 1.5;">
                            <?php echo mb_strimwidth(htmlspecialchars($pacote['descricao']), 0, 100, "..."); ?>
                        </p>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto;">
                            <span class="price-tag"><?php echo number_format($pacote['preco'], 2, ',', '.'); ?> Kz</span>
                            <a href="detalhes_pacote.php?id=<?php echo $pacote['id_pacote_viagem']; ?>" class="btn-ver-mais">
                                Ver Detalhes
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 100px 0;">
                <i class="fa-solid fa-face-frown" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 20px;"></i>
                <h3 style="color: #475569; font-size: 1.5rem;">Não encontramos pacotes para este destino.</h3>
                <p style="color: #94a3b8; margin-top: 10px;">Tente pesquisar por uma província diferente (ex: Namibe, Benguela).</p>
                <br><br>
                <a href="index.php" style="background: var(--primary); color: white; padding: 15px 30px; border-radius: 50px; text-decoration: none; font-weight: 700;">
                    Explorar outros destinos
                </a>
            </div>
        <?php endif; ?>
    </section>

    <footer style="margin-top: 60px; padding: 40px 8%; background: #0f172a; color: white; text-align: center;">
        <p style="opacity: 0.8; font-size: 0.9rem;">&copy; 2026 Palanca Negra 360° - Descubra a beleza de Angola.</p>
    </footer>

</body>

</html>