-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Tempo de geração: 19/04/2026 às 14:58
-- Versão do servidor: 8.0.45
-- Versão do PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `n2w_base`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `campeonatos`
--

CREATE TABLE `campeonatos` (
  `id` int UNSIGNED NOT NULL,
  `usuario` varchar(32) NOT NULL,
  `nome` text NOT NULL,
  `times` mediumtext NOT NULL,
  `jogos` varchar(3) NOT NULL,
  `rodada` varchar(3) NOT NULL,
  `status` int NOT NULL,
  `data_criacao` datetime NOT NULL,
  `data_inicio` datetime NOT NULL,
  `data_termino` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Despejando dados para a tabela `campeonatos`
--

INSERT INTO `campeonatos` (`id`, `usuario`, `nome`, `times`, `jogos`, `rodada`, `status`, `data_criacao`, `data_inicio`, `data_termino`) VALUES
(1, '', 'Teste', 'barcelona, real madrid, inter, milan', '6', '1', 1, '2013-11-29 22:29:43', '2013-11-29 22:29:43', '0000-00-00 00:00:00'),
(2, '', 'ASD', 'a, b, c, d', '6', '3', 0, '2014-04-17 19:03:42', '2014-04-17 19:03:42', '0000-00-00 00:00:00'),
(3, 'S1LX3537', 'teste jefsu', 'são paulo, corinthians, cruzeiro, bota fogo', '6', '1', 0, '2016-11-23 22:42:22', '2016-11-23 22:42:22', '0000-00-00 00:00:00'),
(4, 'UT2DK0325', 'Teste', 'time 1, time 2, time 3', '6', '6', 1, '2017-08-19 16:29:22', '2017-08-19 16:29:22', '2019-01-08 01:08:46'),
(5, 'S2DR2110', 'Teste', 'Time a, time b, time c', '6', '2', 0, '2018-03-12 20:07:16', '2018-03-12 20:07:16', '0000-00-00 00:00:00'),
(6, 'UT2DK0325', 'safskdf', 'time1, time3, santos, palmeras', '6', '1', 0, '2019-01-07 18:51:33', '2019-01-07 18:51:33', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estrutura para tabela `campeonatos_classificacao`
--

CREATE TABLE `campeonatos_classificacao` (
  `id` int UNSIGNED NOT NULL,
  `campeonato` varchar(12) NOT NULL,
  `time` text NOT NULL,
  `pontos` int NOT NULL DEFAULT '0',
  `vitorias` int NOT NULL DEFAULT '0',
  `empates` int NOT NULL DEFAULT '0',
  `derrotas` int NOT NULL DEFAULT '0',
  `g_sofridos` int NOT NULL DEFAULT '0',
  `g_marcados` int NOT NULL DEFAULT '0',
  `g_saldo` int NOT NULL DEFAULT '0',
  `jogos` int NOT NULL DEFAULT '0',
  `status` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Despejando dados para a tabela `campeonatos_classificacao`
--

INSERT INTO `campeonatos_classificacao` (`id`, `campeonato`, `time`, `pontos`, `vitorias`, `empates`, `derrotas`, `g_sofridos`, `g_marcados`, `g_saldo`, `jogos`, `status`) VALUES
(1, '1', 'Barcelona', 5, 1, 2, 0, 0, 1, 1, 3, 0),
(2, '1', 'real madrid', 2, 0, 2, 1, 1, 0, -1, 3, 0),
(3, '1', 'inter', 5, 0, 5, 1, 1, 0, -1, 6, 0),
(4, '1', 'milan', 8, 1, 5, 0, 0, 1, 1, 6, 1),
(5, '2', 'A', 3, 1, 0, 0, 0, 2, 2, 1, 0),
(6, '2', 'b', 0, 0, 0, 0, 0, 0, 0, 0, 0),
(7, '2', 'c', 3, 1, 0, 1, 2, 1, -1, 2, 0),
(8, '2', 'd', 0, 0, 0, 1, 1, 0, -1, 1, 0),
(9, '3', 'São paulo', 0, 0, 0, 0, 0, 0, 0, 0, 0),
(10, '3', 'corinthians', 0, 0, 0, 0, 0, 0, 0, 0, 0),
(11, '3', 'cruzeiro', 0, 0, 0, 0, 0, 0, 0, 0, 0),
(12, '3', 'bota fogo', 0, 0, 0, 0, 0, 0, 0, 0, 0),
(13, '4', 'Time 1', 4, 1, 1, 2, 2, 1, -1, 4, 0),
(14, '4', 'time 2', 6, 2, 0, 1, 1, 2, 1, 3, 1),
(15, '4', 'time 3', 4, 1, 1, 1, 1, 1, 0, 3, 0),
(16, '5', 'Time a', 3, 1, 0, 0, 0, 2, 2, 1, 0),
(17, '5', 'time b', 0, 0, 0, 1, 2, 0, -2, 1, 0),
(18, '5', 'time c', 0, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `campeonatos_jogos`
--

CREATE TABLE `campeonatos_jogos` (
  `id` int UNSIGNED NOT NULL,
  `campeonato` int NOT NULL,
  `partida` int NOT NULL,
  `time1` text NOT NULL,
  `time2` text NOT NULL,
  `gols_t1` varchar(3) NOT NULL DEFAULT '0',
  `gols_t2` varchar(3) NOT NULL DEFAULT '0',
  `gols` text NOT NULL,
  `status` varchar(1) NOT NULL,
  `data_inicio` datetime NOT NULL,
  `data_termino` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Despejando dados para a tabela `campeonatos_jogos`
--

INSERT INTO `campeonatos_jogos` (`id`, `campeonato`, `partida`, `time1`, `time2`, `gols_t1`, `gols_t2`, `gols`, `status`, `data_inicio`, `data_termino`) VALUES
(1, 1, 1, 'Barcelona', 'Milan', '0', '0', '', '2', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 1, 2, 'Barcelona', 'Inter', '1', '0', 'messi - 10', '2', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 1, 3, 'Inter', 'Milan', '0', '0', '', '2', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 1, 4, 'Barcelona', 'Real Madrid', '0', '0', '', '2', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(5, 1, 5, 'Real Madrid', 'Milan', '0', '1', 'kaka - 10', '2', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(6, 1, 6, 'Real Madrid', 'Inter', '0', '0', '', '2', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(7, 1, 7, 'milan', 'Barcelona', '1', '0', 'kaka - 10', '4', '2013-11-29 22:30:48', '2013-11-29 22:30:59'),
(8, 2, 1, 'A', 'C', '2', '0', 'nome - 9##nome - 9', '2', '0000-00-00 00:00:00', '2019-03-11 15:44:33'),
(9, 2, 2, 'C', 'D', '1', '0', 'Romario - 11', '2', '2019-03-11 15:44:33', '2019-03-11 15:59:02'),
(10, 2, 3, 'A', 'B', '0', '1', 'Ronaldo - 9', '1', '2019-03-11 15:59:02', '0000-00-00 00:00:00'),
(11, 2, 4, 'A', 'D', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, 2, 5, 'B', 'C', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(13, 2, 6, 'B', 'D', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(14, 3, 1, 'corinthians', 'cruzeiro', '0', '0', '', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(15, 3, 2, 'cruzeiro', 'bota fogo', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(16, 3, 3, 'são paulo', 'corinthians', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(17, 3, 4, 'corinthians', 'bota fogo', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(18, 3, 5, 'são paulo', 'cruzeiro', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(19, 3, 6, 'são paulo', 'bota fogo', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(20, 4, 1, 'time 2', 'time 3', '2', '0', 'eu - 33##eu - 33', '2', '0000-00-00 00:00:00', '2019-01-07 18:52:14'),
(21, 4, 2, 'time 1', 'time 3', '1', '0', 'aasdasd - 8', '2', '2019-01-07 18:52:14', '2019-01-08 01:07:26'),
(22, 4, 3, 'time 1', 'time 2', '0', '1', 'eu - 33', '2', '2019-01-08 01:07:26', '2019-01-08 01:07:43'),
(23, 4, 4, 'time 3', 'time 2', '1', '0', 'rcd - 7', '2', '2019-01-08 01:07:43', '2019-01-08 01:08:00'),
(24, 4, 5, 'time 3', 'time 1', '0', '0', '', '2', '2019-01-08 01:08:00', '2019-01-08 01:08:03'),
(25, 4, 6, 'time 2', 'time 1', '1', '0', 'eu - 33', '2', '2019-01-08 01:08:03', '2019-01-08 01:08:18'),
(26, 5, 1, 'Time a', 'time b', '2', '0', ' - ## - ', '1', '2019-01-08 01:08:18', '2018-03-12 20:07:41'),
(27, 5, 2, 'Time a', 'time c', '0', '0', '', '1', '2018-03-12 20:07:41', '0000-00-00 00:00:00'),
(28, 5, 3, 'time b', 'time c', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(29, 5, 4, 'time b', 'Time a', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(30, 5, 5, 'time c', 'Time a', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(31, 5, 6, 'time c', 'time b', '0', '0', '', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(32, 4, 7, 'time 2', 'time 3', '2', '1', 'rcd - 7##eu - 33##eu - 33', '4', '2019-01-08 01:08:19', '2019-01-08 01:08:46');

-- --------------------------------------------------------

--
-- Estrutura para tabela `campeonatos_times`
--

CREATE TABLE `campeonatos_times` (
  `id` int UNSIGNED NOT NULL,
  `time` varchar(64) NOT NULL,
  `jogador` varchar(64) NOT NULL,
  `numero` varchar(64) NOT NULL,
  `data` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Despejando dados para a tabela `campeonatos_times`
--

INSERT INTO `campeonatos_times` (`id`, `time`, `jogador`, `numero`, `data`) VALUES
(1, 'Barcelona', '', '', '2013-11-29 22:29:42'),
(2, ' Real Madrid', '', '', '2013-11-29 22:29:42'),
(3, ' Inter', '', '', '2013-11-29 22:29:42'),
(4, ' Milan', '', '', '2013-11-29 22:29:42'),
(5, 'Barcelona', 'messi', '10', '2013-11-29 22:30:09'),
(6, 'Milan', 'kaka', '10', '2013-11-29 22:30:39'),
(7, 'A', '', '', '2014-04-17 19:03:31'),
(8, ' B', '', '', '2014-04-17 19:03:31'),
(9, ' C', '', '', '2014-04-17 19:03:31'),
(10, ' D', '', '', '2014-04-17 19:03:31'),
(11, 'A', 'nome', '9', '2014-04-17 19:04:08'),
(12, 'BARCELONA\nREAL MADRID\nCORINTHIANS\nSANTOS\nCHELSEA\n', '', '', '2014-04-18 14:18:55'),
(13, 'BARCELONA\nSANTOS\nBAMBI\nPALMEIRAS\n', '', '', '2014-04-18 14:21:35'),
(14, 'time 2', 'eu', '33', '2017-08-19 16:29:32'),
(15, 'Time a', '', '', '2018-03-12 20:07:29'),
(16, 'time 1', 'aasdasd', '8', '2019-01-08 01:07:23'),
(17, 'time 3', 'rcd', '7', '2019-01-08 01:07:58'),
(18, 'C', 'Romario', '11', '2019-03-11 15:58:09'),
(19, 'B', 'Ronaldo', '9', '2019-03-11 16:21:59');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `campeonatos`
--
ALTER TABLE `campeonatos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `campeonatos_classificacao`
--
ALTER TABLE `campeonatos_classificacao`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `campeonatos_jogos`
--
ALTER TABLE `campeonatos_jogos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `campeonatos_times`
--
ALTER TABLE `campeonatos_times`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `campeonatos`
--
ALTER TABLE `campeonatos`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `campeonatos_classificacao`
--
ALTER TABLE `campeonatos_classificacao`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `campeonatos_jogos`
--
ALTER TABLE `campeonatos_jogos`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de tabela `campeonatos_times`
--
ALTER TABLE `campeonatos_times`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
