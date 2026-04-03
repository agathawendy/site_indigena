<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Escolha de Idioma</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500&display=swap" rel="stylesheet">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Roboto', sans-serif;
      overflow: hidden;
      position: relative;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('fundo.jpg');
      background-size: cover;
      background-position: center;
      filter: blur(10px);
      z-index: -1;
    }

    .split {
      position: fixed;
      width: 50%;
      height: 100%;
      top: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      font-size: 2rem;
      text-align: center;
      cursor: pointer;
      transition: transform 0.4s ease, opacity 0.3s ease, z-index 0.2s;
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      overflow: hidden;
    }

    .split:hover {
      transform: scale(1.02);
      z-index: 10;
    }

    .split:hover .overlay {
      backdrop-filter: blur(4px);  /* Menos intensidade no blur */
      background-color: rgba(255, 255, 255, 0.3);  /* Sem a cor muito forte */
    }

    .left {
      left: 0;
      background-image: url('fundo.png');
      animation: slideInLeft 0.6s ease-out;
    }

    .right {
      right: 0;
      background-image: url('fundo.png');
      animation: slideInRight 0.6s ease-out;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      backdrop-filter: blur(6px);
      background-color: rgba(255, 255, 255, 0.4);
      z-index: 1;
      transition: backdrop-filter 0.3s ease, background-color 0.3s ease;
    }

    .text {
      z-index: 2;
      position: relative;
      color: #000;
      text-shadow: 0px 1px 3px rgba(255,255,255,0.9);
      margin-bottom: 20px; /* Espaçamento entre o texto e a imagem */
    }

    .split img {
      width: 80%; /* Ajuste o tamanho das imagens */
      max-width: 150px; /* Limita o tamanho máximo das imagens */
      height: auto;
      margin-top: 20px; /* Espaçamento entre o texto e a imagem */
      border-radius: 8px; /* Adiciona borda arredondada nas imagens */
    }

    @keyframes slideInLeft {
      from { transform: translateX(-100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    @keyframes slideInRight {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .slide-out-left {
      transform: translateX(-100%);
      opacity: 0;
    }

    .slide-out-right {
      transform: translateX(100%);
      opacity: 0;
    }
  </style>
</head>
<body>

  <!-- Português -->
  <div class="split left" id="left" onclick="goTo('logar.php', 'left')">
    <div class="overlay"></div>
    <div class="text">
      <strong>Português</strong><br><small>Entrar com Português</small>
      <center><img src="brasil.png" alt="Bandeira do Brasil"></center>
    </div>
  </div>

  <!-- Kayapó -->
  <div class="split right" id="right" onclick="goTo('kayapo.php', 'right')">
    <div class="overlay"></div>
    <div class="text">
      <strong>Kayapó</strong><br><small>Ikatu jê </small>
      <center><img src="homem.png" alt="Imagem do Homem Kayapó"></center>
    </div>
  </div>

  <script>
    function goTo(url, side) {
      const left = document.getElementById('left');
      const right = document.getElementById('right');

      if (side === 'left') {
        right.classList.add('slide-out-right');
        left.classList.add('slide-out-left');
      } else {
        left.classList.add('slide-out-left');
        right.classList.add('slide-out-right');
      }

      setTimeout(() => {
        window.location.href = url;
      }, 600); // Tempo de transição ajustado para 0.6s
    }
  </script>
</body>
</html>
