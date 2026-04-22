<?php
include_once "./funcoes/sessao.php";
require_once "../turismo/conexao.php";
require_once "./classes/pacotes.php";
require_once "./classes/reservas.php";

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: entrar.php?erro=faca_login");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pacote = isset($_POST['id_pacote']) ? intval($_POST['id_pacote']) : 0;
    $quantidade = isset($_POST['quantidade']) ? intval($_POST['quantidade']) : 1;
    $id_usuario = $_SESSION['id_usuario'];

    $objPacotes = new Pacotes($conexao);
    $dados_pacote = $objPacotes->buscarPorId($id_pacote);

    if ($dados_pacote) {
        $ReservaObj = new Reserva($conexao);
        $idCriado = $ReservaObj->criar($id_usuario, $id_pacote, $quantidade, $dados_pacote['preco']);

        if ($idCriado) {
            header("Location: pagamento.php?id=" . $idCriado);
            exit();
        } else {
            echo "Erro ao processar a reserva.";
        }
    } else {
        echo "Pacote inválido.";
    }
} else {
    header("Location: index.php");
    exit();
}
