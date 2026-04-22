<?php
include_once "./funcoes/sessao.php";
require_once '../turismo/conexao.php';
require_once './classes/destinos.php';
require_once './classes/Comentarios.php';

// Mapeamento de imagens reais por província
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

$Destinos = new Destinos($conexao);
$listaDestinos = $Destinos->listarTodosDestinos();
$ComentariosObj = new Comentarios($conexao);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'enviar_comentario') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $texto = $_POST['comentario'];

    if ($ComentariosObj->inserir($nome, $email, $texto)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}

$listaComentarios = $ComentariosObj->listarTodos();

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
    <title>Palanca Negra 360° | Explore Angola</title>
    <link rel="stylesheet" href="./../turismo/css/pagina-inicial.css">
    <link rel="stylesheet" href="./../turismo/css/principal.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* Estilos de Trava de Scroll */
        body.menu-open {
            overflow: hidden;
        }

        /* Estilo do Menu Hambúrguer */
        .menu-icon {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 20px;
            cursor: pointer;
            z-index: 1100;
        }

        .menu-icon span {
            width: 100%;
            height: 3px;
            background-color: white;
            border-radius: 10px;
            transition: 0.3s;
        }

        .destination-card {
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }
        .destination-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .dest-link-arrow {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: gap 0.3s ease;
        }
        .destination-card:hover .dest-link-arrow {
            gap: 10px;
        }

        /* Responsividade */
        @media (max-width: 992px) {
            .menu-icon {
                display: flex;
            }

            .nav-right {
                position: fixed;
                top: 0;
                right: -100%;
                width: 100%;
                height: 100vh;
                background: rgba(10, 10, 10, 0.98);
                backdrop-filter: blur(15px);
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 30px;
                transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 1050;
            }

            .nav-right.active {
                right: 0;
            }

            .nav-right a {
                font-size: 1.5rem;
            }

            /* Animação X do Hambúrguer */
            .menu-icon.active span:nth-child(1) { transform: translateY(8px) rotate(45deg); }
            .menu-icon.active span:nth-child(2) { opacity: 0; }
            .menu-icon.active span:nth-child(3) { transform: translateY(-9px) rotate(-45deg); }

            .search-container {
                flex-direction: column;
                padding: 15px;
                border-radius: 20px;
            }
            .search-container form {
                flex-direction: column;
            }
            .search-container input {
                padding: 15px;
                text-align: center;
            }
            .hero-content h2 {
                font-size: 2.2rem;
            }
            .info-bar {
                display: none;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo-area">
            <h1>PALANCA<span>360°</span></h1>
        </div>
        
        <div class="menu-icon" id="menuIcon">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="nav-right" id="navMenu">
            <a href="#destinos">A AGÊNCIA</a>
            <a href="loja_online.php">PALANCA360 SHOP</a>

            <?php if (isset($_SESSION['logado']) && $_SESSION['logado'] === true): ?>
                <div class="user-avatar" id="avatarBtn" title="<?php echo htmlspecialchars($_SESSION['nome']); ?>">
                    <?php echo $iniciais; ?>
                    <div class="user-modal" id="userModal">
                        <?php if (isset($_SESSION['tipo_acesso']) && $_SESSION['tipo_acesso'] === 'admin'): ?>
                            <a href="administrador.php" class="admin-link">
                                <i class="bi bi-speedometer2"></i> Dashboard Admin
                            </a>
                        <?php endif; ?>
                        <a href="minhas_reservas.php">
                            <i class="bi bi-luggage"></i> Minhas Reservas
                        </a>
                        <a href="perfil.php">
                            <i class="bi bi-person"></i> Meu Perfil
                        </a>
                        <a href="terminar_sessao.php">
                            <i class="bi bi-box-arrow-right"></i> Terminar Sessão
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <a href="entrar.php">INICIAR SESSÃO</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="hero">
        <div class="hero-bg"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <span>CONTEMPLE A VIAGEM DOS SEUS SONHOS</span>
            <h2>Visitas guiadas e excursões<br>em Angola </h2>
            <div class="search-container">
                <form action="pesquisa.php" method="GET" style="display: flex; width: 100%; gap: 10px;">
                    <input type="text" name="q" placeholder="Para onde quer ir? (Ex: Benguela, Huíla...)" required>
                    <button type="submit" class="btn-search">
                        Procurar <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
        <div class="info-bar">
            <div class="info-item"><i class="bi bi-check-circle"></i> As melhores actividades</div>
            <div class="info-item"><i class="bi bi-headset"></i> Atendimento 24/7</div>
            <div class="info-item"><i class="bi bi-chat-dots"></i> Somos a sua melhor companhia</div>
            <div class="info-item"><i class="bi bi-tags"></i> Viaje connosco</div>
        </div>
    </div>

    <section id="destinos" style="padding: 100px 8%; background: #fdfdfd;">
        <h2 style="font-size: 2.5rem; text-align: center; margin-bottom: 50px;">
            Províncias de Angola para Explorar</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            <?php if (!empty($listaDestinos)): ?>
                <?php foreach ($listaDestinos as $destino):
                    $cidade = $destino['cidade'];
                    $nomeArquivo = isset($mapeamentoImagens[$cidade]) ? $mapeamentoImagens[$cidade] : "miradourodalua.jpg";
                    $urlImagem = "imagens/" . $nomeArquivo;
                ?>
                    <div class="destination-card" onclick="window.location.href='pacotes_por_destino.php?id=<?php echo $destino['id_destinos']; ?>'">
                        <div class="dest-img" style="background-image: url('<?php echo $urlImagem; ?>'), url('imagens/miradourodalua.jpg'); height: 200px; background-size: cover; background-position: center;"></div>
                        <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column;">
                            <span style="color: var(--primary); font-size: 0.8rem; font-weight: 600; text-transform: uppercase;">
                                <i class="bi bi-geo-alt-fill"></i>
                                <?php echo htmlspecialchars($destino['pais']); ?>
                            </span>
                            <h3 style="margin: 5px 0 15px;"><?php echo htmlspecialchars($destino['cidade']); ?></h3>
                            <p style="font-size: 0.85rem; color: #666; margin-bottom: 15px; flex-grow: 1;">
                                <?php echo htmlspecialchars($destino['descricao']); ?>
                            </p>
                            <span class="dest-link-arrow" style="color: var(--accent); text-decoration: none; font-weight: 600; font-size: 0.9rem; margin-top: auto;">
                                Ver pacotes disponíveis <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; color: #999;">Nenhum destino encontrado.</p>
            <?php endif; ?>
        </div>
    </section>

    <section style="padding: 80px 8%; background: #ffffff;">
        <div style="max-width: 800px; margin: 0 auto;">
            <h3 style="font-size: 2rem; margin-bottom: 30px;">O que achou do nosso site?</h3>
            <div class="comment-card" style="background: white; padding: 30px; border-radius: 15px; border: 1px solid #eee; margin-bottom: 40px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);">
                <form id="commentForm">
                    <input type="hidden" name="action" value="enviar_comentario">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <input type="text" name="nome" id="userName" placeholder="Seu nome" value="<?php echo isset($_SESSION['nome']) ? htmlspecialchars($_SESSION['nome']) : ''; ?>" required style="padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-family: inherit;">
                        <input type="email" name="email" id="userEmail" placeholder="Seu e-mail" value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>" required style="padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-family: inherit;">
                    </div>
                    <textarea name="comentario" id="userComment" rows="4" placeholder="Deixe o seu comentário aqui..." required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-family: inherit; margin-bottom: 15px;"></textarea>
                    <button type="submit" id="btnSubmitComment" style="background: var(--accent); color: white; border: none; padding: 15px 35px; border-radius: 50px; cursor: pointer; font-weight: 600; transition: 0.3s;">
                        Publicar Comentário <i class="bi bi-send" style="margin-left: 10px;"></i>
                    </button>
                </form>
            </div>
            <div id="commentsDisplay">
                <h4 style="font-size: 1.1rem; color: #888; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Comentários Recentes</h4>
                <div id="commentsList">
                    <?php if (!empty($listaComentarios)): ?>
                        <?php foreach ($listaComentarios as $coment): ?>
                            <div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #eee; margin-bottom: 15px; border-left: 4px solid var(--primary); animation: fadeIn 0.5s ease;">
                                <strong><?php echo htmlspecialchars($coment['nome']); ?></strong>
                                <small style="float:right; color:#999"><?php echo date('d/m/Y H:i', strtotime($coment['data_envio'])); ?></small>
                                <p style="margin-top:8px; font-size:0.95rem; color: #444;"><?php echo nl2br(htmlspecialchars($coment['comentario'])); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: #999; font-style: italic;">Ainda não há comentários. Seja o primeiro!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <footer style="background: #0a0a0a; color: white; padding: 60px 8% 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <div>
                <h2 style="margin-bottom: 20px;">PALANCA<span style="color: var(--primary);">360°</span></h2>
                <p style="font-size: 0.85rem; color: #bbb;">Conectando viajantes às melhores experiências de Angola.</p>
            </div>
            <div>
                <h4 style="margin-bottom: 20px; font-size: 1.1rem; color: var(--primary);">Menu</h4>
                <ul style="list-style: none; font-size: 0.9rem; line-height: 2.2;">
                    <li><a href="#" style="color: #bbb; text-decoration: none;">Sobre nós</a></li>
                    <li><a href="#" style="color: #bbb; text-decoration: none;">Privacidade</a></li>
                    <li><a href="#" style="color: #bbb; text-decoration: none;">Contactos</a></li>
                </ul>
            </div>
            <div>
                <h4 style="margin-bottom: 20px; font-size: 1.1rem; color: var(--primary);">Social</h4>
                <div style="display: flex; gap: 15px; font-size: 1.4rem;">
                    <a href="#" style="color: white;"><i class="bi bi-instagram"></i></a>
                    <a href="#" style="color: white;"><i class="bi bi-facebook"></i></a>
                </div>
            </div>
        </div>
        <div style="border-top: 1px solid #222; padding-top: 20px; text-align: center; font-size: 0.75rem; color: #555;">
            <p>&copy; 2026 Palanca Negra 360°. Viva a experiência angolana.</p>
        </div>
    </footer>

    <script>
        // Lógica do Menu Hambúrguer e Scroll Lock
        const menuIcon = document.getElementById('menuIcon');
        const navMenu = document.getElementById('navMenu');
        const body = document.body;

        menuIcon.addEventListener('click', () => {
            menuIcon.classList.toggle('active');
            navMenu.classList.toggle('active');
            body.classList.toggle('menu-open'); // Trava o scroll
        });

        // Fechar menu ao clicar em links
        document.querySelectorAll('.nav-right a').forEach(link => {
            link.addEventListener('click', () => {
                menuIcon.classList.remove('active');
                navMenu.classList.remove('active');
                body.classList.remove('menu-open');
            });
        });

        // Lógica do Avatar
        const avatarBtn = document.getElementById('avatarBtn');
        const userModal = document.getElementById('userModal');
        if (avatarBtn) {
            avatarBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                userModal.classList.toggle('show');
            });
        }
        window.addEventListener('click', function() {
            if (userModal) userModal.classList.remove('show');
        });

        // Lógica de Comentários
        const commentForm = document.getElementById('commentForm');
        const btnSubmit = document.getElementById('btnSubmitComment');
        if (commentForm) {
            commentForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = "Publicando...";
                fetch(window.location.href, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            location.reload();
                        } else {
                            alert("Erro ao publicar o comentário.");
                            btnSubmit.disabled = false;
                            btnSubmit.innerHTML = 'Publicar Comentário <i class="bi bi-send"></i>';
                        }
                    })
                    .catch(error => {
                        console.error('Erro:', error);
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = 'Publicar Comentário <i class="bi bi-send"></i>';
                    });
            });
        }
    </script>
</body>
</html>