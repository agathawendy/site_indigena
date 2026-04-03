<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: index.php");
    exit;
}
date_default_timezone_set('America/Sao_Paulo');

// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_indigena";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Consultando a quantidade de usuários
$sql_usuarios = "SELECT COUNT(*) AS total_usuarios FROM usuarios";
$result_usuarios = $conn->query($sql_usuarios);
$row_usuarios = $result_usuarios->fetch_assoc();
$total_usuarios = $row_usuarios['total_usuarios'];

// Consultando a quantidade de produtos
$sql_produtos = "SELECT COUNT(*) AS total_produtos FROM produtos";
$result_produtos = $conn->query($sql_produtos);
$row_produtos = $result_produtos->fetch_assoc();
$total_produtos = $row_produtos['total_produtos'];

// Última atualização de senha entre usuários indígenas
$sql_data_indigenas = "SELECT MAX(ultima_senha_atualizacao) AS ultima_data FROM usuarios WHERE tipo = 'indigena' AND ultima_senha_atualizacao IS NOT NULL";
$result_data = $conn->query($sql_data_indigenas);
$row_data = $result_data->fetch_assoc();
$data_indigenas = $row_data['ultima_data'] ? date("d/m/Y", strtotime($row_data['ultima_data'])) : "Nenhuma atualização registrada";

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Área Admin</title>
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
        #relogio {
            font-size: 1.5rem;
            font-weight: bold;
            color: #14532d;
        }
        .card {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s forwards;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<!-- Menu Responsivo -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-shield-lock"></i> Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-house-door"></i> Início</a></li>
                <li class="nav-item"><a class="nav-link" href="usuarios.php"><i class="bi bi-people"></i> Usuários</a></li>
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
    <h3><i class="bi bi-person-lock"></i> Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario']); ?> (Admin)</h3>
    <hr>

    <!-- Relógio -->
    <div class="mb-4">
        <h5>⏰ Horário Atual:</h5>
        <div id="relogio"></div>
    </div>

    <!-- Cards com informações -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title"><i class="bi bi-people-fill text-primary"></i> Usuários Cadastrados</h5>
                    <h3><?php echo $total_usuarios; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title"><i class="bi bi-box-seam-fill text-success"></i> Produtos Cadastrados</h5>
                    <h3><?php echo $total_produtos; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title"><i class="bi bi-key-fill text-warning"></i> Última Senha Atualizada (Indígenas)</h5>
                    <h5><i class="bi bi-calendar-check text-success me-1"></i> <?php echo $data_indigenas; ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Relógio em tempo real
    function atualizarRelogio() {
        const agora = new Date();
        const hora = agora.toLocaleTimeString('pt-BR');
        document.getElementById('relogio').textContent = hora;
    }
    setInterval(atualizarRelogio, 1000);
    atualizarRelogio();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
