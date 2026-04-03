<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'indigena') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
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
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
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






/* Estilização do formulário no modo escuro */
body.dark-mode .container-content {
    background-color: #2a2a2a;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    color: #fff;
}

body.dark-mode label,
body.dark-mode .form-label {
    color: #dcdcdc;
}

body.dark-mode input[type="text"],
body.dark-mode input[type="number"],
body.dark-mode input[type="file"],
body.dark-mode select,
body.dark-mode textarea {
    background-color: #1e1e1e;
    border: 1px solid #444;
    color: #f0f0f0;
}

body.dark-mode input[type="text"]::placeholder,
body.dark-mode textarea::placeholder {
    color: #aaa;
}

body.dark-mode .form-select {
    background-color: #1e1e1e;
    color: #f0f0f0;
}

body.dark-mode .btn-success {
    background-color: #3e8e5c;
    border-color: #3e8e5c;
}

body.dark-mode .btn-success:hover {
    background-color: #2d734a;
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
        </div>
    </div>
</nav>

<!-- Conteúdo Principal -->
<div class="container container-content">
    <h4><i class="bi bi-plus-circle"></i> Cadastrar Novo Produto</h4>
    <form action="salvar_produto.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome do Produto</label>
            <input type="text" class="form-control" id="nome" name="nome" required>
        </div>
        
        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3" required></textarea>
        </div>
        
        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" class="form-control" id="quantidade" name="quantidade" required>
        </div>

        <div class="mb-3">
            <label for="categoria" class="form-label">Categoria</label>
            <select class="form-select" id="categoria" name="categoria" required>
                <option value="">Selecione...</option>
                <option value="artesanato">Artesanato</option>
                <option value="alimento">Alimento</option>
                <option value="vestimenta">Vestimenta</option>
                <option value="outro">Outro</option>
            </select>
        </div>

        <!-- Campo WhatsApp -->
        <div class="mb-3">
            <label for="watzap" class="form-label">WhatsApp para Contato</label>
            <input type="text" class="form-control" id="watzap" name="watzap" placeholder="+55 (94) xxxxx-xxxx" required>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto do Produto</label>
            <input class="form-control" type="file" id="foto" name="foto" accept="image/*">
        </div>
        
        <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Salvar Produto</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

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

</html>
