<?php
session_start();
if (isset($_SESSION['usuario'])) {
    if ($_SESSION['tipo'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: indigena.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Adicionando meta tag para responsividade -->
    <title>Login</title>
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
            width: 100%; /* Ajustando para se adaptar a telas pequenas */
            max-width: 350px; /* Limite máximo para telas grandes */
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
        <h4 class="text-center mb-3"><i class="bi bi-box-arrow-in-right"></i> Login</h4>
        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label"><i class="bi bi-envelope"></i> Email</label>
                <input type="email" id="email" name="email" class="form-control" required/>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label"><i class="bi bi-lock"></i> Senha</label>
                <input type="password" id="senha" name="senha" class="form-control" required/>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-2">Entrar</button>
            <a href="register.php" class="btn btn-secondary w-100">Cadastrar</a>
            <button type="button" class="btn btn-outline-light w-100 mt-2" data-bs-toggle="modal" data-bs-target="#faqModal">
                <i class="bi bi-info-circle"></i> FAQ
            </button>
        </form>
    </div>

    <!-- Modal FAQ -->
    <div class="modal fade" id="faqModal" tabindex="-1" aria-labelledby="faqModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header">
                    <h5 class="modal-title" id="faqModalLabel"><i class="bi bi-info-circle"></i> Sobre o Projeto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Este projeto é uma iniciativa da <strong>Universidade do Estado do Pará</strong>, em parceria com as <strong>lideranças indígenas</strong>,
                        com o objetivo de construir uma plataforma voltada à <strong>valorização</strong>, <strong>inclusão</strong> e <strong>preservação dos aspectos indígenas regionais</strong>.
                    </p>
                    <p>
                        A proposta também visa fomentar uma <strong>visão empreendedora</strong> nas comunidades indígenas, respeitando suas tradições,
                        saberes e identidades culturais únicas.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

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
