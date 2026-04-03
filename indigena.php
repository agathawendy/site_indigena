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

// Pegando o ID do usuário logado
$nome_usuario = $_SESSION['usuario'];
$sql_usuario = "SELECT id FROM usuarios WHERE nome = ?";
$stmt_usuario = $conn->prepare($sql_usuario);
$stmt_usuario->bind_param("s", $nome_usuario);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();
$usuario = $result_usuario->fetch_assoc();

$usuario_id = $usuario['id'];

// Buscar os produtos do usuário
$sql_produtos = "SELECT * FROM produtos WHERE usuario_id = ?";
$stmt_produtos = $conn->prepare($sql_produtos);
$stmt_produtos->bind_param("i", $usuario_id);
$stmt_produtos->execute();
$result_produtos = $stmt_produtos->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meus Produtos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f5f4;
        }
        .navbar {
            background-color: #2d4739;
        }
        .navbar-brand,
        .nav-link,
        .navbar-toggler-icon {
            color: #fff !important;
        }
        .nav-link:hover {
            color: #c7f5e0 !important;
        }
        .container-content {
            margin-top: 30px;
        }
        .card-produto {
            margin-bottom: 20px;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .card-img-top {
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.card-img-top:hover {
    transform: scale(1.05);
}


/* Tema escuro baseado em checkbox */
body.dark-mode {
    background-color: #1a1a1a;
    color: #f0f0f0;
}

body.dark-mode .navbar {
    background-color: #1c3b2e;
}

body.dark-mode .card {
    background-color: #2c2c2c;
    color: #fff;
    border-color: #444;
}

body.dark-mode .card .btn {
    background-color: #295a42;
    border: none;
}

body.dark-mode .nav-link {
    color: #d4f3e5 !important;
}

body.dark-mode .nav-link:hover {
    color: #80e1bb !important;
}

/* Switch personalizado */
.theme-switch {
    display: flex;
    align-items: center;
    cursor: pointer;
    margin-left: 15px;
}

.theme-switch input {
    display: none;
}

.slider {
    width: 50px;
    height: 25px;
    background-color: #f3f5f4;
    border-radius: 50px;
    position: relative;
    transition: background-color 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 6px;
}

.slider .icon-sun, .slider .icon-moon {
    color: black;
    font-size: 14px;
    transition: opacity 0.3s ease;
}

.slider .icon-moon {
    color: #FFFF00;
    font-size: 14px;
    transition: opacity 0.3s ease;
}

.slider .icon-moon {
    opacity: 0;
}

#toggle-darkmode:checked + .slider {
    background-color: black;
    border-color: #ffffff;
}

#toggle-darkmode:checked + .slider .icon-sun {
    opacity: 0;
}

#toggle-darkmode:checked + .slider .icon-moon {
    opacity: 1;
}










.tooltip-darkmode {
    position: absolute;
    top: 60px; /* mais abaixo do botão */
    left: 20px; /* levemente à direita */
    background-color: #333;
    color: #fff;
    padding: 10px 14px;
    border-radius: 12px;
    font-size: 13px;
    white-space: nowrap;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    pointer-events: none;
    z-index: 1000;
    font-family: 'Comic Sans MS', cursive, sans-serif;
    box-shadow: 2px 2px 6px rgba(0,0,0,0.3);
}

/* Setinha do balão voltada para cima e à esquerda */
.tooltip-darkmode::after {
    content: "";
    position: absolute;
    top: -8px;
    left: 25px;
    border-width: 8px;
    border-style: solid;
    border-color: transparent transparent #333 transparent;
}

/* Aparecer ao passar o mouse */
.theme-switch-container:hover .tooltip-darkmode {
    opacity: 1;
    transform: translateY(0);
}

    </style>
</head>
<body>

<!-- Menu Responsivo -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-tree"></i> Indígena</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="indigena.php"><i class="bi bi-house-door"></i> Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="produto.php"><i class="bi bi-plus-circle"></i> Cadastrar Produto</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="meus_produtos.php"><i class="bi bi-box-seam"></i> Meus Produtos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-chat-dots"></i> Minhas Mensagens</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="meus_dados.php"><i class="bi bi-person-circle"></i> Meus Dados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
                </li>



<li class="nav-item">
    <div class="theme-switch-container">
        <label class="theme-switch">
            <input type="checkbox" id="toggle-darkmode">
            <span class="slider">
                <i class="bi bi-sun-fill icon-sun"></i>
                <i class="bi bi-moon-fill icon-moon"></i>
            </span>
        </label>
        <div class="tooltip-darkmode">Você pode Utilizar o Modo Floresta aqui!</div>
    </div>
</li>


            </ul>
        </div>
    </div>
</nav>

<!-- Conteúdo Principal -->
<div class="container container-content">
    <h3><img src="homem.png" alt="Usuário" style="width: 40px; height: 40px; border-radius: 50%; margin-left: 10px; vertical-align: middle;"> Olá, <?php echo htmlspecialchars($_SESSION['usuario']); ?> (Indígena)</h3>
    <hr>

    <h4>Meus Produtos</h4>
    <div class="row">
        <?php while ($produto = $result_produtos->fetch_assoc()) : ?>
            <div class="col-md-4">
                <div class="card card-produto">
                    <?php if ($produto['foto']): ?>
                        <img src="fotos_produtos/<?php echo $produto['foto']; ?>" class="card-img-top" alt="Foto do produto">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/300x200?text=Sem+Foto" class="card-img-top" alt="Imagem padrão">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($produto['nome']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($produto['descricao']); ?></p>
                        <p class="card-text"><strong>Categoria:</strong> <?php echo htmlspecialchars($produto['categoria']); ?></p>
                        <p class="card-text"><strong>Quantidade:</strong> <?php echo htmlspecialchars($produto['quantidade']); ?></p>
                        <a href="https://wa.me/<?php echo htmlspecialchars($produto['watzap']); ?>" class="btn btn-success" target="_blank">
                            <i class="bi bi-whatsapp"></i> Contatar via WhatsApp
                        </a>
                    </div>

                   <!-- <div class="card-footer text-center">
                        <a href="editar_produto.php?id=<?php echo $produto['id']; ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Editar
                        </a>
                        <a href="deletar_produto.php?id=<?php echo $produto['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                            <i class="bi bi-trash"></i> Excluir
                        </a>
                    </div>-->


                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toggle = document.getElementById('toggle-darkmode');

    // Ao carregar a página, verificar se o modo escuro está ativado no localStorage
    if (localStorage.getItem('modo_escuro') === 'true') {
        document.body.classList.add('dark-mode');
        toggle.checked = true;
    }

    // Listener para alternar tema e salvar preferência
    toggle.addEventListener('change', function () {
        document.body.classList.toggle('dark-mode', this.checked);
        localStorage.setItem('modo_escuro', this.checked); // Salva a escolha
    });
</script>



</body>
</html>
