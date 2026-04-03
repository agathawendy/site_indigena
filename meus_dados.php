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
    die("Erro de conexão: " . $conn->connect_error);
}

$nome_usuario = $_SESSION['usuario'];
$sql = "SELECT * FROM usuarios WHERE nome = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nome_usuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

// Atualizar dados básicos
if (isset($_POST['atualizar_dados'])) {
    $novo_nome = $_POST['nome'];
    $novo_contato = $_POST['contato'];
    $nova_aldeia = $_POST['aldeia'];

    $sql_update = "UPDATE usuarios SET nome = ?, contato = ?, aldeia = ? WHERE id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("sssi", $novo_nome, $novo_contato, $nova_aldeia, $usuario['id']);
    $stmt_update->execute();
    $_SESSION['usuario'] = $novo_nome;

    $_SESSION['mensagem'] = "Dados atualizados com sucesso!";
    header("Location: meus_dados.php");
    exit;
}

// Atualizar e-mail e senha
if (isset($_POST['atualizar_email_senha'])) {
    $novo_email = $_POST['email'];
    $nova_senha = $_POST['senha'] ? password_hash($_POST['senha'], PASSWORD_DEFAULT) : null;

    if ($nova_senha) {
        $data_atualizacao = date("Y-m-d H:i:s");
        $sql_update = "UPDATE usuarios SET email = ?, senha = ?, ultima_senha_atualizacao = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("sssi", $novo_email, $nova_senha, $data_atualizacao, $usuario['id']);
    } else {
        $sql_update = "UPDATE usuarios SET email = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("si", $novo_email, $usuario['id']);
    }

    $stmt_update->execute();

    $_SESSION['mensagem'] = "Email e senha atualizados com sucesso!";
    header("Location: meus_dados.php");
    exit;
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
            background-color: #f3f5f4;
        }
        .navbar {
            background-color: #2d4739;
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
        background-color: rgba(0, 0, 0, 0.2); /* Preto com 20% de opacidade */
        color: #fff; /* Texto branco */
        border: 1px solid #ccc; /* Borda leve */
    }
    .campo-email:focus {
        background-color: rgba(0, 0, 0, 0.2); /* Mantém a cor de fundo preta mesmo no foco */
        color: #fff; /* Garante que o texto continue branco */
        border-color: #80bdff; /* Borda mais clara no foco */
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

<!-- Menu -->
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

<!-- Conteúdo -->
<div class="container container-content">
    <h3><img src="homem.png" alt="Usuário" style="width: 40px; height: 40px; border-radius: 50%; margin-left: 10px; vertical-align: middle;"></i> Meus Dados</h3>

    <!-- Mensagem de confirmação -->
    <?php if (isset($_SESSION['mensagem'])): ?>
        <div id="mensagem" class="alert alert-success">
            <?php echo $_SESSION['mensagem']; ?>
            <?php unset($_SESSION['mensagem']); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Card Dados Pessoais -->
        <div class="col-md-6">
            <form method="POST" action="meus_dados.php">
                <div class="card">
                    <div class="card-header bg-success text-white">Informações Pessoais</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Nome</label>
                            <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($usuario['nome']); ?>">
                        </div>
                        <div class="mb-3">
                            <label>Contato (WhatsApp)</label>
                            <input type="text" name="contato" class="form-control" value="<?php echo htmlspecialchars($usuario['contato']); ?>">
                        </div>
                        <div class="mb-3">
                            <label>Aldeia</label>
                            <input type="text" name="aldeia" class="form-control" value="<?php echo htmlspecialchars($usuario['aldeia']); ?>">
                        </div>
                        <button type="submit" name="atualizar_dados" class="btn btn-success"><i class="bi bi-check-circle"></i> Salvar Dados</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Card Email e Senha -->
        <div class="col-md-6">
            <form method="POST" action="meus_dados.php">
                <div class="card">
                    <div class="card-header bg-warning text-dark">Email e Senha</div>
                    <div class="card-body">
                        <!--<div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($usuario['email']); ?>" readonly>
                        </div>-->
                        <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control campo-email" value="<?php echo htmlspecialchars($usuario['email']); ?>" readonly>
</div>
                        <div class="mb-3">
                            <label>Nova Senha (deixe em branco para não mudar)</label>
                            <input type="password" name="senha" class="form-control">
                        </div>
                        <button type="submit" name="atualizar_email_senha" class="btn btn-warning"> <i class="bi bi-check-circle"></i> Salvar Email/Senha</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Verifica se a mensagem de sucesso existe
    window.onload = function() {
        const mensagem = document.getElementById('mensagem');
        if (mensagem) {
            // Define um tempo para desaparecer a mensagem após 3 segundos
            setTimeout(function() {
                mensagem.style.opacity = 0;
                setTimeout(function() {
                    mensagem.style.display = 'none';
                }, 500); // Tempo de animação para desaparecer completamente
            }, 3000); // Tempo de espera de 3 segundos
        }
    }
</script>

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
