<?php include("conexao.php"); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background: url('fundo.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            margin: 0;
        }
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: inherit;
            filter: blur(6px);
            z-index: -1;
        }
        .card {
            background-color: rgba(0, 0, 0, 0.6);
            color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            width: 100%;
            max-width: 350px;
            padding: 20px;
        }
        .card h4 {
            color: #fff;
        }
        .form-control {
            background-color: rgba(255, 255, 255, 0.9);
            border: 1px solid #ddd;
        }
        .btn-primary {
            background-color: #43a047;
            border: none;
        }
        .btn-primary:hover {
            background-color: #388e3c;
        }
        .btn-secondary {
            background-color: #37474f;
            border: none;
        }
        .btn-secondary:hover {
            background-color: #263238;
        }
        .btn-outline-light:hover {
            background-color: #c8e6c9;
            color: black;
        }
        .form-label, .card a {
            color: #fff;
        }

        /* Responsividade adicional */
        @media (max-width: 576px) {
            .card {
                width: 90%; /* A largura do card diminui em dispositivos móveis */
            }
            .btn-primary, .btn-secondary, .btn-outline-light {
                font-size: 14px; /* Ajustando o tamanho do botão */
            }
        }

        @media (max-width: 768px) {
            .card {
                width: 80%; /* Ajuste para telas médias */
            }
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="card p-4 shadow" data-aos="fade-down">
        <h4 class="text-center mb-3"><i class="bi bi-person-plus"></i> Cadastro</h4>
        <form method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label"><i class="bi bi-person"></i> Nome</label>
                <input type="text" name="nome" id="nome" class="form-control" required />
            </div>
            <div class="mb-3">
                <label for="email" class="form-label"><i class="bi bi-envelope"></i> Email</label>
                <input type="email" name="email" id="email" class="form-control" required />
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label"><i class="bi bi-lock"></i> Senha</label>
                <input type="password" name="senha" id="senha" class="form-control" required />
            </div>
            <div class="mb-3">
                <select name="tipo" class="form-select" required>
                    <option value="">Tipo de usuário</option>
                    <option value="admin">Admin</option>
                    <option value="indigena">Indígena</option>
                </select>
            </div>
            <button type="submit" name="cadastrar" class="btn btn-primary w-100 mb-2">Cadastrar</button>
            <a href="index.php" class="btn btn-secondary w-100">Voltar ao login</a>
        </form>
    </div>

    <?php
    if (isset($_POST['cadastrar'])) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $tipo = $_POST['tipo'];

        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $email, $senha, $tipo);
        if ($stmt->execute()) {
            echo "<script>alert('Usuário cadastrado com sucesso!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Erro ao cadastrar usuário');</script>";
        }
        $stmt->close();
    }
    ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            easing: 'ease-out',
            once: true,
        });
    </script>
</body>
</html>
