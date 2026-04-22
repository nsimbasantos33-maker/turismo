<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificarAdmin()
{
    if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['tipo_acesso'] !== 'admin') {
        header("Location: index.php");
        exit();
    }
}
