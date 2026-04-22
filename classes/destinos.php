<?php
class Destinos {
    private $db;

    public function __construct($conexao) {
        $this->db = $conexao;
    }

    public function listarTodosDestinos() {
        $sql = "SELECT * FROM destinos ORDER BY cidade ASC";
        $resultado = $this->db->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId($id) {
        $id = intval($id);
        $sql = "SELECT * FROM destinos WHERE id_destinos = $id";
        $resultado = $this->db->query($sql);
        return $resultado->fetch_assoc();
    }

    public function buscarPorProvincia($provincia) {
        $provincia = $this->db->real_escape_string($provincia);
        $sql = "SELECT * FROM destinos WHERE cidade LIKE '%$provincia%'";
        $resultado = $this->db->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function inserirDestino($cidade, $pais, $descricao, $pontos="", $gastro="", $alojamento="") {
        $cidade = $this->db->real_escape_string($cidade);
        $pais = $this->db->real_escape_string($pais);
        $descricao = $this->db->real_escape_string($descricao);
        $pontos = $this->db->real_escape_string($pontos);
        $gastro = $this->db->real_escape_string($gastro);
        $alojamento = $this->db->real_escape_string($alojamento);

        $sql = "INSERT INTO destinos (cidade, pais, descricao, pontos_turisticos, gastronomia, alojamento_restauracao) 
                VALUES ('$cidade', '$pais', '$descricao', '$pontos', '$gastro', '$alojamento')";
        return $this->db->query($sql);
    }
}