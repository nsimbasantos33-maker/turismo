-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 21-Mar-2026 às 12:37
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `turismo`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `acomodacoes`
--

CREATE TABLE `acomodacoes` (
  `id_acomodacoes` int(11) NOT NULL,
  `nome_hotel` varchar(100) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `tipo_quarto` varchar(45) DEFAULT NULL,
  `preco_noite` decimal(10,2) DEFAULT NULL,
  `capacidade` int(11) DEFAULT NULL,
  `pacote_viagem_id_pacote_viagem` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `acomodacoes`
--

INSERT INTO `acomodacoes` (`id_acomodacoes`, `nome_hotel`, `endereco`, `tipo_quarto`, `preco_noite`, `capacidade`, `pacote_viagem_id_pacote_viagem`) VALUES
(9, 'Epic Sana Luanda', 'Luanda Centro', 'Luxo', 95000.00, 2, 1),
(10, 'Aparthotel Mil Cidades', 'Benguela Centro', 'Standard', 35000.00, 2, 6),
(11, 'Pululu Hotel', 'Lubango', 'Suite', 25000.00, 2, 11),
(12, 'Pousada Kalandula', 'Malanje', 'Standard', 18000.00, 2, 16),
(13, 'Hotel Infante', 'Namibe', 'Suite Mar', 22000.00, 2, 21),
(14, 'Hotel Roma Ritaka', 'Huambo', 'Quarto Duplo', 15000.00, 2, 26),
(15, 'Carpe Diem Resort', 'Cabo Ledo', 'Bungalow', 45000.00, 4, 31),
(16, 'Hotel Mbanza', 'Mbanza Congo', 'Standard', 12000.00, 2, 36);

-- --------------------------------------------------------

--
-- Estrutura da tabela `clientes`
--

CREATE TABLE `clientes` (
  `id_clientes` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(45) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `passaporte` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `clientes`
--

INSERT INTO `clientes` (`id_clientes`, `nome`, `email`, `senha`, `telefone`, `data_nascimento`, `passaporte`) VALUES
(1, 'Mario Estima', 'marioestima@gmail.com', '123', '921587661', '2026-03-19', '18181101091'),
(2, 'lucas martins', 'lucassantiagocody@gmail.com', '111', '921587661', '2026-03-19', '18181101091');

-- --------------------------------------------------------

--
-- Estrutura da tabela `comentarios`
--

CREATE TABLE `comentarios` (
  `id_comentario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `comentario` text NOT NULL,
  `data_envio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `destinos`
--

CREATE TABLE `destinos` (
  `id_destinos` int(11) NOT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `pais` varchar(100) DEFAULT NULL,
  `descricao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `destinos`
--

INSERT INTO `destinos` (`id_destinos`, `cidade`, `pais`, `descricao`) VALUES
(1, 'Luanda', 'Angola', 'Capital vibrante, centro de negócios e lazer marítimo.'),
(2, 'Benguela', 'Angola', 'A cidade das acácias e as praias mais icónicas do país.'),
(3, 'Huíla', 'Angola', 'Planalto central com paisagens naturais de tirar o fôlego.'),
(4, 'Malanje', 'Angola', 'Terra das palancas negras e quedas de água majestosas.'),
(5, 'Namibe', 'Angola', 'Onde o deserto encontra o Atlântico em harmonia única.'),
(6, 'Huambo', 'Angola', 'Coração de Angola, cidade jardim e centro académico.'),
(7, 'Bengo', 'Angola', 'Paraíso do surf, pesca e história religiosa na Muxima.'),
(8, 'Zaire', 'Angola', 'Berço cultural e histórico do antigo Reino do Congo.');

-- --------------------------------------------------------

--
-- Estrutura da tabela `funcionarios`
--

CREATE TABLE `funcionarios` (
  `id_funcionarios` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `cargo` varchar(45) DEFAULT NULL,
  `salario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `funcionarios`
--

INSERT INTO `funcionarios` (`id_funcionarios`, `nome`, `telefone`, `cargo`, `salario`) VALUES
(1, 'Sistema Online', '000000000', 'Admin', 0.00);

-- --------------------------------------------------------

--
-- Estrutura da tabela `pacote_viagem`
--

CREATE TABLE `pacote_viagem` (
  `id_pacote_viagem` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `duracao` varchar(45) DEFAULT NULL,
  `destino` varchar(100) DEFAULT NULL,
  `data_inicio` date DEFAULT NULL,
  `data_fim` date DEFAULT NULL,
  `vagas_disponiveis` int(11) DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `destinos_id_destinos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `pacote_viagem`
--

INSERT INTO `pacote_viagem` (`id_pacote_viagem`, `nome`, `descricao`, `duracao`, `destino`, `data_inicio`, `data_fim`, `vagas_disponiveis`, `preco`, `destinos_id_destinos`) VALUES
(1, 'Mussulo VIP Day', 'Dia inteiro de lancha e resort na península.', '1 dia', 'Luanda', '2026-05-01', '2026-05-03', 15, 15000.00, 1),
(2, 'Tour Histórico Baixa', 'Visita ao Museu da Moeda e Fortaleza de S. Miguel.', '1 dia', 'Luanda', '2026-05-01', '2026-05-03', 20, 15000.00, 1),
(3, 'Noite na Ilha', 'Experiência gastronómica e cultural na Ilha do Cabo.', '1 dia', 'Luanda', '2026-05-01', '2026-05-03', 12, 15000.00, 1),
(4, 'Miradouro da Lua Sunset', 'Pôr do sol fotográfico nas falésias da Samba.', '1 dia', 'Luanda', '2026-05-01', '2026-05-03', 30, 15000.00, 1),
(5, 'Safari Kissama Express', 'Tour rápido para ver girafas e elefantes.', '1 dia', 'Luanda', '2026-05-01', '2026-05-03', 10, 15000.00, 1),
(6, 'Baía Azul Summer', 'Fim de semana nas águas mornas de Benguela.', '2 dias', 'Benguela', '2026-05-01', '2026-05-03', 25, 35000.00, 2),
(7, 'City Tour Acácias', 'Caminhada guiada pelo património colonial.', '1 dia', 'Benguela', '2026-05-01', '2026-05-03', 20, 15000.00, 2),
(8, 'Lobito Restinga Tour', 'Passeio panorâmico e jantar no Porto do Lobito.', '1 dia', 'Benguela', '2026-05-01', '2026-05-03', 15, 15000.00, 2),
(9, 'Trilha da Catumbela', 'Aventura histórica junto ao rio e montanhas.', '2 dias', 'Benguela', '2026-05-01', '2026-05-03', 10, 35000.00, 2),
(10, 'Gastronomia do Mar', 'Roteiro de degustação de mariscos locais.', '1 dia', 'Benguela', '2026-05-01', '2026-05-03', 20, 15000.00, 2),
(11, 'Serra da Leba Master', 'Tour pelas curvas da serra e Cascata da Huíla.', '2 dias', 'Huíla', '2026-05-01', '2026-05-03', 3, 35000.00, 3),
(12, 'Tundavala Explorer', 'Caminhada ao abismo da Fenda da Tundavala.', '1 dia', 'Huíla', '2026-05-01', '2026-05-03', 20, 15000.00, 3),
(13, 'Cristo Rei Panorama', 'Vista de 360 graus sobre a cidade do Lubango.', '1 dia', 'Huíla', '2026-05-01', '2026-05-03', 40, 15000.00, 3),
(14, 'Rota dos Vinhos Huilenses', 'Visita às quintas e produção local.', '1 dia', 'Huíla', '2026-05-01', '2026-05-03', 12, 15000.00, 3),
(15, 'Humpata Rural', 'Experiência agrícola e colheita de frutas.', '2 dias', 'Huíla', '2026-05-01', '2026-05-03', 10, 35000.00, 3),
(16, 'Gigantes de Kalandula', 'Aproximação às quedas por trilha segura.', '1 dia', 'Malanje', '2026-05-01', '2026-05-03', 20, 15000.00, 4),
(17, 'Pungo Andongo Místico', 'Visita às Pedras Negras e pegadas da Rainha Ginga.', '1 dia', 'Malanje', '2026-05-01', '2026-05-03', 15, 15000.00, 4),
(18, 'Reserva de Cangandala', 'Procura guiada pela Palanca Negra Gigante.', '2 dias', 'Malanje', '2026-05-01', '2026-05-03', 8, 35000.00, 4),
(19, 'Rios de Malanje', 'Passeio de canoa no rio Kwanza alto.', '1 dia', 'Malanje', '2026-05-01', '2026-05-03', 12, 15000.00, 4),
(20, 'Culinária da Terra', 'Workshop de Funge e Ginguba tradicional.', '1 dia', 'Malanje', '2026-05-01', '2026-05-03', 25, 15000.00, 4),
(21, 'Dunas do Namibe', 'Expedição 4x4 pelo deserto e oásis.', '3 dias', 'Namibe', '2026-05-01', '2026-05-03', 10, 55000.00, 5),
(22, 'Welwitschia Tour', 'Observação da planta milenar no deserto.', '1 dia', 'Namibe', '2026-05-01', '2026-05-03', 25, 15000.00, 5),
(23, 'Praias de Moçâmedes', 'Roteiro pelas águas cristalinas do sul.', '2 dias', 'Namibe', '2026-05-01', '2026-05-03', 20, 35000.00, 5),
(24, 'Lagoa do Arco', 'Passeio ecológico às formações rochosas.', '1 dia', 'Namibe', '2026-05-01', '2026-05-03', 15, 15000.00, 5),
(25, 'Pesca Desportiva', 'Dia de pesca em alto mar no litoral sul.', '1 dia', 'Namibe', '2026-05-01', '2026-05-03', 6, 15000.00, 5),
(26, 'Cidade Jardim Tour', 'Passeio pelos parques e estufas do Huambo.', '1 dia', 'Huambo', '2026-05-01', '2026-05-03', 30, 15000.00, 6),
(27, 'Albufeira do Ngove', 'Acampamento e desportos náuticos na barragem.', '2 dias', 'Huambo', '2026-05-01', '2026-05-03', 15, 35000.00, 6),
(28, 'Monte Sumi Adventure', 'Escalada e vista panorâmica da região.', '2 dias', 'Huambo', '2026-05-01', '2026-05-03', 12, 35000.00, 6),
(29, 'Caminho de Ferro', 'Viagem histórica de comboio (CFB).', '1 dia', 'Huambo', '2026-05-01', '2026-05-03', 40, 15000.00, 6),
(30, 'Cultura do Planalto', 'Visita ao centro cultural e feira de artes.', '1 dia', 'Huambo', '2026-05-01', '2026-05-03', 20, 15000.00, 6),
(31, 'Cabo Ledo Surf Camp', 'Aulas de surf e estadia na praia.', '3 dias', 'Bengo', '2026-05-01', '2026-05-03', 20, 55000.00, 7),
(32, 'Santuário da Muxima', 'Peregrinação e história da Vila da Muxima.', '1 dia', 'Bengo', '2026-05-01', '2026-05-03', 50, 15000.00, 7),
(33, 'Eco-Passeio Rio Kwanza', 'Barco para observação de mangais e aves.', '1 dia', 'Bengo', '2026-05-01', '2026-05-03', 15, 15000.00, 7),
(34, 'Caxito Verde', 'Visita às fazendas de banana e produção local.', '1 dia', 'Bengo', '2026-05-01', '2026-05-03', 25, 15000.00, 7),
(35, 'Praia da Caotinha', 'Dia de sol em enseada isolada.', '1 dia', 'Bengo', '2026-05-01', '2026-05-03', 15, 15000.00, 7),
(36, 'Mbanza Congo UNESCO', 'Tour pelas ruínas da Sé Catedral e Kulumbimbi.', '2 dias', 'Zaire', '2026-05-01', '2026-05-03', 15, 35000.00, 8),
(37, 'Museu dos Reis do Congo', 'História profunda da monarquia tradicional.', '1 dia', 'Zaire', '2026-05-01', '2026-05-03', 25, 15000.00, 8),
(38, 'Foz do Rio Congo', 'Onde o grande rio encontra o mar em Soyo.', '2 dias', 'Zaire', '2026-05-01', '2026-05-03', 10, 35000.00, 8),
(39, 'Grutas de Nzau Evua', 'Exploração de cavernas históricas.', '1 dia', 'Zaire', '2026-05-01', '2026-05-03', 12, 15000.00, 8),
(40, 'Pontes do Soyo', 'Passeio industrial e ecológico no litoral norte.', '1 dia', 'Zaire', '2026-05-01', '2026-05-03', 20, 15000.00, 8);

-- --------------------------------------------------------

--
-- Estrutura da tabela `pagamento`
--

CREATE TABLE `pagamento` (
  `id_pagamento` int(11) NOT NULL,
  `data_pagamento` datetime DEFAULT NULL,
  `valor_pago` decimal(10,2) NOT NULL,
  `metodo_pagamento` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT NULL,
  `reservas_id_reservas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `reservas`
--

CREATE TABLE `reservas` (
  `id_reservas` int(11) NOT NULL,
  `data_reserva` datetime DEFAULT current_timestamp(),
  `status` enum('Confirmada','Pendente','Cancelada') DEFAULT 'Pendente',
  `quantidade_pessoas` int(11) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `clientes_id_clientes` int(11) NOT NULL,
  `pacote_viagem_id_pacote_viagem` int(11) NOT NULL,
  `funcionarios_id_funcionarios` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `reservas`
--

INSERT INTO `reservas` (`id_reservas`, `data_reserva`, `status`, `quantidade_pessoas`, `valor_total`, `clientes_id_clientes`, `pacote_viagem_id_pacote_viagem`, `funcionarios_id_funcionarios`) VALUES
(12, '2026-03-21 10:41:53', 'Cancelada', 1, 0.00, 2, 35, NULL),
(13, '2026-03-21 10:52:09', 'Cancelada', 1, 35000.00, 2, 6, NULL),
(14, '2026-03-21 11:23:43', 'Cancelada', 23, 345000.00, 2, 37, NULL),
(15, '2026-03-21 12:26:43', 'Pendente', 12, 420000.00, 2, 11, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `acomodacoes`
--
ALTER TABLE `acomodacoes`
  ADD PRIMARY KEY (`id_acomodacoes`),
  ADD KEY `fk_acomodacoes_pacote_viagem_idx` (`pacote_viagem_id_pacote_viagem`);

--
-- Índices para tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_clientes`);

--
-- Índices para tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id_comentario`);

--
-- Índices para tabela `destinos`
--
ALTER TABLE `destinos`
  ADD PRIMARY KEY (`id_destinos`);

--
-- Índices para tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD PRIMARY KEY (`id_funcionarios`);

--
-- Índices para tabela `pacote_viagem`
--
ALTER TABLE `pacote_viagem`
  ADD PRIMARY KEY (`id_pacote_viagem`),
  ADD KEY `fk_pacote_destinos` (`destinos_id_destinos`);

--
-- Índices para tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`id_pagamento`),
  ADD KEY `fk_pagamento_reservas_idx` (`reservas_id_reservas`);

--
-- Índices para tabela `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id_reservas`),
  ADD KEY `fk_reservas_clientes_idx` (`clientes_id_clientes`),
  ADD KEY `fk_reservas_pacote_viagem_idx` (`pacote_viagem_id_pacote_viagem`),
  ADD KEY `fk_reservas_funcionarios_idx` (`funcionarios_id_funcionarios`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `acomodacoes`
--
ALTER TABLE `acomodacoes`
  MODIFY `id_acomodacoes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_clientes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id_comentario` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `destinos`
--
ALTER TABLE `destinos`
  MODIFY `id_destinos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  MODIFY `id_funcionarios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `pacote_viagem`
--
ALTER TABLE `pacote_viagem`
  MODIFY `id_pacote_viagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT de tabela `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `id_pagamento` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id_reservas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `acomodacoes`
--
ALTER TABLE `acomodacoes`
  ADD CONSTRAINT `fk_acomodacoes_pacote_viagem` FOREIGN KEY (`pacote_viagem_id_pacote_viagem`) REFERENCES `pacote_viagem` (`id_pacote_viagem`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `pacote_viagem`
--
ALTER TABLE `pacote_viagem`
  ADD CONSTRAINT `fk_pacote_destinos` FOREIGN KEY (`destinos_id_destinos`) REFERENCES `destinos` (`id_destinos`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD CONSTRAINT `fk_pagamento_reservas` FOREIGN KEY (`reservas_id_reservas`) REFERENCES `reservas` (`id_reservas`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Limitadores para a tabela `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `fk_reservas_clientes` FOREIGN KEY (`clientes_id_clientes`) REFERENCES `clientes` (`id_clientes`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_reservas_funcionarios` FOREIGN KEY (`funcionarios_id_funcionarios`) REFERENCES `funcionarios` (`id_funcionarios`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_reservas_pacote_viagem` FOREIGN KEY (`pacote_viagem_id_pacote_viagem`) REFERENCES `pacote_viagem` (`id_pacote_viagem`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
