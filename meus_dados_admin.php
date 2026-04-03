<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_indigena";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$nome_usuario = $_SESSION['usuario'];
$sql = "SELECT * FROM usuarios WHERE nome = ? AND tipo = 'admin'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nome_usuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

// Atualizar dados básicos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['atualizar_dados'])) {
        $novo_nome = $_POST['nome'];
        $novo_contato = $_POST['contato'];

        $sql_update = "UPDATE usuarios SET nome = ?, contato = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ssi", $novo_nome, $novo_contato, $usuario['id']);
        $stmt_update->execute();

        $_SESSION['usuario'] = $novo_nome;
        $_SESSION['mensagem'] = "Dados atualizados com sucesso!";
        header("Location: meus_dados_admin.php");
        exit;
    }

    if (isset($_POST['atualizar_email_senha'])) {
        $nova_senha = $_POST['senha'] ? password_hash($_POST['senha'], PASSWORD_DEFAULT) : null;

        if ($nova_senha) {
            $sql_update = "UPDATE usuarios SET senha = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("si", $nova_senha, $usuario['id']);
            $stmt_update->execute();
        }

        $_SESSION['mensagem'] = "Senha atualizada com sucesso!";
        header("Location: meus_dados_admin.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meus Dados</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
           background-color: #e8f5e9;
        }
        .navbar {
             background-color: #14532d;
        }
        .navbar-brand,
        .nav-link {
            color: #fff !important;
        }
        .nav-link:hover {
            color: #c7f5e0 !important;
        }
        .card {
            margin-bottom: 20px;
        }
        .container-content {
            margin-top: 30px;
        }
        .alert {
            margin-bottom: 20px;
            transition: opacity 0.5s ease-out;
        }
        #mensagem {
            display: block;
        }
        .campo-email {
            background-color: rgba(0, 0, 0, 0.2);
            color: #fff;
            border: 1px solid #ccc;
        }
        .campo-email:focus {
            background-color: rgba(0, 0, 0, 0.2);
            color: #fff;
            border-color: #80bdff;
        }
    </style>
</head>
<body>

<!-- Menu -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-shield-lock"></i> Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

       <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="admin.php"><i class="bi bi-house-door"></i> Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="usuarios.php"><i class="bi bi-people"></i> Usuários</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="produtos_admin.php"><i class="bi bi-box-seam"></i> Produtos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="meus_dados_admin.php"><i class="bi bi-person-circle"></i> Meus Dados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-chat-dots"></i> Mensagens</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-gear"></i> Configuração</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Conteúdo -->
<div class="container container-content">
    <h3><i class="bi bi-database"></i></i> Meus Dados</h3>

    <?php if (isset($_SESSION['mensagem'])): ?>
        <div id="mensagem" class="alert alert-success">
            <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Dados Pessoais -->
        <div class="col-md-6">
            <form method="POST" action="">
                <div class="card">
                    <div class="card-header bg-success text-white">Informações Pessoais</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Nome</label>
                            <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Contato (WhatsApp)</label>
                            <input type="text" name="contato" class="form-control" value="<?php echo htmlspecialchars($usuario['contato']); ?>">
                        </div>
                        <button type="submit" name="atualizar_dados" class="btn btn-success"><i class="bi bi-check-circle"></i> Salvar Dados</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Email e Senha -->
        <div class="col-md-6">
            <form method="POST" action="">
                <div class="card">
                    <div class="card-header bg-warning text-dark">Email e Senha</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control campo-email" value="<?php echo htmlspecialchars($usuario['email']); ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Nova Senha (deixe em branco para não mudar)</label>
                            <input type="password" name="senha" class="form-control">
                        </div>
                        <button type="submit" name="atualizar_email_senha" class="btn btn-warning"><i class="bi bi-check-circle"></i> Salvar Senha</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.onload = function () {
        const mensagem = document.getElementById('mensagem');
        if (mensagem) {
            setTimeout(() => {
                mensagem.style.opacity = 0;
                setTimeout(() => mensagem.remove(), 500);
            }, 3000);
        }
    }
</script>

</body>
</html>
