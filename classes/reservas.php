<?php

class Reserva
{
    private $db;

    public function __construct($conexao)
    {
        $this->db = $conexao;
    }

    public function criar($idCliente, $idPacote, $quantidade, $valorUnitario, $idFuncionario = null)
    {
        $idCliente = intval($idCliente);
        $idPacote = intval($idPacote);
        $quantidade = intval($quantidade);
        $valorTotal = $quantidade * $valorUnitario;

        $idFuncionarioSQL = ($idFuncionario) ? intval($idFuncionario) : "NULL";

        $sql = "INSERT INTO reservas (
                    quantidade_pessoas, 
                    valor_total, 
                    status, 
                    clientes_id_clientes, 
                    pacote_viagem_id_pacote_viagem, 
                    funcionarios_id_funcionarios
                ) VALUES (
                    $quantidade, 
                    $valorTotal, 
                    'Pendente', 
                    $idCliente, 
                    $idPacote, 
                    $idFuncionarioSQL
                )";

        if ($this->db->query($sql)) {
            $idReserva = $this->db->insert_id;
            $this->atualizarVagasPacote($idPacote, $quantidade);
            return $idReserva;
        }
        return false;
    }

    private function atualizarVagasPacote($idPacote, $quantidade)
    {
        $idPacote = intval($idPacote);
        $quantidade = intval($quantidade);
        $sql = "UPDATE pacote_viagem 
                SET vagas_disponiveis = vagas_disponiveis - $quantidade 
                WHERE id_pacote_viagem = $idPacote AND vagas_disponiveis >= $quantidade";
        return $this->db->query($sql);
    }

    public function listarPorCliente($idCliente)
    {
        $idCliente = intval($idCliente);
        $sql = "SELECT r.*, p.nome AS pacote_nome, p.data_inicio, p.destino 
                FROM reservas r
                JOIN pacote_viagem p ON r.pacote_viagem_id_pacote_viagem = p.id_pacote_viagem
                WHERE r.clientes_id_clientes = $idCliente
                ORDER BY r.data_reserva DESC";

        $resultado = $this->db->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    // AQUI ESTAVA O ERRO: Adicionado p.destino e p.data_inicio
    public function buscarPorId($idReserva)
    {
        $idReserva = intval($idReserva);
        $sql = "SELECT r.*, p.nome AS pacote_nome, p.destino, p.data_inicio, p.preco AS preco_unitario, c.nome AS cliente_nome, c.email AS cliente_email
                FROM reservas r
                JOIN pacote_viagem p ON r.pacote_viagem_id_pacote_viagem = p.id_pacote_viagem
                JOIN clientes c ON r.clientes_id_clientes = c.id_clientes
                WHERE r.id_reservas = $idReserva";

        $resultado = $this->db->query($sql);
        return $resultado ? $resultado->fetch_assoc() : null;
    }

    public function atualizarStatus($idReserva, $novoStatus)
    {
        $idReserva = intval($idReserva);
        $novoStatus = $this->db->real_escape_string($novoStatus);
        $sql = "UPDATE reservas SET status = '$novoStatus' WHERE id_reservas = $idReserva";
        return $this->db->query($sql);
    }

    public function cancelar($idReserva)
    {
        $reserva = $this->buscarPorId($idReserva);
        if ($reserva) {
            $idPacote = $reserva['pacote_viagem_id_pacote_viagem'];
            $qtd = $reserva['quantidade_pessoas'];
            $sqlDevolver = "UPDATE pacote_viagem SET vagas_disponiveis = vagas_disponiveis + $qtd WHERE id_pacote_viagem = $idPacote";
            $this->db->query($sqlDevolver);
        }
        return $this->atualizarStatus($idReserva, 'Cancelada');
    }
}
