<?php
session_start();

// Verifica se o usuário está logado como administrador
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Verifica se o ID do usuário foi fornecido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID do usuário não especificado.";
    exit;
}

$usuarioId = intval($_GET['id']);

// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_indigena";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Verifica se o usuário existe
$verifica_sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt_verifica = $conn->prepare($verifica_sql);
$stmt_verifica->bind_param("i", $usuarioId);
$stmt_verifica->execute();
$resultado = $stmt_verifica->get_result();

if ($resultado->num_rows === 0) {
    echo "Usuário não encontrado.";
    exit;
}

// Exclui o usuário
$sql = "DELETE FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuarioId);

if ($stmt->execute()) {
    header("Location: usuarios.php?mensagem=usuario_excluido");
    exit;
} else {
    echo "Erro ao excluir usuário: " . $conn->error;
}

$conn->close();
?>
