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
    die("Erro na conexão: " . $conn->connect_error);
}

// Verifica se há pesquisa
$pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';

// Consulta com filtro, se necessário
if ($pesquisa !== '') {
    $stmt = $conn->prepare("SELECT id, nome, email, tipo FROM usuarios WHERE nome LIKE ? OR email LIKE ?");
    $like = "%$pesquisa%";
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT id, nome, email, tipo FROM usuarios");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>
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
        .nav-link,
        .navbar-toggler-icon {
            color: #fff !important;
        }
        .nav-link:hover {
            color: #c9f4d2 !important;
        }
        .container-content {
            margin-top: 30px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .table th {
            background-color: #14532d;
            color: white;
        }
    </style>
</head>
<body>

<!-- Menu Responsivo -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin.php"><i class="bi bi-shield-lock"></i> Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="admin.php"><i class="bi bi-house-door"></i> Início</a></li>
                <li class="nav-item"><a class="nav-link active" href="usuarios.php"><i class="bi bi-people"></i> Usuários</a></li>
                <li class="nav-item"><a class="nav-link" href="produtos_admin.php"><i class="bi bi-box-seam"></i> Produtos</a></li>
                <li class="nav-item"><a class="nav-link" href="meus_dados_admin.php"><i class="bi bi-person-circle"></i> Meus Dados</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-chat-dots"></i> Mensagens</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-gear"></i> Configuração</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Conteúdo Principal -->
<div class="container container-content">
    <h3 class="mb-4"><i class="bi bi-people-fill"></i> Lista de Usuários</h3>

    <!-- Barra de Pesquisa -->
    <form method="get" class="row mb-3">
        <div class="col-md-10">
            <input type="text" name="pesquisa" class="form-control" placeholder="Pesquisar por nome ou email..." value="<?= htmlspecialchars($pesquisa) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100"><i class="bi bi-search"></i> Buscar</button>
        </div>
    </form>

    <!-- Tabela -->
    <table class="table table-bordered table-hover table-striped">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Tipo</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nome']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['tipo']) ?></td>
                        <td>
                            <!-- Botão Modal Editar -->
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editarModal<?= $row['id'] ?>">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <!-- Botão Excluir -->
                            <a href="excluir_usuario.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Deseja realmente excluir este usuário?')">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>

                    <!-- Modal de Edição -->
                    <div class="modal fade" id="editarModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="editarLabel<?= $row['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="atualizar_usuario.php" method="post">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title" id="editarLabel<?= $row['id'] ?>"><i class="bi bi-pencil-square"></i> Editar Usuário</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="mb-3">
                                            <label for="nome<?= $row['id'] ?>" class="form-label">Nome:</label>
                                            <input type="text" class="form-control" id="nome<?= $row['id'] ?>" name="nome" value="<?= htmlspecialchars($row['nome']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email<?= $row['id'] ?>" class="form-label">Email:</label>
                                            <input type="email" class="form-control" id="email<?= $row['id'] ?>" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tipo<?= $row['id'] ?>" class="form-label">Tipo:</label>
                                            <select class="form-select" id="tipo<?= $row['id'] ?>" name="tipo" required>
                                                <option value="admin" <?= $row['tipo'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                                <option value="indigena" <?= $row['tipo'] === 'indigena' ? 'selected' : '' ?>>Indígena</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">Salvar</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Nenhum usuário encontrado.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
