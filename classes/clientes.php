<?php

class Cliente
{
    private $db;

    public function __construct($conexao)
    {
        $this->db = $conexao;
    }

    public function criar($nome, $email, $senha, $telefone, $nacionalidade, $genero, $tipo)
    {
        $nome = $this->db->real_escape_string($nome);
        $email = $this->db->real_escape_string($email);
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $telefone = $this->db->real_escape_string($telefone);
        $nacionalidade = $this->db->real_escape_string($nacionalidade);
        $genero = $this->db->real_escape_string($genero);
        $tipo = $this->db->real_escape_string($tipo);

        $sql = "INSERT INTO clientes (
                    nome, 
                    email, 
                    senha, 
                    telefone, 
                    nacionalidade, 
                    genero, 
                    tipo
                ) VALUES (
                    '$nome', 
                    '$email', 
                    '$senhaHash', 
                    '$telefone', 
                    '$nacionalidade', 
                    '$genero', 
                    '$tipo'
                )";

        if ($this->db->query($sql)) {
            return $this->db->insert_id;
        }
        return false;
    }

    public function listarTodos()
    {
        $sql = "SELECT * FROM clientes ORDER BY nome ASC";
        $resultado = $this->db->query($sql);
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function buscarPorId($idCliente)
    {
        $idCliente = intval($idCliente);
        $sql = "SELECT * FROM clientes WHERE id_clientes = $idCliente";
        $resultado = $this->db->query($sql);
        return $resultado ? $resultado->fetch_assoc() : null;
    }

    public function buscarPorEmail($email)
    {
        $email = $this->db->real_escape_string($email);
        $sql = "SELECT * FROM clientes WHERE email = '$email'";
        $resultado = $this->db->query($sql);
        return $resultado ? $resultado->fetch_assoc() : null;
    }

    public function atualizar($idCliente, $nome, $email, $telefone, $nacionalidade)
    {
        $idCliente = intval($idCliente);
        $nome = $this->db->real_escape_string($nome);
        $email = $this->db->real_escape_string($email);
        $telefone = $this->db->real_escape_string($telefone);
        $nacionalidade = $this->db->real_escape_string($nacionalidade);

        $sql = "UPDATE clientes SET 
                nome = '$nome', 
                email = '$email', 
                telefone = '$telefone', 
                nacionalidade = '$nacionalidade' 
                WHERE id_clientes = $idCliente";

        return $this->db->query($sql);
    }

    public function deletar($idCliente)
    {
        $idCliente = intval($idCliente);
        $sql = "DELETE FROM clientes WHERE id_clientes = $idCliente";
        return $this->db->query($sql);
    }

    public function verificarLogin($email, $senha)
    {
        $cliente = $this->buscarPorEmail($email);
        if ($cliente && password_verify($senha, $cliente['senha'])) {
            return $cliente;
        }
        return false;
    }
}
