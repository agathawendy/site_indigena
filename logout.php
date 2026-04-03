<?php
// Inicia a sessão
session_start();

// Limpa todas as variáveis de sessão
$_SESSION = [];

// Destroi a sessão
session_unset();
session_destroy();

// Remove o cookie da sessão (importante para segurança)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Garante que a sessão anterior não será reutilizada
session_write_close();

// Redireciona com segurança
header("Location: index.php");
exit;
?>
