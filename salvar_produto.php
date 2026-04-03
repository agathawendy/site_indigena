<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'indigena') {
    header("Location: index.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_indigena";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$nome_usuario = $_SESSION['usuario'];
$sql_usuario = "SELECT id FROM usuarios WHERE nome = ?";
$stmt_usuario = $conn->prepare($sql_usuario);
$stmt_usuario->bind_param("s", $nome_usuario);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();
$usuario = $result_usuario->fetch_assoc();
$usuario_id = $usuario['id'];

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$quantidade = $_POST['quantidade'];
$categoria = $_POST['categoria'];
$watzap = $_POST['watzap'];
$foto_nome = null;

// Upload da imagem
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
    $pasta_destino = "fotos_produtos/";
    if (!is_dir($pasta_destino)) {
        mkdir($pasta_destino, 0755, true);
    }

    $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto_nome = uniqid("produto_") . "." . $extensao;
    move_uploaded_file($_FILES['foto']['tmp_name'], $pasta_destino . $foto_nome);
}

// Inserir no banco
$sql = "INSERT INTO produtos (usuario_id, nome, descricao, quantidade, categoria, watzap, foto) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ississs", $usuario_id, $nome, $descricao, $quantidade, $categoria, $watzap, $foto_nome);

if ($stmt->execute()) {
    echo '
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Produto Cadastrado</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f5f5f5;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                font-family: Arial, sans-serif;
            }
            .message-box {
                background-color: #fff;
                padding: 40px;
                border-radius: 12px;
                text-align: center;
                box-shadow: 0 0 20px rgba(0,0,0,0.1);
            }
            .spinner-border {
                animation-duration: 2s;
            }
        </style>
        <meta http-equiv="refresh" content="4;url=indigena.php">
    </head>
    <body>
        <div class="message-box">
            <div class="spinner-border text-success mb-4" role="status" style="width: 4rem; height: 4rem;">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <h4 class="text-success">Produto cadastrado com sucesso!</h4>
            <p class="mt-3">Você será redirecionado...</p>
            <!--<div class="mt-4">
                <a href="produto.php" class="btn btn-success">Cadastrar outro</a>
                <a href="indigena.php" class="btn btn-secondary">Ir agora</a>
            </div>-->
        </div>
    </body>
    </html>';
} else {
    echo "Erro ao cadastrar produto: " . $stmt->error;
}

$conn->close();
?>
