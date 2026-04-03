-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14/04/2025 às 01:45
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistema_indigena`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `quantidade` int(11) NOT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `watzap` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `usuario_id`, `nome`, `descricao`, `quantidade`, `categoria`, `foto`, `data_cadastro`, `watzap`) VALUES
(1, 1, 'Artesanato indígena ', 'Feito com buriti o artesanato de enfeito oooooo', 1, 'artesanato', '67fbe30c91631.jpeg', '2025-04-13 15:20:29', '+559499443670'),
(3, 1, 'Madeira extraida aaaaaayyyyyuuuu', 'madeira extraida  legalmente eeeeeeee', 2, 'artesanato', '67fbe3172f1b9.jpg', '2025-04-13 15:47:38', '+55949914443670'),
(4, 4, 'pote de barro', 'pote ', 2, 'artesanato', 'produto_67fbe5a912b93.jfif', '2025-04-13 16:26:17', '94991443670');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('admin','indigena') NOT NULL,
  `contato` varchar(20) DEFAULT NULL,
  `aldeia` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `contato`, `aldeia`) VALUES
(1, 'Wilker José Caminha dos Santos ', 'wilkercaminha@gmail.com', '$2y$10$mZDX1q.cjwIS0virbWgHT.MBuEppX8bAQMxUfCfWXAgINFPeOrmam', 'indigena', '94991443670', 'Gorotire5255'),
(3, 'Wilker José Caminha dos Santos ', 'wilkeradmin@admin.com.br', '$2y$10$v2RTLsYK/DxQUwpHiUg4N.053kYRsbZFwMsHSLSeUNdDMNCARLGyS', 'admin', NULL, NULL),
(4, 'maria de jesus ', 'mariadejesus@gmail.com', '$2y$10$aTnQQbwPTSuzdoLbV45.hOaCwC2RJGedfOXhK2lV.eNeUOvECfE2G', 'indigena', NULL, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `produtos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
