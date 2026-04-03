<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'indigena') {
    header("Location: index.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_indigena"; // Substitua com o nome real do banco

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Verificar se o ID do produto foi passado
if (isset($_GET['id'])) {
    $produtoId = $_GET['id'];

    // Verificar se o produto existe e se pertence ao usuário logado
    $nome_usuario = $_SESSION['usuario'];
    $sql_usuario = "SELECT id FROM usuarios WHERE nome = ?";
    $stmt_usuario = $conn->prepare($sql_usuario);
    $stmt_usuario->bind_param("s", $nome_usuario);
    $stmt_usuario->execute();
    $result_usuario = $stmt_usuario->get_result();
    $usuario = $result_usuario->fetch_assoc();

    $usuario_id = $usuario['id'];

    // Buscar o produto pelo ID e verificar se pertence ao usuário
    $sql_produto = "SELECT * FROM produtos WHERE id = ? AND usuario_id = ?";
    $stmt_produto = $conn->prepare($sql_produto);
    $stmt_produto->bind_param("ii", $produtoId, $usuario_id);
    $stmt_produto->execute();
    $result_produto = $stmt_produto->get_result();

    // Se o produto existir e pertencer ao usuário
    if ($result_produto->num_rows > 0) {
        // Deletar o produto
        $sql_delete = "DELETE FROM produtos WHERE id = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bind_param("i", $produtoId);

        if ($stmt_delete->execute()) {
            // Redirecionar para a página de produtos com uma mensagem de sucesso
            header("Location: meus_produtos.php?msg=Produto excluído com sucesso!");
        } else {
            echo "Erro ao excluir o produto: " . $stmt_delete->error;
        }

        $stmt_delete->close();
    } else {
        // Caso o produto não exista ou o usuário não tenha permissão
        echo "Produto não encontrado ou você não tem permissão para excluí-lo.";
    }

    $stmt_produto->close();
    $stmt_usuario->close();
} else {
    echo "ID do produto não fornecido.";
}

$conn->close();
?>
