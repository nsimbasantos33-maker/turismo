<?php

class Usuario
{
    private $db;

    public function __construct($conexao)
    {
        $this->db = $conexao;
    }

    public function entrar($identificador, $senha)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $identificador = $this->db->real_escape_string($identificador);
        $senha = $this->db->real_escape_string($senha);

        $sqlFunc = "SELECT * FROM funcionarios WHERE nome = '$identificador' AND cargo = 'Admin' LIMIT 1";
        $resFunc = $this->db->query($sqlFunc);

        if ($resFunc && $resFunc->num_rows > 0) {
            $func = $resFunc->fetch_assoc();

            $_SESSION['id_funcionario'] = $func['id_funcionarios'];
            $_SESSION['nome'] = $func['nome'];
            $_SESSION['cargo'] = $func['cargo'];
            $_SESSION['tipo_acesso'] = 'admin';
            $_SESSION['logado'] = true;

            return ["destino" => "administrador.php"];
        }

        $sqlCli = "SELECT * FROM clientes WHERE (email = '$identificador' OR nome = '$identificador') AND senha = '$senha' LIMIT 1";
        $resCli = $this->db->query($sqlCli);

        if ($resCli && $resCli->num_rows > 0) {
            $cliente = $resCli->fetch_assoc();

            $_SESSION['id_usuario'] = $cliente['id_clientes'];
            $_SESSION['nome'] = $cliente['nome'];
            $_SESSION['email'] = $cliente['email'];
            $_SESSION['tipo_acesso'] = 'cliente';
            $_SESSION['logado'] = true;

            return ["destino" => "index.php"];
        }

        return false;
    }

    public function criar_conta($dados)
    {
        $nome = $this->db->real_escape_string($dados['nome']);
        $email = $this->db->real_escape_string($dados['email']);
        $senha = $this->db->real_escape_string($dados['senha']);
        $telefone = $this->db->real_escape_string($dados['telefone']);
        $data_nascimento = $this->db->real_escape_string($dados['data_nascimento']);
        $identificacao = $this->db->real_escape_string($dados['identificacao']);

        $sql_verificar = "SELECT id_clientes FROM clientes WHERE email = '$email'";
        $verificacao = $this->db->query($sql_verificar);

        if ($verificacao->num_rows > 0) {
            return "Este e-mail já está cadastrado!";
        }

        $sql = "INSERT INTO clientes (nome, email, senha, telefone, data_nascimento, identificacao) 
                VALUES ('$nome', '$email', '$senha', '$telefone', '$data_nascimento', '$identificacao')";

        return $this->db->query($sql);
    }
}
