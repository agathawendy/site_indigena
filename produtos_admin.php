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
    die("Falha na conexão: " . $conn->connect_error);
}

// Filtro de pesquisa
$filtro = "";
if (isset($_GET['busca'])) {
    $busca = "%" . $_GET['busca'] . "%";
    $sql_produtos = "SELECT produtos.*, usuarios.email FROM produtos 
                     JOIN usuarios ON produtos.usuario_id = usuarios.id 
                     WHERE usuarios.email LIKE ? OR produtos.watzap LIKE ?";
    $stmt_produtos = $conn->prepare($sql_produtos);
    $stmt_produtos->bind_param("ss", $busca, $busca);
} else {
    $sql_produtos = "SELECT produtos.*, usuarios.email FROM produtos 
                     JOIN usuarios ON produtos.usuario_id = usuarios.id";
    $stmt_produtos = $conn->prepare($sql_produtos);
}
$stmt_produtos->execute();
$result_produtos = $stmt_produtos->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #e8f5e9;
        }
        .navbar {
            background-color: #14532d;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand,
        .nav-link,
        .navbar-toggler-icon {
            color: #ffffff !important;
        }
        .nav-link {
            padding-left: 15px;
            padding-right: 15px;
            transition: color 0.2s ease-in-out;
        }
        .nav-link:hover {
            color: #c9f4d2 !important;
        }
        .nav-item .nav-link.active {
            font-weight: bold;
            border-bottom: 2px solid #c9f4d2;
        }
        .container-content {
            margin-top: 30px;
        }
        .table th {
            background-color: #14532d;
            color: white;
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

<!-- Conteúdo Principal -->
<div class="container container-content">
    <h3><i class="bi bi-person-badge"></i> Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario']); ?> (Admin)</h3>
    <hr>

    <h4>Todos os Produtos Cadastrados</h4>

    <!-- Formulário de busca -->
    <form class="d-flex mb-3" method="GET" action="">
        <input class="form-control me-2" type="search" name="busca" placeholder="Buscar por e-mail ou WhatsApp" aria-label="Search" value="<?php echo isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : ''; ?>">
        <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i> Buscar</button>
    </form>

    

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Produto</th>
                    <th>Descrição</th>
                    <th>Quantidade</th>
                    <th>Categoria</th>
                    <th>Contato (WhatsApp)</th>
                    <th>Usuário (Email)</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_produtos->num_rows > 0): ?>
                    <?php while ($produto = $result_produtos->fetch_assoc()) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                            <td><?php echo htmlspecialchars($produto['descricao']); ?></td>
                            <td><?php echo htmlspecialchars($produto['quantidade']); ?></td>
                            <td><?php echo htmlspecialchars($produto['categoria']); ?></td>
                            <td><?php echo htmlspecialchars($produto['watzap']); ?></td>
                            <td><?php echo htmlspecialchars($produto['email']); ?></td>
                            <td>
                                <?php if ($produto['foto']) : ?>
                                    <img src="fotos_produtos/<?php echo $produto['foto']; ?>" alt="Foto do produto" width="50">
                                <?php else : ?>
                                    <span>Sem foto</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Nenhum produto encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
