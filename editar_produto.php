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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pegando os dados do formulário
    $produtoId = $_POST['produtoId'];
    $produtoNome = $_POST['produtoNome'];
    $produtoDescricao = $_POST['produtoDescricao'];
    $produtoQuantidade = $_POST['produtoQuantidade'];
    $produtoCategoria = $_POST['produtoCategoria'];
    $produtoWatzap = $_POST['watzap'];

    // Verificar se foi enviado um arquivo de foto
    $produtoFoto = null;
    if (isset($_FILES['produtoFoto']) && $_FILES['produtoFoto']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['produtoFoto']['name'], PATHINFO_EXTENSION);
        $fotoNome = uniqid() . '.' . $extensao;
        $diretorioDestino = 'fotos_produtos/' . $fotoNome;

        // Movendo o arquivo para o diretório de destino
        if (!move_uploaded_file($_FILES['produtoFoto']['tmp_name'], $diretorioDestino)) {
            echo "Erro ao fazer upload da foto!";
            exit;
        }

        // A foto foi carregada com sucesso, agora vamos atualizar o nome no banco de dados
        $produtoFoto = $fotoNome;
    } else {
        // Se não houve upload de foto, buscar a foto atual no banco
        $sql = "SELECT foto FROM produtos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $produtoId);
        $stmt->execute();
        $result = $stmt->get_result();
        $produto = $result->fetch_assoc();
        $produtoFoto = $produto['foto']; // Manter a foto anterior se não foi enviado um arquivo
        $stmt->close();
    }

    // Atualizando os dados do produto no banco
    $sql = "UPDATE produtos SET nome = ?, descricao = ?, quantidade = ?, categoria = ?, foto = ?, watzap = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssi", $produtoNome, $produtoDescricao, $produtoQuantidade, $produtoCategoria, $produtoFoto, $produtoWatzap, $produtoId);

    if ($stmt->execute()) {
        // Redirecionar para a página de listagem de produtos após sucesso
        header("Location: meus_produtos.php?msg=Produto atualizado com sucesso!");
        exit;
    } else {
        // Exibir mensagem de erro em caso de falha
        echo "Erro ao atualizar o produto: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
