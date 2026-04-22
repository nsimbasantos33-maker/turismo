<?php
function verificaSessao()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['id_usuario'])) {
        header("Location: entrar.php");
        exit();
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
