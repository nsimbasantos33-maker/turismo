<?php
class Comentarios
{
    private $db;

    public function __construct($conexao)
    {
        $this->db = $conexao;
    }

    public function inserir($nome, $email, $texto)
    {
        $nome = $this->db->real_escape_string($nome);
        $email = $this->db->real_escape_string($email);
        $texto = $this->db->real_escape_string($texto);

        $sql = "INSERT INTO comentarios (nome, email, comentario) VALUES ('$nome', '$email', '$texto')";
        return $this->db->query($sql);
    }

    public function listarTodos()
    {
        $sql = "SELECT * FROM comentarios ORDER BY data_envio DESC";
        $resultado = $this->db->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }
}
