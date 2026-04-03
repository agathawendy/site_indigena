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

        /* Tema escuro */
        body.dark-mode {
            background-color: #1a1a1a;
            color: #f0f0f0;
        }

        body.dark-mode .navbar {
            background-color: #1c3b2e;
        }

        body.dark-mode .card,
        body.dark-mode .modal-content {
            background-color: #2c2c2c;
            color: #fff;
        }

        body.dark-mode .table {
            color: #fff;
        }

        body.dark-mode .table-striped tbody tr:nth-of-type(odd) {
            background-color: #2a2a2a;
        }

        body.dark-mode .table-striped tbody tr:nth-of-type(even) {
            background-color: #242424;
        }

        body.dark-mode .btn {
            border: none;
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background-color: #1f1f1f;
            color: #fff;
            border-color: #555;
        }

        /* Switch e tooltip */
        .theme-switch-container {
            position: relative;
            margin-left: 15px;
        }

        .theme-switch {
            display: flex;
            align-items: center;
            cursor: pointer;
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

        .slider .icon-sun,
        .slider .icon-moon {
            color: black;
            font-size: 14px;
            transition: opacity 0.3s ease;
        }

        .slider .icon-moon {
            color: #FFFF00;
            opacity: 0;
        }

        #toggle-darkmode:checked + .slider {
            background-color: black;
        }

        #toggle-darkmode:checked + .slider .icon-sun {
            opacity: 0;
        }

        #toggle-darkmode:checked + .slider .icon-moon {
            opacity: 1;
        }

        .tooltip-darkmode {
            position: absolute;
            top: 60px;
            left: 20px;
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

        .tooltip-darkmode::after {
            content: "";
            position: absolute;
            top: -8px;
            left: 25px;
            border-width: 8px;
            border-style: solid;
            border-color: transparent transparent #333 transparent;
        }

        .theme-switch-container:hover .tooltip-darkmode {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-tree"></i> Indígena</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="indigena.php"><i class="bi bi-house-door"></i> Início</a></li>
                <li class="nav-item"><a class="nav-link" href="produto.php"><i class="bi bi-plus-circle"></i> Cadastrar Produto</a></li>
                <li class="nav-item"><a class="nav-link" href="meus_produtos.php"><i class="bi bi-box-seam"></i> Meus Produtos</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-chat-dots"></i> Minhas Mensagens</a></li>
                <li class="nav-item"><a class="nav-link" href="meus_dados.php"><i class="bi bi-person-circle"></i> Meus Dados</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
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

<div class="container container-content">
    <h3><img src="homem.png" alt="Usuário" style="width: 40px; height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 10px;"> Olá, <?php echo htmlspecialchars($_SESSION['usuario']); ?> (Indígena)</h3>
    <hr>
    <h4>Meus Produtos</h4>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Descrição</th>
                    <th>Quantidade</th>
                    <th>Categoria</th>
                    <th>Contato</th>
                    <th>Foto</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($produto = $result_produtos->fetch_assoc()) : ?>
                    <tr>
                        <td><?= htmlspecialchars($produto['nome']) ?></td>
                        <td><?= htmlspecialchars($produto['descricao']) ?></td>
                        <td><?= htmlspecialchars($produto['quantidade']) ?></td>
                        <td><?= htmlspecialchars($produto['categoria']) ?></td>
                        <td><?= htmlspecialchars($produto['watzap']) ?></td>
                        <td>
                            <?php if ($produto['foto']) : ?>
                                <img src="fotos_produtos/<?= $produto['foto'] ?>" width="50" alt="Foto">
                            <?php else : ?>
                                <span>Sem foto</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-warning btn-sm btn-editar" data-bs-toggle="modal" data-bs-target="#editarProdutoModal"
                                data-id="<?= $produto['id'] ?>"
                                data-nome="<?= htmlspecialchars($produto['nome']) ?>"
                                data-descricao="<?= htmlspecialchars($produto['descricao']) ?>"
                                data-quantidade="<?= htmlspecialchars($produto['quantidade']) ?>"
                                data-categoria="<?= htmlspecialchars($produto['categoria']) ?>"
                                data-watzap="<?= htmlspecialchars($produto['watzap']) ?>">
                                <i class="bi bi-pencil-square"></i> Editar
                            </button>
                            <a href="deletar_produto.php?id=<?= $produto['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                                <i class="bi bi-trash"></i> Excluir
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="editarProdutoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="editar_produto.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Produto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="produtoId" id="produtoId">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" class="form-control" name="produtoNome" id="produtoNome" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea class="form-control" name="produtoDescricao" id="produtoDescricao" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantidade</label>
                        <input type="number" class="form-control" name="produtoQuantidade" id="produtoQuantidade" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoria</label>
                        <input type="text" class="form-control" name="produtoCategoria" id="produtoCategoria" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" class="form-control" name="watzap" id="watzap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control" name="produtoFoto" id="produtoFoto">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.btn-editar').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('produtoId').value = this.getAttribute('data-id');
            document.getElementById('produtoNome').value = this.getAttribute('data-nome');
            document.getElementById('produtoDescricao').value = this.getAttribute('data-descricao');
            document.getElementById('produtoQuantidade').value = this.getAttribute('data-quantidade');
            document.getElementById('produtoCategoria').value = this.getAttribute('data-categoria');
            document.getElementById('watzap').value = this.getAttribute('data-watzap');
        });
    });

    document.getElementById('toggle-darkmode').addEventListener('change', function () {
        document.body.classList.toggle('dark-mode', this.checked);
    });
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
