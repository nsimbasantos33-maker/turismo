<?php
include_once "./funcoes/sessao.php";
require_once "../turismo/conexao.php";
require_once "./classes/reservas.php";

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $idReserva = intval($_GET['id']);
    $idUsuario = $_SESSION['id_usuario'];

    $objReserva = new Reserva($conexao);

    $dadosReserva = $objReserva->buscarPorId($idReserva);

    if ($dadosReserva && $dadosReserva['clientes_id_clientes'] == $idUsuario) {
        if ($dadosReserva['status'] !== 'Cancelada') {
            $sucesso = $objReserva->cancelar($idReserva);

            if ($sucesso) {
                header("Location: minhas_reservas.php?msg=cancelado_sucesso");
                exit();
            } else {
                header("Location: minhas_reservas.php?erro=erro_ao_cancelar");
                exit();
            }
        } else {
            header("Location: minhas_reservas.php?info=ja_cancelada");
            exit();
        }
    } else {
        header("Location: minhas_reservas.php?erro=acesso_negado");
        exit();
    }
} else {
    header("Location: minhas_reservas.php");
    exit();
}
    