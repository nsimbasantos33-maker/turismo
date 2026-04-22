<?php
require_once "verificar_adm.php";
require_once "sessao.php";
require_once "../../turismo/conexao.php";


header('Content-Type: application/json');

if (isset($_GET['tipo']) && isset($_GET['id'])) {
    $tipo = $_GET['tipo'];
    $id = intval($_GET['id']);
    $tabela = "";
    $coluna_id = "";

    if ($tipo === 'cliente') {
        $tabela = "clientes";
        $coluna_id = "id_clientes";
    } elseif ($tipo === 'reserva') {
        $tabela = "reservas";
        $coluna_id = "id_reservas";
    }

    if ($tabela !== "") {
        $stmt = $conexao->prepare("DELETE FROM $tabela WHERE $coluna_id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Erro ao eliminar registro.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Tipo de registro inválido.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Parâmetros insuficientes.']);
}

$conexao->close();
exit;