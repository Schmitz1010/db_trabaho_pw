-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           8.0.30 - MySQL Community Server - GPL
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Copiando dados para a tabela db_trabalho_pw.espaco: ~2 rows (aproximadamente)
INSERT INTO `espaco` (`id`, `numero_mesa`, `setor`, `capacidade`, `preco`) VALUES
	(1, '1', 'Premium Frente Palco', 15, 6000.00),
	(2, '2', 'VIP', 10, 1000.00),
	(3, '3', 'Pista', 4, 150.00);

-- Copiando dados para a tabela db_trabalho_pw.reserva: ~0 rows (aproximadamente)

-- Copiando dados para a tabela db_trabalho_pw.show: ~3 rows (aproximadamente)
INSERT INTO `show` (`id`, `titulo`, `artista`, `data_show`, `hora_show`, `descricao`) VALUES
	(1, 'O melhor do borma', 'Gui do borma', '2026-07-15', '21:30:00', 'Somente as melhores historias do borma'),
	(2, 'os patetas', 'Patati, Patata, Patate, Patatu', '2026-07-22', '20:00:00', 'Sim eles são patetas'),
	(3, 'A vida de um mano de pinhalzinho', 'João Pinheirense', '2026-08-25', '20:00:00', 'Pqp o cara mora em pinhalzinho');

-- Copiando dados para a tabela db_trabalho_pw.usuario: ~0 rows (aproximadamente)
INSERT INTO `usuario` (`id`, `nome`, `telefone`, `email`, `login`, `senha`) VALUES
	(1, 'Administrador', '49999999999', 'admin@guris.com', 'admin', '123');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
