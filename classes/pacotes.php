<?php
class Pacotes {
    private $db;

    public function __construct($conexao) {
        $this->db = $conexao;
    }

    public function listarTodos() {
        $sql = "SELECT p.*, d.cidade, d.pais FROM pacote_viagem p
                LEFT JOIN destinos d ON p.destinos_id_destinos = d.id_destinos
                ORDER BY p.id_pacote_viagem DESC";
        $resultado = $this->db->query($sql);
        $pacotes = [];
        if ($resultado && $resultado->num_rows > 0) {
            while ($row = $resultado->fetch_assoc()) { $pacotes[] = $row; }
        }
        return $pacotes;
    }

    public function buscarPorId($id) {
        $id = intval($id);
        $sql = "SELECT p.*, d.cidade, d.pais, d.descricao AS detalhes_destino FROM pacote_viagem p
                LEFT JOIN destinos d ON p.destinos_id_destinos = d.id_destinos
                WHERE p.id_pacote_viagem = $id";
        $resultado = $this->db->query($sql);
        return ($resultado && $resultado->num_rows > 0) ? $resultado->fetch_assoc() : null;
    }

    public function buscarPorDestinoID($id_destino) {
        $id = intval($id_destino);
        $sql = "SELECT * FROM pacote_viagem WHERE destinos_id_destinos = $id";
        $resultado = $this->db->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function verificarVagas($id) {
        $id = intval($id);
        $sql = "SELECT vagas_disponiveis FROM pacote_viagem WHERE id_pacote_viagem = $id";
        $resultado = $this->db->query($sql);
        $dados = $resultado ? $resultado->fetch_assoc() : null;
        return $dados ? $dados['vagas_disponiveis'] : 0;
    }

    public function atualizarVagas($id, $quantidade) {
        $id = intval($id);
        $quantidade = intval($quantidade);
        $sql = "UPDATE pacote_viagem SET vagas_disponiveis = vagas_disponiveis - $quantidade 
                WHERE id_pacote_viagem = $id AND vagas_disponiveis >= $quantidade";
        return $this->db->query($sql);
    }

    public function pesquisarPorProvincia($termo) {
        $termo = $this->db->real_escape_string($termo);
        $sql = "SELECT p.*, d.cidade FROM pacote_viagem p
                LEFT JOIN destinos d ON p.destinos_id_destinos = d.id_destinos
                WHERE d.cidade LIKE '%$termo%' OR p.nome LIKE '%$termo%'";
        $resultado = $this->db->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }
}