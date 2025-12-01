-- Script para criar a tabela restricao
-- Data: 2025

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Estrutura da tabela `restricao`
--

CREATE TABLE `restricao` (
  `id` int(11) NOT NULL,
  `documento_SIAFI` varchar(20) NOT NULL,
  `codigo_restricao` int(11) NOT NULL,
  `detalhamento` varchar(200) NOT NULL,
  `data_restricao` date NOT NULL,
  `anexo` text DEFAULT NULL,
  `pendente` enum('SIM','NÃO') NOT NULL DEFAULT 'SIM',
  `data_registro` date NOT NULL,
  `resolucao_restricao` varchar(200) DEFAULT NULL,
  `data_resolucao` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices para tabela `restricao`
--

ALTER TABLE `restricao`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabela `restricao`
--

ALTER TABLE `restricao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

