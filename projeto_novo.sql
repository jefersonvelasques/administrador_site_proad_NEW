-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Tempo de geração: 06-Out-2025 às 19:33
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
-- Banco de dados: `projeto_novo`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `com_oficial`
--

CREATE TABLE `com_oficial` (
  `id` int(11) NOT NULL,
  `numero` varchar(50) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `emitente` varchar(50) NOT NULL,
  `publicacao` date NOT NULL,
  `assunto` varchar(500) NOT NULL,
  `linkdoc` varchar(220) DEFAULT NULL,
  `linkredirect` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `com_oficial`
--

INSERT INTO `com_oficial` (`id`, `numero`, `tipo`, `emitente`, `publicacao`, `assunto`, `linkdoc`, `linkredirect`) VALUES
(185, '20/2024', 'OFICIO-CIRCULAR', 'SPO-MEC', '2024-03-14', 'Metodologia de repasse de recursos financeiros (OCC).', 'Ofício-Circular-Nº-20--2024-GAB-SPO-SPO-MEC.pdf', ''),
(198, '001/2014', 'REGULAMENTO', 'IFMS DIGEP', '2014-12-15', 'Dispõe sobre os requisitos e condiÇêes de pagamento de GratificaÇêes por Encargo de Cursos ou Concursos do IFMS', 'regulamento-gratificacao-encargo-cursos-concursos-resolucao-050-de-15-12-2014.pdf', ''),
(199, '2023/3448831', 'COMUNICADO', 'SIAFI', '2023-06-05', 'Limite de Movimentação e Empenho (RP 6 e 7)', '3448831_Limite-de-Movimentacao-e-Empenho_RP-6-e-7_ok.pdf', ''),
(200, '2024/3220411', 'COMUNICADO', 'SIAFI', '2024-02-29', 'Decreto 11.927/2024 - Limites de MovimentaÇÚo e Empenho - LME 2024', 'Decreto-11.9272024---Limites-de-Movimentação-e-Empenho---LME-2024_3220411_ok.pdf', ''),
(201, '2553/2022', 'ACÓRDÃO', 'TCU', '2022-11-23', 'Contratos de ComunicaÇÚo - plataformas/canais/mÍdias', 'Acórdão-2.553_2022-TCU-Plenário--Implementação-de-Cláusulas-em-Contratos-com-Agências-de-Publici_ok.pdf', ''),
(202, '19/2023', 'PORTARIA', 'MEC', '2023-02-13', 'Dispõe sobre o processo de operacionalizaÇÚo das emendas parlamentares no âmbito do Ministério da Educação.', 'Anexo_3871856_PORTARIA_NA___19__DE_13_DE_FEVEREIRO_DE_2023___Processo_de_operacionalizadacao_das_emendas_no_ambito_MEC___Delegacao_para_UOs.pdf', ''),
(203, '1/2023', 'PORTARIA CONJUNTA', 'MPO/MGI/SRI-PR', '2023-03-03', 'Dispõe sobre procedimentos e prazos para operacionalizaÇÚo das emendas individuais, de bancada estadual, de comissÚo e de comissÚo mista permanente', 'Anexo_3871857_PORTARIA_INTERMINISTERIAL_MPO_MGI_SRI_PR_NA___1__DE_3_DE_MARCO_DE_2023___Procedimentos_e_prazos_para_emendas_parlamentares.pdf', ''),
(204, '11.462/2023', 'DECRETOS', 'PRESIDÊNCIA DA REPÚBLICA', '2023-03-31', 'Regulamenta os art. 82 a art. 86 da Lei nº 14.133, de 1º de abril de 2021, para dispor sobre o sistema de registro de preços para a contratação de bens e serviços, inclusive obras e serviços de engenharia, no âmbito da Administração Pública federal direta, autárquica e fundacional.', 'Decreto-n_11.462_de_3132023.pdf', ''),
(205, '11.457/2023', 'DECRETOS', 'PRESIDÊNCIA DA REPÚBLICA', '2023-03-30', 'Altera o Decreto nº 11.415, de 16 de fevereiro de 2023, que dispõe sobre a programação orçamentária e financeira e estabelece o cronograma de execução mensal de desembolso do Poder Executivo federal para o exercício de 2023', 'Decreto_n_11_457.pdf', ''),
(206, '11.461/2023', 'DECRETOS', 'PRESIDÊNCIA DA REPÚBLICA', '2023-03-31', 'Regulamenta o art. 31 da Lei nº 14.133, de 1º de abril de 2021, para dispor sobre os procedimentos operacionais da licitaÇÚo na modalidade leilÚo, na forma eletrônica, para alienaÇÚo de bens m│veis inservÍveis ou legalmente apreendidos, e institui o Sistema de LeilÚo Eletrônico no âmbito da administraÇÚo pública federal direta, autárquica e fundacional.', 'Decreto_n_11_461.pdf', ''),
(207, '63/2024', 'DESPACHO', 'IFMS PROJU', '2024-02-15', 'MANIFESTAÇçES JURíDICAS REFERENCIAIS NO éMBITO DA PROCURADORIA FEDERAL JUNTO AO IFMS', 'DESPACHO-n.-00063-2024-PROJU---Delibera-parecer-referencial-serviços-continuados---prorrogações.pdf', ''),
(208, '73/2021', 'OFICIO-CIRCULAR', 'SPO-MEC', '2021-11-18', 'Restos a Pagar: alteraÇêes trazidas pela Lei nº 14.212/2021 que alterou a Lei de Diretrizes OrÇamentárias do exercício de 2021 (Lei nº 14.116/2020)', 'Ofício-Circular-nº-732021GABSPOSPO-MEC,-de-18-de-novembro-de-2021-(SEI-nº-2984767).pdf', ''),
(209, '2021/0612239', 'COMUNICADO', 'SIAFI', '2021-11-17', 'Restos a Pagar: Esclarecimentos da CCONT/STN sobre a Lei nº 14.212/2021 que alterou a LDO/2021.', 'Mensagem-Siafi-Setorial-ContábilMEC-nº-20210612239,-de-17112021-(SEI-nº-2983975).pdf', ''),
(210, '2022/3173187', 'COMUNICADO', 'SIAFI', '2022-12-29', 'º 7░ DO ART. 83 DA LEI N░ 14.194 DE 2021 (LDO 2022) - InclusÚo pela Lei nº 14.513, de 2022.', 'III-Mensagem-STN-nº-20223173187,-de-29122022-(SEI-nº-3754543).pdf', ''),
(211, '2/2023', 'INSTRUÇÃO NORMATIVA', 'IFMS - PROAD', '2023-03-29', 'Dispõe sobre os procedimentos administrativos de contrataÇêes no âmbito do Instituto Federal de Educação, Ci¬ncia e Tecnologia de Mato Grosso do Sul', 'INSTRUÇÃO-NORMATIVA---PROAD.IFMS-Nº-02-DE-29-DE-MARÇO-DE-2023.pdf', ''),
(212, '3/2023', 'INSTRUÇÃO NORMATIVA', 'IFMS - PROAD', '2023-06-27', 'Dispõe sobre orientaÇêes relativas aos procedimentos a serem adotados para desfazimento de bens m│veis, no âmbito do IFMS.', 'INSTRUÇÃO-NORMATIVA-PROAD_IFMS-Nº-3_-DE-27-DE-JUNHO-DE-2023.pdf', ''),
(213, '5/2023', 'INSTRUÇÃO NORMATIVA', 'IFMS - PROAD', '2023-06-30', 'Dispõe sobre o Plano de ContrataÇêes Anual no âmbito do Instituto Federal de Educação, Ci¬ncia e Tecnologia de Mato Grosso do Sul.', 'INSTRUÇÃO-NORMATIVA-PROAD_IFMS-Nº-05_DE-30-DE-JUNHO-DE-2023.pdf', ''),
(214, '4/2024', 'INSTRUÇÃO NORMATIVA', 'SECOM', '2024-02-23', 'Estabelece medidas a serem observadas pelos │rgÚos e entidades do Sistema de ComunicaÇÚo de Governo do Poder Executivo Federal - SICOM, visando á mitigaÇÚo de riscos á imagem das instituiÇêes do Poder Executivo federal decorrentes da publicidade na internet e dá outras provid¬ncias.', 'INSTRUÇÃO-NORMATIVA-SECOM_PR-Nº-4,-DE-23-DE-FEVEREIRO-DE-2024-Implementação-de-Cláusulas-em-Cont.pdf', ''),
(215, '3/2020', 'INSTRUÇÃO NORMATIVA', 'MINISTÉRIO DA ECONOMIA', '2020-01-09', 'Apresenta os principais conceitos relacionados á habilitaÇÚo e utilizaÇÚo do Sistema Integrado de Administração Financeira - SIAFI.', 'Instrucao_2332677_INSTRUCAO_NORMATIVA_N__3__DE_9_DE_JANEIRO_DE_2020___INSTRUCAO_NORMATIVA_N__3__DE_9_DE_JANEIRO_DE_2020___DOU___Imprensa_Nacional.pdf', ''),
(216, '9/2022', 'INSTRUÇÃO NORMATIVA', 'MINISTÉRIO DA ECONOMIA', '2022-11-22', 'Dispõe sobre os procedimentos a serem adotados pelos │rgÚos setoriais, seccionais e correlatos do Sistema de Pessoal Civil da Administração Pública Federal - Sipec para análise, autorizaÇÚo e liberaÇÚo de recursos financeiros necessários ao pagamento de resÍduos remunerat│rios reconhecidos como devidos pela administraÇÚo a servidores, contratados temporariamente ou empregados da administraÇÚo direta, autárquica e fundacional e a aposentados ou beneficiários de pensÚo abrangi', 'Instrucao_Normativa_3921124_Instrucao_Normativa_SGP_SEDGG_ME_N__9__DE_22_DE_FEVEREIRO_DE_2022.pdf', ''),
(217, '2022/3173573', 'COMUNICADO', 'SIAFI', '2022-12-29', 'ComplementaÇÚo á mensagem nº 2022/3173187, de 29/12/2022 - º 7░ do art. 83 da Lei nº 14.194/2022.', 'IV-Mensagem-STN-nº-3173573,-de-29122022-(SEI-nº-3754545).pdf', ''),
(218, '4272/2023', 'NOTA INFORMATIVA', 'MINISTÉRIO DO PLANEJAMENTO E ORÇAMENTO', '2023-02-15', 'Decreto nº 11.380, de 2023 ô AvaliaÇÚo de Restos a Pagar NÚo Processados quanto á sua manutenÇÚo.', 'Nota_3855004_Nota_Informativa_STN_SOF_acerca_do_Decreto_n_11.380_2023___Restos_a_pagar.pdf', ''),
(219, '14/2024', 'OFICIO-CIRCULAR', 'SPO-MEC', '2024-02-21', 'InformaÇêes sobre os prazos para solicitaÇÚo de alteraÇêes orçamentárias 2024.', 'Of.-Circular-14_2024---Rede-Federal.pdf', ''),
(220, '1/2023', 'OFICIO-CIRCULAR', 'IFMS - DIRLI/PROAD', '2023-03-17', 'PORTARIA SEGES/MGI Nº 720, DE 15 DE MARÇO DE 2023, que trata do regime de transiÇÚo do Art. 191, Lei nº 14.133/2021', 'Oficio-Circular---RT-1.2023---DIRLI.DIRAP.PROAD.RT.IFMS-transição-da-lei-14.133-de-2021.pdf', ''),
(221, '2/2024', 'OFICIO-CIRCULAR', 'SRI-SE', '2024-02-20', 'Fluxo financeiro das Emendas Parlamentares.', 'OFÍCIO-CIRCULAR-Nº-2-2024-DGIN-SRI-SE-PR-prazos-para-pagamento-de-emendas.pdf', ''),
(222, '3/2023', 'OFICIO', 'MINISTÉRIO DO PLANEJAMENTO E ORÇAMENTO', '2023-02-10', 'Nota Informativa STN/SOF acerca do Decreto nº 11.380/2023 ô Restos a pagar', 'Oficio_3855000_Oficio_Conjunto_STN_SOF_acerca_do_Decreto_n_11.380_2023___Restos_a_pagar.pdf', ''),
(223, '1/2023', 'OFICIO-CIRCULAR', 'SETEC-MEC', '2022-01-02', 'OrientaÇêes para o preenchimento e apresentaÇÚo do Relat│rio de Cumprimento do Objeto dos TEDs celebrados juntamente á DDR/Setec.', 'OFICIO_CIRCULAR_-Nº_1_2023_GAB_SETEC_SETEC_MEC.pdf', ''),
(224, '11/2024', 'OFICIO-CIRCULAR', 'SPO-MEC', '2024-02-16', 'Prazos para reestimativas de arrecadaÇÚo de receitas orçamentárias da UniÚo 2024.', 'Ofício_Circular_11_Restimativas_2024.pdf', ''),
(225, '32000/2023', 'OFICIO', 'MINISTÉRIO DA ECONOMIA', '2023-03-29', 'RevisÚo da metodologia de apuraÇÚo da cota financeira a liberar.', 'Oficio_Circular_4692683_Oficio_32803512_002-Revisão-da-metodologia-de-apuração-da-cota-financeir.pdf', ''),
(226, '1/2023', 'OFICIO-CIRCULAR', 'IFMS - PRODI', '2023-04-05', 'RecomendaÇÚo de materiais para obras do IFMS.', 'Oficio_Circular_RT_1_2023_PRODI_RT_IFMS.pdf', ''),
(227, '3/2023', 'OFICIO-CIRCULAR', 'IFMS - DIRLI/PROAD', '2023-04-03', 'Medida Provis│ria Nº 1.167, de 31 de marÇo de 2023, prorroga prazo de adequaÇÚo á nova Lei de LicitaÇêes e Contratos.', 'Oficio_Circular_RT_3_2023_DIRLI_DIRAP_PROAD_RT_IFMS.pdf', ''),
(228, '5/2023', 'OFICIO-CIRCULAR', 'IFMS - REITORIA/PROAD', '2023-10-27', 'OrientaÇêes acerca da classificaÇÚo, no Suap, dos documentos que contenham dados pessoais.', 'Oficio_Circular_RT_5_2023_PROAD_RT_IFMS.pdf', ''),
(229, '59/2022', 'OFICIO', 'IFMS - RT-GABIN', '2022-11-24', 'RecomendaÇÚo para qualidade dos materiais a serem utilizados nas obras do IFMS', 'Oficio_Reitoria_59_2022_RT_GABIN_RT_IFMS.pdf', ''),
(230, '1/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-02-11', 'Inconsist¬ncias nas classificaÇêes das receitas orçamentárias de fonte pr│pria.', 'OFÍCIO-CIRCULAR-Nº-1_2023_GAB_SPO_SPO-MEC---Fonte-própria.pdf', ''),
(231, '48/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-06-12', 'Restos a Pagar NÚo Processados do MEC de 2021', 'OFÍCIO-CIRCULAR-Nº-48-2023-GAB-SPO-SPO-MEC.pdf', ''),
(232, '3/2024', 'PARECER', 'IFMS PROJU', '2024-02-15', 'Parecer referencial. Contrato de prestaÇÚo de serviços continuados. Termo aditivo. ProrrogaÇÚo de vig¬ncia com fundamento no Art. 57, II, da Lei 8.666, de 21 de junho de 1993 ou no Art. 57, º4º, da Lei 8.666, de 1993 (bem como na Lei nº 10.520/2002). RecomendaÇÚo para adoÇÚo da presente manifestaÇÚo como Parecer Referencial, na forma da OrientaÇÚo Normativa AGU n.º 55, de 23 de maio de 2014 e Portaria PGF nº 262, de 05 de maio de 2017.', 'PARECER-REFERENCIAL-n.-00003-2024-PROJU---prorrogação-serviços-continuados.pdf', ''),
(233, '243/2020', 'PORTARIA', 'MEC', '2020-02-12', 'Delega compet¬ncia para autorizaÇêes de governanÇa nas contrataÇêes de bens e serviços e para as locaÇêes de im│veis, no âmbito do Ministério da Educação e entidades vinculadas.', 'PORTARIA-Nº-243,-DE-12-DE-FEVEREIRO-DE-2020.pdf', ''),
(234, '1.769/2023', 'PORTARIA', 'MINISTÉRIO DA GESTÃO E DA INOVAÇÃO EM SERVIÇOS PÚB', '2023-04-25', 'Dispõe sobre o regime de transiÇÚo de que trata o art. 191 da Lei nº 14.133, de 1º de abril de 2021, no âmbito da Administração Pública federal direta, autárquica e fundacional.', 'PORTARIA-SEGES_MGI-Nº-1769-DE-25-DE-ABRIL-DE-2023.pdf', ''),
(235, '687/2023', 'PORTARIA', 'STN', '2023-07-06', 'Aprova o Plano de Contas Aplicado ao Setor Público a ser adotado obrigatoriamente para o exercício financeiro de 2024', 'PORTARIA-STN_MF-Nº-687,-DE-6-DE-JULHO-DE-2023---PORTARIA-STN_MF-Nº-687,-DE-6-DE-JULHO-DE-2023.pdf', ''),
(236, '14/2023', 'PORTARIA', 'MINISTÉRIO DO PLANEJAMENTO E ORÇAMENTO', '2023-02-16', 'Estabelece procedimentos e prazos para alteraÇêes orçamentárias dos OrÇamentos Fiscal e da Seguridade Social da UniÚo, no exercício de 2023, a serem observados pelos │rgÚos dos Poderes Executivo, Legislativo e Judiciário, pelo Ministério Público da UniÚo e pela Defensoria Pública da UniÚo, e dá outras provid¬ncias.', 'Portaria_3848516_PORTARIA_SOF_MPO_N__14___DE_16_DE_FEVEREIRO_DE_2023.pdf', ''),
(237, '1.344/2023', 'PORTARIA', 'MINISTÉRIO DA FAZENDA', '2023-10-31', 'Fixa limites financeiros para as despesas processadas por suprimento de fundos.', 'PORTARIA_NORMATIVA_MF_Nº_1344_31_10_2023.pdf', ''),
(238, '720/2023', 'PORTARIA', 'MINISTÉRIO DA GESTÃO E DA INOVAÇÃO EM SERVIÇOS PÚB', '2023-03-15', 'Fixa o regime de transiÇÚo de que trata o art. 191 da Lei nº 14.133, de 1º de abril de 2021, no âmbito da Administração Pública federal direta, autárquica e fundacional.', 'SEI_32422707_Portaria_720_230316_084442.pdf', ''),
(239, '1/2024', 'OFICIO-CIRCULAR', 'PRESIDÊNCIA DA REPÚBLICA', '2024-03-04', 'ImplementaÇÚo de Cláusulas em Contratos com Ag¬ncias de Publicidade para Combate a Fake News - Ac│rdÚo 2553/2022-Plenário', 'SUPER_PR---5009589---OFÍCIO-CIRCULAR--Implementação-de-Cláusulas-em-Contratos-com-Agências-de-Pu.pdf', ''),
(240, '79/2022', 'OFICIO-CIRCULAR', 'SPO-MEC', '2022-12-29', 'PublicaÇÚo da Lei nº 14.513/2022 que alterou a Lei nº 14.194/2021 - LDO/2022', 'V-Ofício-Circular-nº-792022GABSPOSPO-MEC,-de-29122022-(SEI-MEC-3754600).pdf', ''),
(241, '2022/3180311', 'COMUNICADO', 'SIAFI', '2022-12-30', 'AlteraÇÚo na LDO2022- RP instrumentos de vig¬ncia plurianual - Ajuste atÉ 31/12/2022.', 'VI-Mensagem-Siafi-Setorial-ContábilMEC-nº-20223180311,-de-30122022-(SEI-nº-4064684).pdf', ''),
(242, '2023/3444942', 'COMUNICADO', 'SIAFI', '2023-06-02', 'Restos a Pagar nÚo processados do MEC de 2021: AlteraÇêes LDO/2021 Aus¬ncia bloqueio em 30/06/2023', 'VII-Mensagem-Setorial-ContábilMEC-nº-20233444942,-de-02062023-(SEI-nº-4069256).pdf', ''),
(243, '79/2020', 'OFICIO-CIRCULAR', 'SPO-MEC', '2020-11-18', 'Atendimento pela Setorial de Contabilidade de ÔrgÚo Superior - MEC ás unidades vinculadas', 'Oficio_Circular_2346059.html', ''),
(244, '17/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-03-06', 'InformaÇêes sobre os prazos para solicitaÇÚo de alteraÇêes orçamentárias 2023.', 'Oficio_Circular_3866156.html', ''),
(245, '20/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-03-06', 'Nota Informativa STN/SOF referente ao Decreto nº 11.380/2023 - AvaliaÇÚo de Restos a Pagar NÚo Processados quanto á sua manutenÇÚo.', 'Oficio_Circular_3867466.html', ''),
(246, '25/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-03-10', 'Procedimentos e prazos para a operacionalizaÇÚo das emendas parlamentares no MEC.', 'Oficio_Circular_3880902.html', ''),
(247, '26/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-03-17', 'InformaÇêes sobre os prazos para solicitaÇÚo de alteraÇêes orçamentárias de emendas individuais (RP 6), de bancada estadual (RP 7) e de comissÚo permanente (RP 8).', 'Oficio_Circular_3896101.html', ''),
(248, '28/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-03-24', 'Prazos para estimativas e reestimativas de arrecadaÇÚo de receitas orçamentárias da UniÚo.', 'Oficio_Circular_3912868.html', ''),
(249, '29/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-04-08', 'ResÍduos remunerat│rios por meio de Alvará Judicial.', 'Oficio_Circular_3931732.html', ''),
(250, '31/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-04-05', 'Manual TÉcnico de OrÇamento 2023 - orientaÇêes aplicáveis aos processos de execução orçamentária das despesas relativas a Pessoal, BenefÍcios aos Servidores, SentenÇas Judiciais e Pensêes Indenizat│rias de LegislaÇÚo Especial.', 'Oficio_Circular_3933848.html', ''),
(251, '32/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-04-05', 'Irregularidades na utilizaÇÚo de recursos oriundos do Fundo Nacional de Saúde para o pagamento do pessoal extraquadro e a correta classificaÇÚo orçamentária de mÚo-de-obra terceirizada.', 'Oficio_Circular_3934194.html', ''),
(252, '37/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-04-13', 'Atendimento de demandas pela Setorial de Contabilidade de ÔrgÚo Superior - MEC aos │rgÚos/entidades vinculados - Administração Indireta.', 'Oficio_Circular_3952544.html', ''),
(253, '39/2023', 'OFICIO-CIRCULAR', 'SPO-MEC', '2023-04-17', 'Publicidade emendas de relator-geral RP 9 - Ac│rdÚo STF ADPFs nº 850, 851, 854 e 1.014.', 'Oficio_Circular_3960800.html', ''),
(254, '202/2024', 'PARECER', 'CGCOM/SCGP/CGU/AGU', '2024-05-24', 'Contrato Administrativo. SanÇÚo de declaraÇÚo de inidoneidade. PregÚo', 'Parecer-202_2024_CGCOM_SCGP_CGU_AGU.pdf', ''),
(255, ' 1009/2024', 'OFICIO-CIRCULAR', 'SEI - MF', '2024-06-27', 'Acesso ao SIAFI condicional por IP de origem.', 'OFÍCIO-CIRCULAR-SEI-nº-1009-2024-MF.pdf', ''),
(256, '53/2024/', 'OFICIO-CIRCULAR', 'GAB-SPO-SPO-MEC', '2024-08-09', 'MudanÇas no acesso ao Sistema Integrado de Administração Financeira do Governo Federal - SIAFI.', 'Ofício-Circular-Nº-53.2024-GAB-SPO-SPO-MEC.-Mudanças-no-acesso-ao-Sistema-Integrado-de-Administração-Financeira-do-Governo-Federal---SIAFI.pdf', ''),
(257, 'Administração Indireta', 'INFORME', 'SPO/MEC', '2024-08-09', 'MudanÇa no acesso ao SIAFI', 'Informe-(Administração-Indireta)---Mudança-no-acesso-ao-SIAFI.pdf', ''),
(258, 'Nº 00124/2024', 'DESPACHO', 'PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2024-07-11', 'Nas contrataÇêes diretas, a divulgaÇÚo do contrato no Portal Nacional de ContrataÇêes Públicas (PNCP), na forma dos artigos 94, inc. II, e 174 da Lei nº 14.133, de 2021, supre a exig¬ncia de publicidade prevista no artigo 72, p. único, do mesmo diploma.', '', ''),
(259, 'Nº 00001/2024', 'PARECER', 'CNLCA/CGU/AGU', '2024-04-17', 'RevisÚo da OrientaÇÚo Normativa nº 33 da Advocacia-Geral da UniÚo (AGU) - O ato administrativo que autoriza a contratação direta (art. 17, ºº 2º e 4º, art. 24, inc. III e seguintes, e art. 25 da Lei nº 8.666, de 1993) deve ser publicado na imprensa oficial, sendo desnecessária a publicaÇÚo do extrato contratual.', '', ''),
(260, 'Nº 00009/2024', 'PARECER', 'PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2024-07-19', 'CONTRATOS ADMINISTRATIVOS. ADESÂO AATA DE REGISTRO DE PREÇOS. MANIFESTAÇÂO JURíDICA REFERENCIAL', '', ''),
(261, 'Nº 64/2024', 'OFICIO-CIRCULAR', 'GAB/SPO/SPO-MEC', '2024-09-20', 'ImplementaÇÚo de Cláusulas em Contratos com Ag¬ncias de Publicidade para Combate a Fake News - Ac│rdÚo 2553/2022-Plenário', '', 'file:///B:/PROAD/2024/Informes%20SEI/SEI_MEC%20-%205240327%20-%20Of%C3%ADcio%20Circular%20-%20out..html'),
(262, 'Nº 00118/2024', 'DESPACHO', 'PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2024-07-01', 'Entendimentos: instrumentos coletivos, recomenda-se aos fiscais e gestores de contrato, precedentes do TST reconhecendo a validade de acordos e convenÇêes coletivas.', '11-11-2024-11-30-48-DESPACHO-n.-00118_2024_PROJU_PFIFMATO-GROSSO-DO-SUL_PGF_AGU.pdf', ''),
(263, 'Nº 00013/2024', 'PARECER', 'CNLCA/CGU/AGU', '2024-04-26', 'Instrumentos coletivos de trabalho - Acordos e ConvenÇêes coletivas; 2. Encaminhamento para registro como formalidade necessária; 3. CondiÇÚo de eficácia como regra, devendo ser conferida pela Administração quando da análise de pedidos de repactuaÇÚo; 4. Entendimento do TST que reconhece a eficácia dos acordos e convenÇêes coletivas independente de registro', '11-11-2024-11-33-46-PARECER-n.-00013_2024_CNLCA_CGU_AGU.pdf', ''),
(264, '7/2024', 'OFICIO-CIRCULAR', 'PROAD/RT/IFMS', '2024-07-02', 'RecomposiÇÚo OrÇamentária. Maio/2024.', '11-11-2024-11-37-08-Oficio-Circular---RT-7_2024---PROAD_RT_IFMS.pdf', ''),
(265, 'Nº 66/2024', 'OFICIO-CIRCULAR', 'GAB/SPO/SPO-MEC', '2024-11-11', 'PublicaÇÚo da Lei nº 15.001, de 16/10/2024. Altera a Lei de Diretrizes e Bases da Educação Nacional.', '25-11-2024-11-17-00-Ofício-Circular-Nº-66_2024_GAB_SPO_SPO-MEC.pdf', ''),
(267, 'Nº70/2024', 'OFICIO-CIRCULAR', 'AB/SPO/SPO-MEC', '2024-11-26', 'ExecuÇÚo de emendas parlamentares impositivas para o repasse de recursos para obras efetivamente já iniciadas e em andamento, ou para execução de aÇêes voltadas para atendimento de calamidade pública.', '03-12-2024-08-24-38-Ocio-Circular-Nº-70_2024_GAB_SPO_SPO-MEC.pdf', ''),
(268, 'nº 11/2024', 'PORTARIA', ' MF/MPO/MGI/CGU/SRI-PR', '2024-08-26', 'Dispõe sobre os procedimentos acerca da execução de emendas parlamentares impositivas para o repasse de recursos para obras efetivamente já iniciadas e em andamento ou para execução de aÇêes voltadas para atendimento de calamidade pública em atendimento ao disposto na decisÚo cautelar do Supremo Tribunal Federal, proferida em 14 de agosto de 2024, no âmbito da AÇÚo Direta de Inconstitucionalidade nº 7.697', '03-12-2024-08-26-20-PORTARIA-CONJUNTA-MF_MPO_MGI_CGU_SRI-PR-Nº-111,-DE-26-DE-AGOSTO-DE-2024.pdf', ''),
(269, 'Nº 1/2024', 'PORTARIA', 'MEC', '2024-11-18', 'Divulga o calendário e os procedimentos do encerramento do exercício financeiro de 2024, a serem observados no âmbito do Ministério da Educação, em conformidade com a MacrofunÇÚo 02.03.18 - Encerramento do ExercÍcio do Manual do Sistema Integrado de Administração Financeira do Governo Federal - Siafi, publicada pela Secretaria do Tesouro Nacional.', '03-12-2024-09-17-03-PORTARIA-Nº-1,-DE-18-DE-NOVEMBRO-DE-2024.pdf', ''),
(270, 'Nº 71/2024', 'OFICIO-CIRCULAR', 'GAB/SPO/SPO-MEC', '2024-11-27', 'PublicaÇÚo da Portaria SPO/SE/MEC nº 1, de 18/11/2024: Procedimentos, orientaÇêes e recomendaÇêes relacionados ao encerramento do exercício de 2024 e abertura do exercício de 2025.', '03-12-2024-09-18-59-Ocio-Circular-Nº-71_2024_GAB_SPO_SPO-MEC.pdf', ''),
(271, 'Nº 1', 'INSTRUÇÃO NORMATIVA', ' PROAD/IFMS', '2024-11-26', 'Dispõe sobre os procedimentos necessários para apuraÇÚo da quilometragem mensal dos veÍculos oficiais do Instituto Federal de Educação, Ci¬ncia e Tecnologia de Mato Grosso do Sul em viagens e deslocamentos.', '09-12-2024-12-07-51-INSTRUÇÃO-NORMATIVA-PROAD_IFMS-Nº-1,-DE-26-DE-NOVEMBRO-DE-2024--A-puração-da-quilometragens-mensal-dos-veículos-do-IFMS.pdf', ''),
(272, '00123/2024', 'DESPACHO', 'PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2024-07-09', 'Trata da RevisÚo das OrientaÇêes Normativas n. 48 e 49 em razÚo da publicaÇÚo da Lei nº 14.133, de 2021,', '07-01-2025-09-57-46-DESPACHO-n.-00123-2024-PROJU-PFIFMATO-GROSSO-DO-SUL-PGF-AGU---LICITAÇÕES.pdf', ''),
(273, '13/2023', 'PARECER', 'CNLCA/CGU/AGU', '2023-12-19', 'Análise quanto á necessidade de revisÚo das OrientaÇêes Normativas n. 48 e 49 em razÚo da publicaÇÚo da Lei nº 14.133, de 2021.', '07-01-2025-10-00-55-PARECER-n.-00013-2023-CNLCA-CGU-AGU.pdf', ''),
(274, '076/2023', 'OFICIO', 'CECANE/IFPE', '2023-07-07', 'Retorno de encaminhamentos relacionados ás Demandas e ProposiÇêes do PNAE na Rede Federal no IV Encontro Nacional do PNAE para a Rede Federal', '07-01-2025-10-13-00-OFÍCIO-076_2023_CECANE_IFPE.docx.pdf', ''),
(275, '007/2024', 'INFORME', 'Fnde/MEC', '2024-07-16', 'Informe Recursos PNAE, um instrumento, por meio do qual, a CoordenaÇÚo-Geral do Programa Nacional de AlimentaÇÚo Escolar (CGPAE) do Fundo Nacional de Desenvolvimento da Educação (FNDE) disponibiliza informaÇêes sobre o repasse dos recursos federais do Programa Nacional de AlimentaÇÚo Escolar (PNAE).', '', ''),
(276, '60/2024', 'PARECER', 'DECOR/CGU/AGU', '2024-10-15', 'Diverg¬ncia entre │rgÚos jurÍdicos consultivos desta Advocacia-Geral da UniÚo acerca da regularidade do cumprimento da exig¬ncia de reserva de cargos para pessoa com defici¬ncia e para reabilitado da Previd¬ncia Social por parte da empresa que nÚo logrou ¬xito em atender o comando do art. 93 da Lei nº 8.213, de 24 de julho de 1991, por circunstÓncias alheias a sua vontade.', '07-01-2025-10-28-17-PARECER-nº-00060_2024_DECOR_CGU_AGU.pdf', ''),
(278, '00172/2024', 'DESPACHO', 'PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2024-12-02', 'NORMAS E RITOS DE PROCESSOS ADMINISTRATIVOS, CíVEIS E PENAIS', '07-01-2025-10-30-13-DESPACHO-n.-00172_2024_PROJU_PFIFMATO-GROSSO-DO-SUL_PGF_AGU.pdf', ''),
(279, '46/2023', 'PARECER', 'CGGP/DECOR/CGU/AGU', '2023-12-11', 'Versa a respeito de prescriÇÚo da pretensÚo punitiva estatal de sanÇêes administrativas em contratos regidos pela Lei n. 8.666/1993, pela Lei n. 10.520/2002 e pela Lei n. 12.462/2011', '', ''),
(280, '00002/2025', 'DESPACHO', 'PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2025-01-06', 'NORMAS E RITOS DE PROCESSOS ADMINISTRATIVOS, CíVEIS E PENAIS', '10-01-2025-10-58-19-DESPACHO-n.-00002_2025_PROJU_PFIFMATO-GROSSO-DO-SUL_PGF_AGU.pdf', ''),
(281, '4/2024', 'OFICIO-CIRCULAR', '- DIRLI/DIRAP/PROAD/RT/IFMS', '2024-12-20', 'OrientaÇêes e procedimentos para instruÇÚo processual das contrataÇêes, no âmbito do IFMS.', '10-01-2025-11-01-36-Oficio-Circular---RT-4_2024---DIRLI_DIRAP_PROAD_RT_IFMS--Orientações-e-procedimentos-contratações.pdf', ''),
(282, '00001/2024', 'PARECER', 'GERTEC/ELIC/PGF/AGU', '2024-11-13', 'Contrato de prestaÇÚo de serviços e fornecimentos continuados. Termo aditivo. ProrrogaÇÚo de vig¬ncia com fundamento no art. 107 da Lei nº 14.133, de 1º de abril de 2021.', '20-01-2025-10-12-48-PARECER-REFERENCIAL-00001_2024_GERTEC_ELIC_PGF_AGU--Contrato-de-prestação-de-serviços-e-fornecimentos-continuados.-Termo-aditivo.-Prorrogação-de-vigência-no-atr.-107-da-Lei-n.-14.133-de-abril-de-2021.', ''),
(284, '00004/2024/GERTEC/ELIC/PGF/AGU', 'PARECER', 'GERTEC/ELIC/PGF/AGU', '2024-11-13', 'PARECER REFERENCIAL N. 00004_2024_GERTEC_ELIC_PGF_AGU - Contrato de prestaÇÚo de serviços continuados. Termo aditivo. ProrrogaÇÚo de vig¬ncia com fundamento no art. nº 57,II, da Lei 8.666, de 21 de junho de 1993 ou no art. 57, º4º, da Lei 8.666, de 1993.', '20-01-2025-10-19-04-PARECER-REFERENCIAL-N.-00004_2024_GERTEC_ELIC_PGF_AGU---PARECER-REFERENCIAL.pdf', ''),
(285, '00001/2024', 'OFICIO-CIRCULAR', 'COORD/ELIC/PCG/AGU', '2024-12-03', 'Planos, Programas e Projetos de Trabalho e Outros', '20-01-2025-10-23-33-Ofício-Circular-n.-0001_2024_COORD_ELIC_PCG_AGU--Planos,-Programas-e-Projetos-de-Trabalho-e-Outros.pdf', ''),
(286, '0008/2025', 'ACÓRDÃO', 'PROJU/PFIFMATOGROSSODOSUL/PGF/AGU', '2025-01-10', 'LICITAÇçES E OUTROS', '20-01-2025-10-48-52-DESPACHO-n.-0008_2025_PROJU_PFIFMATOGROSSODOSUL_PGF_AGU-LICITAÇÕES-E-OUTROS.pdf', ''),
(287, '00021/2023', 'PARECER', 'CNLCA/CGU/AGU', '2024-06-18', 'RevisÚo e atualizaÇÚo da OrientaÇÚo Normativa da Advocacia-Geral da UniÚo nº 54, que versa sobre a atribuiÇÚo legal para definiÇÚo da natureza comum do bem ou serviÇo ou do caráter de obra ou serviÇo de engenharia para fins de enquadramento da modalidade de licitaÇÚo.', '28-01-2025-09-55-30-Parecer-n.-00021_2023_CNLCA_CGU_AGU---Revisão-e-atualização-da-Orientação-Normativa-da-Advocacia-Geral-da-União-nº-54,-que-versa-sobre-a-atribuição.pdf', ''),
(288, '507', 'DESPACHO', 'MINISTRO CHEFE DA ADVOCACIA-GERAL DA UNIÃO', '2024-12-16', 'ALTERAÇÂO DE ORIENTAÇÂO NORMATIVA', '28-01-2025-09-57-16-Despacho-do-Ministro-Chefe-da-Advocacia-geral-da-União-nº-507--ALTERAÇÃO-DE-ORIENTAÇÃO-NORMATIVA.pdf', ''),
(289, ' 00022/2024 - 00521/2024 - 00524', 'DESPACHO', 'CNLCA/CGU/AGU - GAB/DECOR/CGU/AGU - GAB/CGU/AGU', '2024-08-01', 'RevisÚo e atualizaÇÚo das OrientaÇêes Normativas da Advocacia-Geral da UniÚo nº 19, 20, 21, 54 e 64.', '28-01-2025-10-02-08-Despacho-n.-00022_2024_CNLCA_CGU_AGU---Revisão-e-atualização-das-Orientações-Normativas-da-Advocacia-Geral-da-União-no-19,-20,-21,-54-e-64..pdf', ''),
(290, '03635/2024', 'DESPACHO', 'CONJUR-MEC/CGU/AGU', '2024-12-28', 'LICITAÇçES', '28-01-2025-10-03-47-DESPACHO-n.-03635_2024_CONJUR-MEC_CGU_AGU---Licitações.pdf', ''),
(294, '00103/2025', 'OFICIO', 'SGCT/AGU', '2025-01-08', 'ORÇAMENTO', '21-03-2025-15-47-19-OFÍCIO-n.-00103_2025_SGCT_AGU---A-suspensão-imediata-dos-repasses-às-entidades-que-não-proporcionem-transparência-adequada-ou-que-não-divulguem-as-informações-requeridas,-nos-termos-do-Relatório-da-Co', ''),
(296, '4/2025', 'OFICIO', 'GAB/SPO/SPO-MEC', '2025-02-10', 'Prazos para reestimativas de arrecadaÇÚo de receitas orçamentárias de fontes pr│prias de 2025 e estimativas para o PLOA 2026.', '21-03-2025-16-09-36-Ocio-Circular-Nº-4_2025_GAB_SPO_SPO-MEC.pdf', ''),
(297, '04/2025', 'OFICIO', 'GAB/SPO/SPO-ME', '2025-02-10', 'ANEXO I - PRAZOS - Referente ao OfÍcio Circular que trata dos prazos para reestimativas de arrecadaÇÚo de receitas orçamentárias de fontes pr│prias de 2025 e estimativas para o PLOA 2026.', '21-03-2025-16-12-50-ANEXO-I---Referente-ao-Ofício-Circular-que-trata-dos-prazos-para-reestimativas-de-arrecadação-de-receitas-orçamentárias-de-fontes-próprias-de-2025-e-estimativa-para-PLOA-2026.pdf', ''),
(298, '4/2025', 'OFICIO', 'GAB/SPO/SPO-MEC', '2025-02-10', 'ANEXO II - Modelos de Estimativas e Reestimativas de Receitas Pr│prias do Ministério da Educação - MERP', '21-03-2025-16-14-06-Modelos-de-Estimativas-e-Reestimativas-de-Receitas-Próprias-do-Ministério-da-Educação---MERP.pdf', ''),
(299, '44/2025', 'PARECER', 'PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2025-03-20', 'CONTRATOS ADMINISTRATIVOS: Estudo TÉcnico Preliminar - ETP', '21-03-2025-16-19-38-PARECER-n.-00044_2025_PROJU_PFIFMATO-GROSSO-DO-SUL_PGF_AGU.pdf', ''),
(300, '1/2025', 'OFICIO-CIRCULAR', 'PROAD/RT/IFMS', '2025-03-07', 'OrientaÇêes sobre Procedimentos para Evitar Juros, Multas e PrejuÍzos ao Erário.', '25-03-2025-11-35-59-Oficio-Circular---RT-1_2025---PROAD_RT_IFMS---Orientaç-ões-sobre-Procedimentos-para-Evitar-Juros,-Multas-e-Prejuízos-ao-Erário..pdf', ''),
(301, '36/2024', 'PARECER', 'DECOR/CGU/AGU', '2024-06-25', 'Seguro-Garantia', '31-03-2025-10-53-59-Parecer-n.-00036_2024_DECOR_CGU_AGU.pdf', ''),
(302, '13/2025', 'OFICIO', 'GAB/SPO/SPO-MEC', '2025-04-09', 'Informa Parecer de ForÇa Execut│ria n. 00327/2025/SGCT/AGU, e decisÚo relativa á ArguiÇÚo de Descumprimento de Preceito Fundamental (ADPF) 854.', '15-04-2025-11-55-40-Ofício-Circular-Nº-13_2025_GAB_SPO_SPO-MEC---Informa-Parecer-de-Força-Executória-n.-003272025SGCTAGU,-e-decisão-relativa-à.pdf', ''),
(303, '16/2024', 'PARECER', 'CNLCA/CGU/AGU', '2024-07-09', 'PRORROGAÇÂO DE CONTRATO DE LOCAÇÂO', '23-04-2025-15-35-18-PARECER-n.-000162024CNLCACGUAGU---PRORROGAÇÃO-DE-CONTRATO-DE-LOCAÇÃO.pdf', ''),
(304, '21/2025', 'OFICIO-CIRCULAR', 'GAB/SPO/SPO-MEC', '2025-04-17', 'Pagamento de anuidade ou de participaÇÚo em organismos e entidades nacionais e internacionais.', '24-04-2025-16-06-27-Ocio-Circular-Nº-21_2025_GAB_SPO_SPO-MEC---Pagamento-de-anuidade-ou-de-parcipação-em-organismos-e-endades-nacionais-e-internacionais.pdf', ''),
(305, '00048/2025', 'DESPACHO', '/PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2025-04-22', 'NORMAS E RITOS DE PROCESSOS ADMINISTRATIVOS, CíVEIS E PENAIS - Parecer Referencial nº 00001/2025/GERTEC/ELIC/PGF/AGU e Parecer Referencial nº 00002/2025/GERTEC/ELIC/PGF/AGU', '25-04-2025-09-50-53-DESPACHO-n.-00048_2025_PROJU_PFIFMATO-GROSSO-DO-SUL_PGF_AGU.pdf', ''),
(306, '00001/2025', 'PARECER', 'GERTEC/ELIC/PGF/AGU', '2025-02-21', 'PARECER REFERENCIAL n. 00001/2025 - Contrato de prestaÇÚo de serviços e fornecimentos continuados. Termo aditivo. ProrrogaÇÚo de vig¬ncia com fundamento no art. 107 da Lei nº 14.133, de 1º de abril de 2021. RecomendaÇÚo para adoÇÚo do presente parecer como Parecer Referencial, na forma da OrientaÇÚo Normativa AGU n.º 55, de 23 de maio de 2014 e Portaria PGF nº 262, de 05 de maio de 2017, nos casos de aus¬ncia de dúvidas jurÍdicas.', '25-04-2025-09-52-38-PARECER-REFERENCIAL-n.-00001_2025_GERTEC_ELIC_PGF_AGU.pdf', ''),
(307, '00002/2025', 'PARECER', 'GERTEC/ELIC/PGF/AGU', '2025-02-21', 'PARECER REFERENCIAL n. 00002/2025 - Contrato de prestaÇÚo de serviços continuados. Termo aditivo. ProrrogaÇÚo de vig¬ncia com fundamento no Art. 57, II, da Lei 8.666, de 21 de junho de 1993 ou no Art. 57, º4º, da Lei 8.666, de 1993. RecomendaÇÚo para adoÇÚo do presente parecer como Parecer Referencial, na forma da OrientaÇÚo Normativa AGU n.º 55, de 23 de maio de 2014 e Portaria PGF nº 262, de 05 de maio de 2017, nos casos de aus¬ncia de dúvidas jurÍdicas.', '25-04-2025-09-54-12-PARECER-REFERENCIAL-n.-00002_2025_GERTEC_ELIC_PGF_AGU.pdf', ''),
(308, '00001/2025', 'PARECER', 'GERTEC/ELIC/PGF/AGU', '2025-02-21', 'Contrato de prestaÇÚo de serviços e fornecimentos continuados. Termo aditivo. ProrrogaÇÚo de vig¬ncia com fundamento no art. 107 da Lei nº 14.133, de 1º de abril de 2021.', '25-06-2025-10-24-06-PARECER-REFERENCIAL-n.-00001_2025_GERTEC_ELIC_PGF_AGU---contrato-de-prestação-de-serviço-e-fornecimentos-continuados..pdf', ''),
(309, '00002/2025', 'PARECER', 'GERTEC/ELIC/PGF/AGU', '2025-02-21', 'Contrato de prestaÇÚo de serviços continuados. Termo aditivo. ProrrogaÇÚo de vig¬ncia com fundamento no Art. 57, II, da Lei 8.666, de 21 de junho de 1993 ou no Art. 57, º4º, da Lei 8.666, de 1993.', '25-06-2025-10-25-55-PARECER-REFERENCIAL-n.-00002_2025_GERTEC_ELIC-PGF_AGU---Contrato-de-prestação-de-serviços-continuados.-Termo-aditivo..pdf', ''),
(310, '00048/2025', 'DESPACHO', 'PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU', '2025-04-22', 'NORMAS E RITOS DE PROCESSOS ADMINISTRATIVOS, CíVEIS E PENAIS', '25-06-2025-10-27-30-DESPACHO-n.-00048_2025-PROJU-PFIFMATO-GROSSO-DO-SUL-PGF_AGU---Normas-e-ritos-de-processos-administrativos,-cíveis-e-penais..pdf', ''),
(313, '00063/2024', 'PARECER', 'DECOR/CGU/AGU', '2024-11-29', 'CADIN', '05-09-2025-12-05-24-CADIN---Parecer-AGU-e-e-mail.pdf', ''),
(314, '00447/2025', 'PARECER', 'NUMF/ESIFES/PGF/AGU', '2025-07-21', 'Dúvida jurÍdica sobre incid¬ncia de imposto de renda sobre bolsas do Programa Permanente de AvaliaÇÚo e Acompanhamento da P│s-GraduaÇÚo do IFMS (PAPG). Pela nÚo incid¬ncia de imposto de renda.', '25-07-2025-11-08-30-PARECER-n.-00447_2025_NUMF_ESIFES_PGF_AGU---Dúvida-Jurídica-sobre-incidência-de-IR-sobre-bolsas-do-Programa-Permanente-de-Avaliação-e-Acompanhamento-de-Pós-Graduação-do-IFMS.pdf', ''),
(315, 'RT 1/2025', 'OFICIO-CIRCULAR', ' PROPI/RT/IFMS', '2025-07-22', 'Encaminhamento do Parecer n. 00447/2025/NUMF/ESIFES/PGF/AGU - Análise jurÍdica sobre a incid¬ncia de Imposto de Renda (IRPF) sobre as bolsas do Programa Permanente de AvaliaÇÚo e Acompanhamento da P│s-GraduaÇÚo (PAPG).', '25-07-2025-11-09-41-Ofício-circular---RT-1_2025---PROPI_RT_IFMS---Encaminhamento-do-Parecer-n.-00447_2025_NUMF_ESIFES_PGF_AGU.pdf', ''),
(316, '00003/2025 e 00004/2025', 'PARECER', '5/GERTEC/ELIC/PGF/AGU', '2025-06-18', 'ContrataÇÚo direta de serviÇo público essencial de fornecimento de água tratada e esgotamento sanitário e ContrataÇÚo direta de serviÇo público essencial de fornecimento de energia elÉtrica no Ambiente de ContrataÇÚo Regulada', '25-07-2025-11-48-10-Parecer-Referencialn.-3_2025-3-n.-4_2025---GERTEC_ELIC_PGF_AGU-e-DESPACHO-n.-00090_2025_PROJU_PFIFMATO-GROSSO-DO-SUL_PGF_AGU.pdf', ''),
(317, '00006/2025', 'PARECER', 'GERTEC/ELIC/PGF/AGU ', '2025-08-18', 'DESPACHO Nº 00115/2025/PROJU/PFIFMATO GROSSO DO SUL/PGF/AGU, o qual trata do encaminhamento do OFíCIO-CIRCULAR Nº 00006/2025/COORD/ELIC/PGF/AGU (anexo), por meio do qual a CoordenaÇÚo da Equipe de LicitaÇêes e Contratos (ELIC) informa sobre o PARECER REFERENCIAL n. 00006/2025/GERTEC/ELIC/PGF/AGU (anexo), concernente á realizaÇÚo de procedimento licitat│rio para aquisiÇÚo de bens comuns, na modalidade pregÚo eletrônico, processado ou nÚo pelo Sistema de Registro de PreÇos, com cr', '17-09-2025-16-16-32-Despacho-nº-00115_2025_PROJU---Ofício-circular-nº-0006_2025_coord_elic_PGF_AGU---Parecer-Referencial-nº-0006_2025_GERTEC_ELIC_PGF_AGU.pdf', ''),
(318, '8/2025', 'PARECER', 'DECOR/CGU/AGU', '2023-06-06', 'DESPACHO Nº 00121-2025-PROJU-IFMS que encaminha o PARECER Nº 8/2023/DECOR/CGU/AGU, relativo á utilizaÇÚo de veÍculos oficiais pela Administração Pública Federal, bem como quanto á aplicabilidade das vedaÇêes do art. 6º do Decreto nº 9.287/2018 a todas as categorias de veÍculos oficiais, inclusive os de representaÇÚo', '17-09-2025-16-35-37-Despacho-nº00121_2025_PROJU_IFMS---Parecer-nº-8_2023_DECOR_CGU_AGU.pdf', '');

-- --------------------------------------------------------

--
-- Estrutura da tabela `configuracoes_smtp`
--

CREATE TABLE `configuracoes_smtp` (
  `id` int(11) NOT NULL,
  `host` varchar(255) NOT NULL DEFAULT 'smtp.gmail.com',
  `port` int(11) NOT NULL DEFAULT 587,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `encryption` varchar(10) NOT NULL DEFAULT 'tls',
  `from_email` varchar(255) NOT NULL,
  `from_name` varchar(255) NOT NULL DEFAULT 'SISPROAD',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `configuracoes_smtp`
--

INSERT INTO `configuracoes_smtp` (`id`, `host`, `port`, `username`, `password`, `encryption`, `from_email`, `from_name`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 'smtp.gmail.com', 587, 'jeferson.rodrigues@ifms.edu.br', '', 'tls', 'jeferson.rodrigues@ifms.edu.br', 'SISPROAD - IFMS', 0, '2025-10-03 19:34:38', '2025-10-06 15:44:51'),
(2, 'smtp.gmail.com', 587, 'jeferson.rodrigues@ifms.edu.br', 'llsk aewg rhdl ourf', 'tls', 'jeferson.rodrigues@ifms.edu.br', 'SISPROAD - IFMS', 0, '2025-10-06 15:44:51', '2025-10-06 15:55:25'),
(3, 'smtp.gmail.com', 587, 'jeferson.rodrigues@ifms.edu.br', 'llsk aewg rhdl ourf', 'tls', 'jeferson.rodrigues@ifms.edu.br', 'SISPROAD - IFMS', 0, '2025-10-06 15:55:25', '2025-10-06 17:14:28'),
(4, 'smtp.gmail.com', 587, 'dircc@ifms.edu.br', 'igyv tlqi msjk birx', 'tls', 'jeferson.rodrigues@ifms.edu.br', 'administrador_site_proad', 1, '2025-10-06 17:14:28', '2025-10-06 17:14:28');

-- --------------------------------------------------------

--
-- Estrutura da tabela `coordenacao`
--

CREATE TABLE `coordenacao` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `coordenacao`
--

INSERT INTO `coordenacao` (`id`, `nome`, `ativo`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'Coordenação Geral', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(2, 'Coordenação de Ensino', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(3, 'Coordenação de Pesquisa', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(4, 'Coordenação de Extensão', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(6, 'Coordenação de Planejamento', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(8, 'Financeiro', 1, '2025-09-26 18:56:43', '2025-09-26 18:56:43'),
(9, 'Contábil', 1, '2025-09-26 18:59:12', '2025-09-26 18:59:12');

-- --------------------------------------------------------

--
-- Estrutura da tabela `emitente`
--

CREATE TABLE `emitente` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `emitente`
--

INSERT INTO `emitente` (`id`, `nome`, `ativo`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'Ministério da Educação', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(2, 'Secretaria de Educação Profissional e Tecnológica', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(3, 'Fundo Nacional de Desenvolvimento da Educação', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(4, 'Ministério das Comunicações', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(5, 'Superintendência de Desenvolvimento da Região Centro-Oeste', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(6, 'Instituto Federal de Mato Grosso do Sul', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(7, 'Reitoria', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(8, 'Pró-Reitoria de Administração', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(9, 'Pró-Reitoria de Ensino', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(10, 'Pró-Reitoria de Extensão', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(11, 'Pró-Reitoria de Pesquisa e Inovação', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(12, 'Pró-Reitoria de Desenvolvimento Institucional', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51');

-- --------------------------------------------------------

--
-- Estrutura da tabela `executante`
--

CREATE TABLE `executante` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `executante`
--

INSERT INTO `executante` (`id`, `nome`, `ativo`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'Campus Aquidauana', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(2, 'Campus Campo Grande', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(3, 'Campus Corumbá', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(4, 'Campus Coxim', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(5, 'Campus Dourados', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(6, 'Campus Jardim', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(7, 'Campus Naviraí', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(8, 'Campus Nova Andradina', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(9, 'Campus Ponta Porã', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(10, 'Campus Três Lagoas', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(11, 'CREAD', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(12, 'DIRTI', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(13, 'DIRIN', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(14, 'PROAD', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(15, 'PROEN', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(16, 'PROEX', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(17, 'PROPI', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(18, 'PRODI', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(20, 'funasa', 1, '2025-09-26 18:57:08', '2025-09-26 18:57:08');

-- --------------------------------------------------------

--
-- Estrutura da tabela `log_atualizacao_simec`
--

CREATE TABLE `log_atualizacao_simec` (
  `id` int(11) NOT NULL,
  `data_atualizacao` datetime NOT NULL,
  `total_processados` int(11) NOT NULL,
  `total_atualizados` int(11) NOT NULL,
  `arquivo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `log_atualizacao_simec`
--

INSERT INTO `log_atualizacao_simec` (`id`, `data_atualizacao`, `total_processados`, `total_atualizados`, `arquivo`, `created_at`) VALUES
(1, '2025-10-02 11:09:06', 113, 97, 'extrato_teds_recebidos_2025-10-02_16-57-36_processado_2025-01-02_17-30-00.xls', '2025-10-02 15:09:06'),
(2, '2025-10-02 11:10:38', 113, 97, 'extrato_teds_recebidos_processado_2025-10-02_17-10-38.xls', '2025-10-02 15:10:38'),
(3, '2025-10-02 11:38:49', 114, 97, 'extrato_teds_recebidos_processado_2025-10-02_17-38-49.xls', '2025-10-02 15:38:49'),
(4, '2025-10-02 13:00:14', 114, 97, 'extrato_teds_recebidos_processado_2025-10-02_19-00-13.xls', '2025-10-02 17:00:14');

-- --------------------------------------------------------

--
-- Estrutura da tabela `plataforma`
--

CREATE TABLE `plataforma` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `plataforma`
--

INSERT INTO `plataforma` (`id`, `nome`, `ativo`, `data_criacao`, `data_atualizacao`) VALUES
(2, 'TRANSFEREGOV 1', 1, '2025-09-25 17:36:51', '2025-09-26 18:10:00'),
(3, 'OUTRAS PLATAFORMAS 9', 1, '2025-09-25 17:36:51', '2025-09-26 18:09:48'),
(4, 'simec', 1, '2025-09-26 18:57:15', '2025-09-26 18:57:15');

-- --------------------------------------------------------

--
-- Estrutura da tabela `rco`
--

CREATE TABLE `rco` (
  `id` int(11) NOT NULL,
  `ted_id` int(11) NOT NULL,
  `tipo` enum('recebidos','concedidos') NOT NULL,
  `execucao_objeto` enum('Parcial','Total') NOT NULL,
  `atividades_previstas` text NOT NULL,
  `meta_prevista` text NOT NULL,
  `atividades_executadas` text NOT NULL,
  `meta_executada` text NOT NULL,
  `dificuldades` text DEFAULT NULL,
  `medidas` text DEFAULT NULL,
  `comentarios` text DEFAULT NULL,
  `nome_executante` varchar(100) DEFAULT NULL,
  `cargo` varchar(100) NOT NULL,
  `signature` longtext DEFAULT NULL,
  `status` enum('draft','preenchimento','finalizado','assinado','enviado') NOT NULL DEFAULT 'draft',
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `rco_anexos`
--

CREATE TABLE `rco_anexos` (
  `id` int(11) NOT NULL,
  `rco_id` int(11) NOT NULL,
  `nome_original` varchar(255) NOT NULL,
  `nome_arquivo` varchar(255) NOT NULL,
  `tamanho` bigint(20) NOT NULL,
  `extensao` varchar(10) NOT NULL,
  `caminho` varchar(500) NOT NULL,
  `data_upload` timestamp NOT NULL DEFAULT current_timestamp(),
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `registro_contabil`
--

CREATE TABLE `registro_contabil` (
  `id` int(11) NOT NULL,
  `nome_responsavel` varchar(100) NOT NULL,
  `nome_substituto` varchar(100) NOT NULL,
  `unidade` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `registro_contabil`
--

INSERT INTO `registro_contabil` (`id`, `nome_responsavel`, `nome_substituto`, `unidade`, `created_at`, `updated_at`) VALUES
(1, 'Cleunice Pereira da Silva', 'Saira Adrielly da Costa Tinoco', 11, '2025-10-03 13:47:30', '2025-10-03 13:47:46');

-- --------------------------------------------------------

--
-- Estrutura da tabela `registro_gestao`
--

CREATE TABLE `registro_gestao` (
  `id` int(11) NOT NULL,
  `nome_responsavel` varchar(100) NOT NULL,
  `nome_substituto` varchar(100) NOT NULL,
  `unidade` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `registro_gestao`
--

INSERT INTO `registro_gestao` (`id`, `nome_responsavel`, `nome_substituto`, `unidade`, `created_at`, `updated_at`) VALUES
(1, 'Igor Teixeira Berrogain', 'Jeferson velasques Rodrigues', 11, '2025-10-02 20:00:29', '2025-10-03 13:48:55');

-- --------------------------------------------------------

--
-- Estrutura da tabela `situacao`
--

CREATE TABLE `situacao` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `situacao`
--

INSERT INTO `situacao` (`id`, `nome`, `ativo`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'Termo em Cadastramento - Concedente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(2, 'Termo aguardando aprovação do Gestor Orçamentário do Proponente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(3, 'Em análise pelo Departamento Jurídico do Proponente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(4, 'Termo aguardando aprovação do Representante Legal do Proponente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(5, 'Em distribuição pelo Gabinete da Secretaria/Autarquia', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(6, 'Termo em análise pela Coordenação', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(7, 'Aguardando aprovação pela Diretoria', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(8, 'Em análise pelo Departamento Jurídico do Concedente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(9, 'Termo aguardando autorização do Representante Legal do Concedente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(10, 'Termo em análise orçamentária no FNDE', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(11, 'Aguardando aprovação do Secretário', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(12, 'Termo em análise pela UG intermediária', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(13, 'Termo aguardando validação da diretoria no FNDE', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(14, 'Termo em Análise pelo Gestor Orçamentário do Concedente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(15, 'Termo aprovado, aguardando Execução da Descentralização', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(16, 'Termo em Execução', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(17, 'Relatório de cumprimento do objeto aguardando aprovação do Gestor Orçamentário do Proponente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(18, 'Relatório de cumprimento do objeto aguardando aprovação do Representante Legal do Proponente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(19, 'Relatório de cumprimento do objeto em análise pela Coordenação', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(20, 'Termo Finalizado', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(21, 'Relatório de cumprimento do objeto aguardando aprovação da Diretoria', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(22, 'Relatório de cumprimento do objeto aguardando aprovação do Secretário', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(23, 'Relatório de cumprimento do objeto aguardando aprovação do Representante Legal do Concedente', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(24, 'Relatório de cumprimento do objeto aguardando aprovação da DIGAP FNDE', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(25, 'Em Diligência', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(26, 'Termo aguardando Disponibilidade Orçamentária', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(27, 'Arquivado', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(28, 'Termo em diligência do Relatório de cumprimento', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(29, 'Aguardando Prestação de Contas (RCO)', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(31, 'Comprovado no SIAFI', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(32, 'Termo em cadastramento - PROPONENTE', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(33, 'Termo em alteração - CONCEDENTE', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(34, 'Termo em alteração - PROPONENTE', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(36, 'Cadastrado', 1, '2025-09-26 18:56:24', '2025-09-26 18:56:24');

-- --------------------------------------------------------

--
-- Estrutura da tabela `teds`
--

CREATE TABLE `teds` (
  `id` int(11) NOT NULL,
  `numero_termo` int(11) NOT NULL,
  `numero_siafi` varchar(50) DEFAULT NULL,
  `concedente` varchar(250) NOT NULL,
  `titulo_objeto_despesa` varchar(220) NOT NULL,
  `situacao_documento` varchar(220) NOT NULL,
  `coordenacao` varchar(220) NOT NULL,
  `tipo_aplicacao` varchar(100) NOT NULL,
  `vigencia_inicial` date NOT NULL,
  `vigencia_final` date NOT NULL,
  `valor_firmado` decimal(10,2) NOT NULL,
  `executante_ifms` varchar(100) NOT NULL,
  `plataforma` varchar(100) NOT NULL,
  `processo_suap` varchar(220) NOT NULL,
  `link_processo_suap` varchar(220) NOT NULL,
  `valor_executado` decimal(10,2) DEFAULT NULL,
  `plano_trabalho_aprovado` varchar(220) DEFAULT NULL,
  `termo_aprovado` varchar(220) DEFAULT NULL,
  `fiscal_ted` varchar(220) DEFAULT NULL,
  `fiscal_ted_suplente` varchar(220) DEFAULT NULL,
  `portaria_fiscal` varchar(100) DEFAULT NULL,
  `data_rco` date DEFAULT NULL,
  `link_drive_rco` varchar(220) DEFAULT NULL,
  `data_atualizacao` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Extraindo dados da tabela `teds`
--

INSERT INTO `teds` (`id`, `numero_termo`, `numero_siafi`, `concedente`, `titulo_objeto_despesa`, `situacao_documento`, `coordenacao`, `tipo_aplicacao`, `vigencia_inicial`, `vigencia_final`, `valor_firmado`, `executante_ifms`, `plataforma`, `processo_suap`, `link_processo_suap`, `valor_executado`, `plano_trabalho_aprovado`, `termo_aprovado`, `fiscal_ted`, `fiscal_ted_suplente`, `portaria_fiscal`, `data_rco`, `link_drive_rco`, `data_atualizacao`) VALUES
(1, 13096, '1AAREC', 'MEC-FNDE', 'Vagas de cursos Técnicos - EJA/EPT', 'Termo em Execução', 'Coordenação-Geral de Fomento aos Sistemas de Ensino de Educação, Profissional e Tecnológica', 'Curso Presencial', '2024-03-18', '2026-12-30', 4031934.00, 'PROEN', 'SIMEC', '23347.012495.2023-07', 'https://suap.ifms.edu.br/processo_eletronico/processo/109126/', 0.00, '02-07-2024-14-12-35-SIMEC-ted-pt-13096.pdf	', '02-07-2024-14-12-35-TED_13096_ASSINADO.pdf', 'Glaucia Lima Vasconcelos', 'Felipe de Freitas Pires', 'PORTARIA Nº 486 DE 28 DE MARÇO DE 2024', '0000-00-00', 'Não informado', NULL),
(2, 13091, '1AAPRP', 'MEC-SETEC', 'Aquisição de Equipamentos e Mobiliários diversos', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Equipamentos/Moveis', '2023-12-06', '2025-12-31', 4099531.21, 'PROAD', 'SIMEC', '23347.012490.2023-76', 'https://suap.ifms.edu.br/processo_eletronico/processo/109121/', 0.00, '02-07-2024-14-56-26-SIMEC-ted-pt-13091.pdf	', '02-07-2024-14-56-26-SIMEC_TED_13091.pdf', 'Jeferson Velasques Rodrigues', 'Marcello Carmo da Silva', 'PORTARIA Nº 211 DE 7 DE FEVEREIRO DE 2024', '0000-00-00', 'Não informado', NULL),
(3, 12917, '1AAOQJ', 'MEC-SETEC', 'Apoio à participação na 3ª Semana Nacional da EPT', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Extensão', '2023-10-11', '2023-10-31', 17058.55, 'PROPI', 'SIMEC', '23347.011655.2023-92', 'https://suap.ifms.edu.br/processo_eletronico/processo/108287/', 17058.55, '02-07-2024-15-10-54-SIMEC-ted-pt-12917.pdf	', '02-07-2024-15-10-54-SIMEC_TED_12917.pdf', 'Flavio Renato Matsubara', 'Edilene de Jesus Chagas Pinheiro', 'PORTARIA Nº 1267, DE 24 DE OUTUBRO DE 2023', '2024-02-05', 'Não informado', NULL),
(4, 12661, '1AANYQ', 'MEC-SETEC', 'Conclusão da Construção do Bloco C - Campus Dourados (ID 53713)', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2023-08-31', '2024-12-31', 382294.24, 'PRODI', 'SIMEC', '23347.009482.2023-42', 'https://suap.ifms.edu.br/processo_eletronico/processo/106117/', 0.00, '02-07-2024-15-33-44-Plano_Trabalho_assinado_12661.pdf	', '02-07-2024-15-33-44-TED_12661_ASSINADO.pdf', 'Carlos Vinicius da Silva Figueiredo', 'Fernando Silveira Alves', 'PORTARIA Nº 1127 DE 20 DE SETEMBRO DE 2023', '0000-00-00', 'Não informado', NULL),
(5, 12652, '1AANUX', 'MEC-SETEC', 'Construção da Área de Convivência do Campus Corumbá', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2023-08-22', '2024-12-31', 864670.43, 'PRODI', 'SIMEC', '23347.009413.2023-39', 'https://suap.ifms.edu.br/processo_eletronico/processo/106048/', 0.00, '02-07-2024-15-32-43-SIMEC-ted-pt-12652.pdf	', '02-07-2024-15-32-43-TED_12652.pdf', 'Wanderson da Silva Batista', 'Fernando Silveira Alves', 'PORTARIA Nº 1083 DE 1 DE SETEMBRO DE 2023', '0000-00-00', 'Não informado', NULL),
(6, 12471, '1AAPBA', 'MEC-FNDE', 'Oferta de Vagas no Programa Mulheres Mil - 2023 / 2024', 'Termo em Execução', 'Coordenação-Geral de Fomento aos Sistemas de Ensino de Educação, Profissional e Tecnológica', 'Extensão', '2023-11-06', '2025-12-30', 192000.00, 'PROEX', 'SIMEC', '23347.008489.2023-47', 'https://suap.ifms.edu.br/processo_eletronico/processo/105126/', 0.00, '02-07-2024-15-41-51-SIMEC-ted-pt-12471.pdf	', '02-07-2024-15-41-51-TED_12471.pdf', 'Anderson Martins Correa', 'Diego Henrique Oliveira Barbosa', 'PORTARIA Nº 1346 DE 16 DE NOVEMBRO DE 2023', '0000-00-00', 'Não informado', NULL),
(7, 12310, '1AAMYP', 'MEC-SETEC', 'Construção quadra poliesportiva do Campus Três Lagoas', 'Comprovado no SIAFI.', 'Coordenação Geral de Planejamento e Gestão da Rede', 'Obra', '2023-07-04', '2024-12-31', 272346.11, 'PRODI', 'SIMEC', '23347.008173.2023-55', 'https://suap.ifms.edu.br/processo_eletronico/processo/104809/', 0.00, '02-07-2024-15-48-05-SIMEC-ted-pt-12310.pdf	', '02-07-2024-15-48-05-TED_12310.pdf', 'Walterisio Goncalves Carneiro Junior', 'Fernando Silveira Alves', 'PORTARIA Nº 1139 DE 21 DE SETEMBRO DE 2023', '0000-00-00', 'Não informado', NULL),
(8, 12226, '1AAMSL', 'MEC-FNDE', 'Oferta de cursos no âmbito do Sistema UAB/Edital 09/2022', 'Termo em Execução', 'DIRETORIA DE EDUCACAO A DISTANCIA/CAPES - DED/CAPES', 'Curso EAD', '2023-06-16', '2025-12-31', 197100.00, 'CREAD', 'SIMEC', '23347.005689.2023-48', 'https://suap.ifms.edu.br/processo_eletronico/processo/104809/', 0.00, '02-07-2024-15-56-59-SIMEC-ted-pt-12226.pdf	', '02-07-2024-15-56-59-TED_12226.pdf', 'Marcos Benicio', 'Mario Werdemberg', 'PORTARIA Nº 719, DE 30 DE JUNHO DE 2023', '0000-00-00', 'Não informado', NULL),
(9, 11729, '1AAMLK', 'MEC-SETEC', 'Edital Setec nº 35/2020 - Rede Maker - Fase II', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Extensão', '2022-12-20', '2024-04-30', 197295.95, 'PROPI', 'SIMEC', '23347.014614.2022-77', 'https://suap.ifms.edu.br/processo_eletronico/processo/96375/', 0.00, '02-07-2024-16-30-39-SIMEC-ted-pt-11729.pdf	', '02-07-2024-16-30-39-TED_11729.pdf', 'Ivilaine Pereira Delguingaro	', 'Flavio Renato Matsubara', 'PORTARIA Nº 1447 DE 22 DE DEZEMBRO DE 2022', '2024-05-14', 'Não informado', NULL),
(10, 11966, '1AALIQ', 'MEC-SETEC', 'Construção do Bloco F do Campus Campo Grande', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2022-12-29', '2025-06-29', 4105443.58, 'PRODI', 'SIMEC', '23347.014879.2022-75', 'https://suap.ifms.edu.br/processo_eletronico/processo/96640/', 0.00, '02-07-2024-16-18-32-SIMEC-ted-pt-11966.pdf	', '02-07-2024-16-18-32-TED_11966.pdf', 'Dejahyr Lopes Junior', 'Joao Otavio Cenedezi Pimenta', 'PORTARIA Nº 9, DE 5 DE JANEIRO DE 2023', '0000-00-00', 'Não informado', NULL),
(11, 12035, '1AAMLK', 'MEC-FNDE', 'Oferta de vagas em curso de qualificação profissional – EnergIFE', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação-Geral de Fomento aos Sistemas de Ensino de Educação, Profissional e Tecnológica', 'Curso Presencial', '2023-05-11', '2024-12-31', 324000.00, 'PROEX', 'SIMEC', '23347.001851.2023-59', 'https://suap.ifms.edu.br/processo_eletronico/processo/98497/', 0.00, '02-07-2024-16-44-32-SIMEC-ted-pt-12035.pdf	', '02-07-2024-16-44-32-TED_12035.pdf', 'Diego Barbosa', 'Antonio Neves', 'PORTARIA Nº 558 DE 19 DE MAIO DE 2023', '0000-00-00', 'Não informado', NULL),
(12, 11506, '1AAKEH', 'MEC-SETEC', 'EI40860009-Correção de problemas no uso/manejo do solo-Nova Andradina', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Pesquisa', '2022-09-08', '2023-07-25', 700000.00, 'PROPI', 'SIMEC', '23347.011145.2022-34', 'https://suap.ifms.edu.br/processo_eletronico/processo/92922/', 700000.00, '04-07-2024-15-01-11-SIMEC-ted-pt-11506.pdf	', '04-07-2024-15-01-11-TED_11506.pdf', 'Claudio Zarate Zanavria', 'Felipe Fernandes de Oliveira', 'PORTARIA Nº 1169 DE 26 DE SETEMBRO DE 2022', '2023-11-28', 'Não informado', NULL),
(13, 11376, '1AAKWU', 'MEC-SETEC', 'EI14510009-Construção tanques para criação de tilápia Nova Andradina', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Pesquisa', '2022-12-06', '2023-11-01', 250000.00, 'PROPI', 'SIMEC', '23347.012311.2022-10', 'https://suap.ifms.edu.br/processo_eletronico/processo/94084/', 250000.00, '04-07-2024-15-10-10-SIMEC-ted-pt-11376.pdf	', '04-07-2024-15-10-10-TED_11376.pdf', 'DIEGO HENRIQUE OLIVEIRA BARBOSA', 'ANTÔNIO ELADIO VICTORIA NEVES', 'PORTARIA Nº 1408 DE 13 DE DEZEMBRO DE 2022', '2024-04-02', 'Não informado', NULL),
(14, 11014, '1AAIOQ', 'MEC-SETEC', 'Construção do Bloco C - Campus Dourados ID 53713', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2022-04-29', '2023-08-01', 1320672.04, 'PRODI', 'SIMEC', '23347.005470.2022-68', 'https://suap.ifms.edu.br/processo_eletronico/processo/87272/', 1249505.83, '04-07-2024-15-29-50-SIMEC-ted-pt-11014.pdf	', '04-07-2024-15-29-50-TED_11014.pdf', 'Carlos Vinicius da Silva Figueiredo', 'Fernando Silveira Alves', 'PORTARIA Nº 718 DE 24 DE JUNHO DE 2022', '2023-08-31', 'Não informado', NULL),
(15, 11013, '1AAIOR', 'MEC-SETEC', 'Construção de quadra - Campus Corumbá ID 52802', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2022-04-29', '2024-01-31', 0.00, 'PRODI', 'SIMEC', '23347.005469.2022-33', 'https://suap.ifms.edu.br/processo_eletronico/processo/87271/', 0.00, '04-07-2024-15-26-52-SIMEC-ted-pt-11013.pdf	', '04-07-2024-15-26-52-TED_11013.pdf', 'Wanderson Batista', 'Fernando Silveira Alves', 'PORTARIA Nº 1012 DE 16 DE AGOSTO DE 2022', '2023-10-20', 'Não informado', NULL),
(16, 11012, '1AAIOS', 'MEC-SETEC', 'Construção de quadra - Campus Jardim ID 50384', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2022-04-29', '2025-06-29', 1100388.71, 'PRODI', 'SIMEC', '23347.005466.2022-08', 'https://suap.ifms.edu.br/processo_eletronico/processo/87268/', 0.00, '04-07-2024-15-38-38-SIMEC-ted-pt-11012.pdf	', '04-07-2024-15-38-38-TED_11012.pdf', 'Sirley da Silva Rojas Oliveira	', 'Fernando Silveira Alves', 'PORTARIA Nº 716 DE 24 DE JUNHO DE 2022', '0000-00-00', 'Não informado', NULL),
(17, 11011, '1AAIOM', 'MEC-SETEC', 'Construção do Bloco C - Campus Jardim ID 53791', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2022-04-29', '2025-06-29', 2739251.22, 'PRODI', 'SIMEC', '23347.005465.2022-55', 'https://suap.ifms.edu.br/processo_eletronico/processo/87267/', 0.00, '04-07-2024-15-45-42-SIMEC-ted-pt-11011.pdf	', '04-07-2024-15-45-42-TED_11011.pdf', 'Sirley da Silva Rojas Oliveira', 'Fernando Silveira Alves', 'PORTARIA Nº 720 DE 27 DE JUNHO DE 2022', '0000-00-00', 'Não informado', NULL),
(18, 10811, '1AAGMH', 'MEC-SETEC', 'Protótipo de Cultivo Hidropônico NFT em Mato Grosso do Sul.', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Pesquisa', '2021-12-08', '2023-12-02', 232000.00, 'PROPI', 'SIMEC', '23347.010877.2021-26', 'https://suap.ifms.edu.br/processo_eletronico/processo/81047/', 0.00, '04-07-2024-16-08-06-SIMEC-ted-pt-10811.pdf	', '04-07-2024-16-08-06-ted_10811.pdf', 'JOVACI ALVES DE NOVAIS', 'RICARDO DE CARVALHO', 'PORTARIA Nº 1332 DE 14 DE DEZEMBRO DE 2021', '2024-04-01', 'Não informado', NULL),
(19, 10804, '1AAGKK', 'MEC-SETEC', 'Aquisição de computadores e notebooks para o IFMS - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'TIC', '2021-12-06', '2022-12-01', 2923142.00, 'DIRTI', 'SIMEC', '23347.010733.2021-70', 'https://suap.ifms.edu.br/processo_eletronico/processo/80908/', 2923142.00, '04-07-2024-16-17-27-SIMEC-ted-pt-10804.pdf	', '04-07-2024-16-17-27-TED_10804.pdf', 'Jucimara Neves da Silva', 'Suellen Suely da Rosa Figueiredo', 'PORTARIA Nº 1335 DE 17 DE DEZEMBRO DE 2021', '2024-04-01', 'Não informado', NULL),
(20, 10674, '1AAFYJ', 'MEC-FNDE', 'Oferta de vagas em curso de qualificação profissional - Energif', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação-Geral de Fomento aos Sistemas de Ensino de Educação, Profissional e Tecnológica', 'Curso Presencial', '2021-11-09', '2023-07-31', 492000.00, 'PROEX', 'SIMEC', '23347.009157.2021-18', 'https://suap.ifms.edu.br/processo_eletronico/processo/79342/', 320000.00, '04-07-2024-16-26-24-SIMEC-ted-pt-10674.pdf	', '04-07-2024-16-26-24-TED_10674.pdf', 'DIEGO HENRIQUE OLIVEIRA BARBOSA', 'ANTÔNIO ELADIO VICTORIA NEVES', 'PORTARIA Nº 121 DE 10 DE FEVEREIRO DE 2022', '2023-11-28', 'Não informado', NULL),
(21, 10603, '1AAFWI', 'MEC-FNDE', 'Oferta de vagas em cursos de microempreendedor individual (MEI).', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação-Geral de Fomento aos Sistemas de Ensino de Educação, Profissional e Tecnológica', 'Curso Presencial', '2021-10-29', '2024-10-31', 401600.00, 'PROEX', 'SIMEC', '23347.008403.2021-14', 'https://suap.ifms.edu.br/processo_eletronico/processo/78633/', 0.00, '04-07-2024-16-34-07-SIMEC-ted-pt-10603.pdf	', '04-07-2024-16-34-07-TED_10603.pdf', 'Dejahyr Lopes Junior ', 'João Otavio Cenedezi Pimenta', 'PORTARIA Nº 1196, DE 4 DE NOVEMBRO DE 2021. ', '0000-00-00', 'Não informado', NULL),
(22, 10574, '1AAFOJ', 'MEC-SETEC', 'Implantação do Lab de Ref em energia fotovoltaica - Três Lagoas', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2021-09-30', '2023-12-31', 0.00, 'PROAD', 'SIMEC', '23347.009066.2021-82', 'https://suap.ifms.edu.br/processo_eletronico/processo/79254/', 0.00, '04-07-2024-16-49-40-SIMEC-ted-pt-10574.pdf	', '04-07-2024-16-49-40-TED_10574.pdf', 'Ricardo Carvalho Andrade', 'Marcos Sandro de Figueiredo Zacarias', 'PORTARIA Nº 1168 DE 26 DE OUTUBRO DE 2021', '2024-02-19', 'Não informado', NULL),
(23, 10487, '1AAFME', 'MEC-SETEC', 'Aquisição de equipamentos - Diversas Unidades', '-', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Equipamentos/Moveis', '2022-12-31', '2022-12-31', 522676.00, 'PROPI', 'SIMEC', '23347.010059.2021-23', 'https://suap.ifms.edu.br/processo_eletronico/processo/80244/', 443336.00, '04-07-2024-16-57-51-SIMEC-ted-pt-10487.pdf	', '04-07-2024-16-57-51-TED_10487.pdf', ' Ivilaine Pereira Delguingaro', 'Jean Jackson Martinez dos Santos', 'PORTARIA Nº 2 DE 26 DE NOVEMBRO DE 2021', '2023-05-26', 'Não informado', NULL),
(24, 10397, '1AAFMF', 'MEC-SETEC', 'Obra de construção do bloco de ensino do Campus Jardim ID 53791', 'Coordenação Geral de Planejamento e Gestão da Rede', 'Coordenação Geral de Planejamento e Gestão da Rede', 'Obra', '2022-12-31', '2022-12-31', 0.00, 'PRODI', 'SIMEC', '23347.009464.2021-07', 'https://suap.ifms.edu.br/processo_eletronico/processo/79649/', 0.00, '04-07-2024-17-06-42-SIMEC-ted-pt-10397.pdf	', '04-07-2024-17-06-42-TED_10397.pdf', 'Não informado', 'Não informado', 'Não informado', '2022-11-04', 'Não informado', NULL),
(25, 10226, '1AADUT', 'MEC-SETEC', 'ID 50393. Cobertura da Área de Convivência do Campus Ponta Porã.', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2020-12-31', '2021-12-31', 493646.02, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 493646.02, '05-07-2024-10-32-24-SIMEC-ted-pt-antigo-10226.pdf	', '05-07-2024-10-32-24-TED_10226.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-12-29', 'Não informado', NULL),
(26, 10225, '1AADUO', 'MEC-SETEC', 'ID 50392. Cobertura da Área de Convivência do Campus Aquidauana', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2020-12-31', '2022-06-29', 471660.48, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 471660.48, '05-07-2024-10-41-49-SIMEC-ted-pt-antigo-10225.pdf	', '05-07-2024-10-41-49-TED_10225.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2022-11-01', 'Não informado', NULL),
(27, 9940, '1AACVG', 'MEC-SETEC', 'Implantação de laboratórios IF Maker - Edital 35/2020', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Equipamentos/Moveis', '2020-12-09', '2022-12-31', 311329.46, 'PROPI', 'SIMEC', 'Não informado', 'Não informado', 195288.46, '05-07-2024-10-48-55-SIMEC-ted-pt-antigo-9940.pdf	', '05-07-2024-10-48-55-TED_9940.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2023-04-25', 'Não informado', NULL),
(28, 9503, '1AAAZC', 'MEC-SETEC', 'ID 25839. Obra remanescente do Bloco H - Campus Naviraí', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2020-07-07', '2024-12-31', 5060538.10, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 2846789.53, '05-07-2024-10-56-39-SIMEC-ted-pt-antigo-9503.pdf	', '05-07-2024-10-56-39-TED_9503.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '0000-00-00', 'Não informado', NULL),
(29, 9431, '1AAAYJ', 'MEC-SETEC', 'Edital 01/2020/CONIF - projeto Estação Higienizadora de mãos automatiz', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Pesquisa', '2020-07-06', '2021-06-30', 27780.00, 'PROPI', 'SIMEC', 'Não informado', 'Não informado', 0.00, '05-07-2024-11-01-55-SIMEC-ted-pt-antigo-9431.pdf	', '05-07-2024-11-01-55-TED_9431.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-10-19', 'Não informado', NULL),
(30, 9388, '1AAAQM', 'MEC-SETEC', 'ID 52802. Quadra Poliesportiva FNDE - Campus Corumbá', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2020-06-08', '2021-06-30', 0.00, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 0.00, '05-07-2024-11-09-03-SIMEC-ted-pt-antigo-9388.pdf	', '05-07-2024-11-09-03-TED_9388.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-08-30', 'Não informado', NULL),
(31, 9387, '1AAAQN', 'MEC-SETEC', 'ID 52803. Reforma do Prédio da Reitoria - Etapa 01', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2020-06-08', '2022-06-25', 626262.59, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 0.00, '05-07-2024-11-13-19-SIMEC-ted-pt-antigo-9387.pdf	', '05-07-2024-11-13-19-TED_9387.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2022-11-04', 'Não informado', NULL),
(32, 9352, '1AAAGP', 'MEC-FNDE', 'Ofertar 1.000 vagas em cursos FIC na modalidade de EaD.', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação-Geral de Fomento aos Sistemas de Ensino de Educação, Profissional e Tecnológica', 'Curso EAD', '2020-05-07', '2020-12-31', 444188.40, 'PROEX', 'SIMEC', 'Não informado', 'Não informado', 444188.40, '05-07-2024-11-18-34-SIMEC-ted-pt-antigo-9352.pdf	', '05-07-2024-11-18-34-TED_9352.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-08-30', 'Não informado', NULL),
(33, 9267, '1AAAHQ', 'MEC-SETEC', 'Desenvolvimento de ações de enfrentamento ao Covid-19', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Extensão', '2020-05-08', '2021-06-30', 249772.23, 'PROEX', 'SIMEC', 'Não informado', 'Não informado', 249772.23, '05-07-2024-11-24-47-SIMEC-ted-pt-antigo-9267.pdf	', '05-07-2024-11-24-47-TED_9267.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2024-04-04', 'Não informado', NULL),
(34, 9061, '699261', 'MEC-SETEC', 'Cobertura de Área de Convivência - Campus Dourados', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2019-12-27', '2023-06-25', 567852.96, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 430879.72, '05-07-2024-12-11-33-SIMEC-ted-pt-antigo-9061.pdf	', '05-07-2024-12-11-33-TED_9061.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2023-08-24', 'Não informado', NULL),
(35, 8769, '698570', 'MEC-SETEC', 'OF.CIRC 62/2019 - Esp. Téc. em En. Solar FV - Campus Três Lagoas', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2021-12-31', '2021-12-30', 96658.27, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 89963.95, '05-07-2024-12-20-50-SIMEC-ted-pt-antigo-8769.pdf	', '05-07-2024-12-20-50-TED_8769.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-09-16', 'Não informado', NULL),
(36, 8719, '698592', 'MEC-SETEC', 'Aquisição de usinas geradoras de energia fotovoltaica', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2019-11-22', '2023-12-31', 2079816.00, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 2079816.00, '05-07-2024-12-26-30-SIMEC-ted-pt-antigo-8719.pdf	', '05-07-2024-12-26-30-TED_8719.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2024-05-03', 'Não informado', NULL),
(37, 8502, '698661', 'MEC-SETEC', 'ID 52479. Drenagem e saneamento de área do Campus Campo Grande.', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2019-11-26', '2021-12-27', 552187.03, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 438032.32, '05-07-2024-12-33-10-SIMEC-ted-pt-antigo-8502.pdf	', '05-07-2024-12-33-10-TED_8502.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-12-30', 'Não informado', NULL),
(38, 8102, '696639', 'MEC-SETEC', 'Aquisição de equipamentos e condicionadores de ar - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-12-20', '2021-02-28', 306526.32, 'PROAD', 'SIMEC', 'Não informado', 'Não informado', 261044.02, '05-07-2024-12-38-34-SIMEC-ted-pt-antigo-8102.pdf	', '05-07-2024-12-38-34-TED_8102.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-09-23', 'Não informado', NULL),
(39, 7990, '696067', 'MEC-SETEC', 'Aquisição de equipamentos e maquinários - Campus Naviraí', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-11-14', '2020-06-30', 160563.42, 'Campus Naviraí', 'SIMEC', 'Não informado', 'Não informado', 160543.42, '05-07-2024-14-08-04-SIMEC-ted-pt-antigo-7990.pdf	', '05-07-2024-14-08-04-TED_7990.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-08-24', 'Não informado', NULL),
(40, 7989, '696068', 'MEC-SETEC', 'Aquisição de expansão para storage - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'TIC', '2018-11-14', '2019-06-30', 172054.00, 'DIRTI', 'SIMEC', 'Não informado', 'Não informado', 172054.00, '05-07-2024-14-20-53-SIMEC-ted-pt-antigo-7989.pdf	', '05-07-2024-14-20-53-TED_7989.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-08-13', 'Não informado', NULL),
(41, 7988, '696187', 'MEC-SETEC', 'Projeto para construção de impressora 3D - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-11-23', '2019-12-31', 255000.00, 'PROPI', 'SIMEC', 'Não informado', 'Não informado', 250000.00, '05-07-2024-14-24-24-SIMEC-ted-pt-antigo-7988.pdf	', '05-07-2024-14-24-24-TED_7988.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2023-04-05', 'Não informado', NULL),
(42, 7987, '696069', 'MEC-SETEC', 'Aquisição de equipamento para laboratório de mecânica - Campo Grande', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-11-14', '2019-06-30', 214000.00, 'Campus Campo Grande', 'SIMEC', 'Não informado', 'Não informado', 214000.00, '05-07-2024-14-45-26-SIMEC-ted-pt-antigo-7987.pdf	', '05-07-2024-14-45-26-TED_7987.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-09-20', 'Não informado', NULL),
(43, 7986, '696070', 'MEC-SETEC', 'Mobiliário p/ laboratórios, refeitório e setores adm. - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-11-14', '2021-02-28', 346408.52, 'PROAD', 'SIMEC', 'Não informado', 'Não informado', 0.00, '05-07-2024-14-50-24-SIMEC-ted-pt-antigo-7986.pdf	', '05-07-2024-14-50-24-TED_7986.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-09-08', 'Não informado', NULL),
(44, 7985, '696071', 'MEC-SETEC', 'Aquis. de equipamentos para laboratório de metalurgia - Campus Corumbá', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-11-14', '2019-12-31', 475685.83, 'Campus Corumbá', 'SIMEC', 'Não informado', 'Não informado', 475685.83, '05-07-2024-15-00-17-SIMEC-ted-pt-antigo-7985.pdf	', '05-07-2024-15-00-17-TED_7985.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-06-08', 'Não informado', NULL),
(45, 7984, '696072', 'MEC-SETEC', 'Aquisição de switches - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'TIC', '2018-11-14', '2019-06-30', 490280.00, 'DIRTI', 'SIMEC', 'Não informado', 'Não informado', 490280.00, '25-07-2024-15-08-22-SIMEC-ted-pt-antigo-7984.pdf	', '25-07-2024-15-08-22-TED_7984_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2018-08-13', 'Não informado', NULL),
(46, 7983, '696073', 'MEC-SETEC', 'Aquisição de usinas solares fotovoltaicas - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Equipamentos/Moveis', '2018-11-14', '2021-02-28', 1980098.68, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 1900894.77, '25-07-2024-15-15-26-SIMEC-ted-pt-antigo-7984.pdf	', '25-07-2024-15-15-26-TED_7984_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2022-12-06', 'Não informado', NULL),
(47, 7982, '696074', 'MEC-SETEC', 'Aquisição de computadores - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'TIC', '2018-11-14', '2019-09-30', 2409000.00, 'DIRTI', 'SIMEC', 'Não informado', 'Não informado', 2408999.87, '25-07-2024-15-20-27-SIMEC-ted-pt-antigo-7982.pdf	', '25-07-2024-15-20-27-TED_7982_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-08-13', 'Não informado', NULL),
(48, 7981, '696075', 'MEC-SETEC', 'Aquisição de 2 salas modulares - Campus Dourados', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2018-11-14', '2020-12-31', 951799.60, 'Campus Dourados', 'SIMEC', 'Não informado', 'Não informado', 951799.60, '25-07-2024-15-28-29-SIMEC-ted-pt-antigo-7981.pdf	', '25-07-2024-15-28-29-TED_7981_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-07-06', 'Não informado', NULL),
(49, 7980, '696076', 'MEC-SETEC', 'Aquisição de 3 salas modulares - Campus Campo Grande', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2018-11-14', '2020-12-31', 713849.70, 'Campus Campo Grande', 'SIMEC', 'Não informado', 'Não informado', 713849.70, '25-07-2024-15-38-20-SIMEC-ted-pt-antigo-7980.pdf	', '25-07-2024-15-38-20-TED_7980_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-08-09', 'Não informado', NULL),
(50, 7979, '696077', 'MEC-SETEC', 'Aquisição de 10 salas modulares - Diversos Campi', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-11-14', '2020-12-31', 2379499.00, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 2379499.00, '25-07-2024-15-43-37-SIMEC-ted-pt-antigo-7979.pdf	', '25-07-2024-15-43-37-TED_7979_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-08-16', 'Não informado', NULL),
(51, 7815, '695953', 'MEC-SETEC', 'Equip informática, química, física, biologia e acervo Campus Dourados', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-11-09', '2021-02-28', 502572.85, 'PROAD', 'SIMEC', 'Não informado', 'Não informado', 476097.37, '25-07-2024-15-48-59-SIMEC-ted-pt-antigo-7815.pdf	', '25-07-2024-15-48-59-TED_7815_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-09-08', 'Não informado', NULL),
(52, 7814, '695954', 'MEC-SETEC', 'ID 50386. Cobertura da área de convivência Campus Dourados', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2018-11-09', '2019-12-31', 0.00, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 0.00, '25-07-2024-15-55-54-SIMEC-ted-pt-antigo-7814.pdf	', '25-07-2024-15-55-54-TED_7814_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-07-30', 'Não informado', NULL),
(53, 7813, '696124', 'MEC-SETEC', 'ID 50382. Cobertura da quadra poliesportiva do Campus Dourados.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2018-11-16', '2019-12-31', 985958.05, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 982307.17, '25-07-2024-16-01-40-SIMEC-ted-pt-antigo-7813.pdf	', '25-07-2024-16-01-40-TED_7813_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-06-30', 'Não informado', NULL),
(54, 7536, '696095', 'MEC-SETEC', 'Aquisição de 1 sala modular - Campus Jardim', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2018-11-14', '2020-12-31', 237949.90, 'Campus Jardim', 'SIMEC', 'Não informado', 'Não informado', 237949.90, '25-07-2024-16-07-17-SIMEC-ted-pt-antigo-7536.pdf	', '25-07-2024-16-07-17-TED_7536_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-08-09', 'Não informado', NULL),
(55, 7535, '696126', 'MEC-SETEC', 'ID 50378. Cobertura da quadra poliesportiva - Campus Aquidauana', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2018-11-16', '2020-05-31', 916317.54, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 912685.54, '25-07-2024-16-22-24-SIMEC-ted-pt-antigo-7535.pdf	', '25-07-2024-16-22-24-TED_7535_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-08-09', 'Não informado', NULL),
(56, 7534, '696358', 'MEC-SETEC', 'Construção de cobertura para o maquinário agrícola - Campus Ponta Porã', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2018-12-04', '2020-06-30', 507539.98, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 507539.98, '25-07-2024-16-27-51-SIMEC-ted-pt-antigo-7534.pdf	', '25-07-2024-16-27-51-TED_7534_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-07-09', 'Não informado', NULL),
(57, 7533, '696359', 'MEC-SETEC', 'ID 50379. Adequação de Casas para Laboratórios Campus Nova Andradina.', 'Comprovado no SIAFI.', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2018-12-04', '2021-12-31', 1411839.33, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 1265526.61, '25-07-2024-16-33-40-SIMEC-ted-pt-antigo-7533.pdf	', '25-07-2024-16-33-40-TED_7533_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2022-04-13', 'Não informado', NULL),
(58, 7086, '694325', 'MEC-SETEC', 'Estruturação e Consolidação dos espaços IF-Makers no IFMS', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Pesquisa', '2018-07-10', '2019-12-31', 239293.11, 'PROPI', 'SIMEC', 'Não informado', 'Não informado', 239293.11, '25-07-2024-16-39-23-SIMEC-ted-pt-antigo-7086.pdf	', '25-07-2024-16-39-23-TED_7086_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-09-23', 'Não informado', NULL),
(59, 6715, 'Não informado', 'MEC-FNDE', 'Cursos Técnicos concomitantes e subsequente na modalidade a distância.', 'Arquivado', 'Coordenação Geral de Fortalecimento dos Sistemas Públicos de Educação Profissional e Tecnológica', 'Curso EAD', '2019-12-30', '2019-12-31', 0.00, 'CREAD', 'SIMEC', 'Não informado', 'Não informado', 0.00, '25-07-2024-16-48-56-SIMEC-ted-pt-antigo-6715.pdf	', '25-07-2024-16-48-56-TED_6715_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '0000-00-00', 'Não informado', NULL),
(60, 6708, '691521', 'MEC-SETEC', 'Aquisição e montagem de salas de aula e laboratórios Modulares.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2017-12-01', '2019-09-30', 611000.00, 'PROAD', 'SIMEC', 'Não informado', 'Não informado', 611000.00, '25-07-2024-17-01-04-SIMEC-ted-pt-antigo-6708.pdf	', '25-07-2024-17-01-04-TED_6708_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-09-20', 'Não informado', NULL),
(61, 6585, 'Não informado', 'MEC-FNDE', 'Pactuação de vagas no âmbito do Pronatec/Bolsa Formação 2017', 'Arquivado', 'Coordenação Geral de Fortalecimento dos Sistemas Públicos de Educação Profissional e Tecnológica', 'Curso EAD', '2019-12-30', '2019-12-31', 0.00, 'CREAD', 'SIMEC', 'Não informado', 'Não informado', 0.00, '25-07-2024-17-05-53-SIMEC-ted-pt-antigo-6585.pdf	', '25-07-2024-17-05-53-TED_6585_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2017-11-14', 'Não informado', NULL),
(62, 6255, '690846', 'MEC-SETEC', 'Obra de cobertura da quadra poliesportiva do Campus Aquidauana.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2017-10-17', '2018-03-31', 0.00, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 0.00, '25-07-2024-17-10-40-SIMEC-ted-pt-antigo-6255.pdf	', '25-07-2024-17-10-40-TED_6255_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2018-11-30', 'Não informado', NULL),
(63, 6166, '690197', 'MEC-FNDE', 'Pactuação de vagas no âmbito do Pronatec/Bolsa Formação/MedioTec 2017', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação Geral de Fortalecimento dos Sistemas Públicos de Educação Profissional e Tecnológica', 'Curso EAD', '2017-08-10', '2019-07-31', 0.00, 'CREAD', 'SIMEC', 'Não informado', 'Não informado', 0.00, '25-07-2024-17-15-53-SIMEC-ted-pt-antigo-6166.pdf	', '25-07-2024-17-15-53-TED_6166_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-09-28', 'Não informado', NULL),
(64, 5770, '689898', 'MEC-SETEC', 'Cobertura da área de convivência entre blocos do Campus Campo Grande.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2017-07-12', '2018-12-01', 412670.73, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 412670.73, '26-07-2024-09-22-42-SIMEC-ted-pt-antigo-5770.pdf	', '26-07-2024-09-22-42-TED_5770_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-07-30', 'Não informado', NULL),
(65, 5769, '689899', 'MEC-SETEC', 'Obra de cobertura da quadra poliesportiva do Campus Coxim.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2017-07-12', '2020-12-31', 628538.28, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 628538.28, '26-07-2024-09-27-34-SIMEC-ted-pt-antigo-5769.pdf	', '26-07-2024-09-27-34-TED_5769_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2022-12-07', 'Não informado', NULL),
(66, 5768, '689796', 'MEC-SETEC', 'Obra de cobertura da quadra poliesportiva do Campus Campo Grande', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2017-07-04', '2020-08-31', 628538.28, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 24958.08, '26-07-2024-09-35-36-SIMEC-ted-pt-antigo-5768.pdf	', '26-07-2024-09-35-36-TED_5768_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2021-08-24', 'Não informado', NULL),
(67, 5767, '689344', 'MEC-SETEC', 'Participação da Rede Federal na Intel ISEF 2017 - 68 Intel Internation', 'Comprovado no SIAFI.', 'Coordenação Geral de Planejamento e Gestão da Rede', 'Extensão', '2017-05-10', '2017-07-31', 46392.72, 'PROEX', 'SIMEC', 'Não informado', 'Não informado', 46392.72, '26-07-2024-09-40-30-SIMEC-ted-pt-antigo-5767.pdf	', '26-07-2024-09-40-30-TED_5767_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2017-07-12', 'Não informado', NULL),
(68, 4764, '687545', 'MEC-SETEC', 'Aquisições de materiais permanentes para os novos campi de JD, NV e DR', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2016-10-18', '2017-06-30', 625889.00, 'PROAD', 'SIMEC', 'Não informado', 'Não informado', 625889.00, '26-07-2024-09-50-16-SIMEC-ted-pt-antigo-4764.pdf	', '26-07-2024-09-50-16-TED_4764_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-06-17', 'Não informado', NULL),
(69, 4558, '687147', 'MEC-SETEC', 'Projeto para Olimpiada do Conhecimento 2016 - Desafio Eng. Agric. Pec.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Extensão', '2016-08-15', '2016-10-31', 0.00, 'PROEX', 'SIMEC', 'Não informado', 'Não informado', 0.00, '26-07-2024-10-17-00-SIMEC-ted-pt-antigo-4558.pdf	', '26-07-2024-10-17-00-TED_4558_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2018-11-29', 'Não informado', NULL),
(70, 4362, '686779', 'MEC-SETEC', 'Recursos Orçamentários Custeio p/UGs não contempladas na LOA / Jardim', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Equipamentos/Moveis', '2016-06-22', '2017-05-31', 296479.06, 'PROAD', 'SIMEC', 'Não informado', 'Não informado', 296479.06, '26-07-2024-10-22-02-SIMEC-ted-pt-antigo-4362.pdf	', '26-07-2024-10-22-02-TED_4362_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-06-17', 'Não informado', NULL),
(71, 4176, '686538', 'MEC-SETEC', 'Plano de pactuação de metas e investimentos - Obra Conclusão Naviraí', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2016-05-13', '2017-05-09', 0.00, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 0.00, '26-07-2024-10-26-55-SIMEC-ted-pt-antigo-4176.pdf	', '26-07-2024-10-26-55-TED_4176_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2018-12-20', 'Não informado', NULL),
(72, 4167, '686527', 'MEC-SETEC', 'Plano de pactuação de metas e investimentos - Obra Construção Dourados', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2016-05-13', '2017-03-31', 105021.96, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 100420.56, '26-07-2024-10-33-13-SIMEC-ted-pt-antigo-4167.pdf	', '26-07-2024-10-33-13-TED_4167_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-07-31', 'Não informado', NULL),
(73, 4166, '686530', 'MEC-SETEC', 'Plano de pactuação de metas e investimentos - Obra Construção Jardim.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2016-05-13', '2017-03-31', 46855.32, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 46855.32, '26-07-2024-10-39-11-SIMEC-ted-pt-antigo-4166.pdf	', '26-07-2024-10-39-11-TED_4166_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2017-07-12', 'Não informado', NULL),
(74, 4157, '686532', 'MEC-SETEC', 'Plano de pactuação de metas e investimentos - Obra Conclusão B e D_CG.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2016-05-13', '2017-03-01', 172592.76, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 172592.76, '26-07-2024-10-43-51-SIMEC-ted-pt-antigo-4157.pdf	', '26-07-2024-10-43-51-TED_4157_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-07-30', 'Não informado', NULL),
(75, 4148, '686534', 'MEC-SETEC', 'Plano de pactuação de metas e investimentos - Obra Conclusão Corumbá.', 'Comprovado no SIAFI.', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2016-05-13', '2018-07-31', 6110963.04, 'PRODI', 'SIMEC', 'Não informado', 'Não informado', 6110963.04, '26-07-2024-11-14-03-SIMEC-ted-pt-antigo-4148.pdf	', '26-07-2024-11-14-03-TED_4148_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-07-30', 'Não informado', NULL),
(76, 3838, '686438', 'MEC-SETEC', 'Recursos Orçamentários Custeio p/UGs não contempladas na LOA / Naviraí', 'Comprovado no SIAFI.', 'Coordenação Geral de Planejamento e Gestão da Rede', 'Equipamentos/Moveis', '2016-05-11', '2017-05-31', 470475.61, 'PROAD', 'SIMEC', 'Não informado', 'Não informado', 470259.61, '26-07-2024-11-19-12-SIMEC-ted-pt-antigo-3838.pdf	', '26-07-2024-11-19-12-TED_3838_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2019-06-17', 'Não informado', NULL),
(77, 3524, '684808', 'MEC-FNDE', 'PRONATEC BOLSA-FORMAÇÃO 2015.2 - IFMS - FIC PRESENCIAL', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação Geral de Desenvolvimento e Monitoramento de Programas', 'Curso EAD', '2015-10-22', '2016-10-22', 693692.13, 'PROEX', 'SIMEC', 'Não informado', 'Não informado', 314000.00, '26-07-2024-11-26-05-SIMEC-ted-pt-antigo-3524.pdf	', '26-07-2024-11-26-05-TERMO_3524_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '0000-00-00', 'Não informado', NULL),
(78, 3301, '684345', 'MEC-FNDE', '2015-Rede e-Tec Brasil – Oferta de Cursos de idiomas na modalidade EaD', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação Geral de Fortalecimento dos Sistemas Públicos de Educação Profissional e Tecnológica', 'Curso EAD', '2015-09-03', '2016-01-03', 10250.00, 'PROEX', 'SIMEC', 'Não informado', 'Não informado', 0.00, '26-07-2024-11-32-09-SIMEC-ted-pt-antigo-3301.pdf	', '26-07-2024-11-32-09-TED_3301_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2016-05-18', 'Não informado', NULL),
(79, 3277, '684323', 'MEC-FNDE', 'Rede e-Tec Brasil – Oferta de Cursos Técnicos na modalidade EaD', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação Geral de Fortalecimento dos Sistemas Públicos de Educação Profissional e Tecnológica', 'Curso EAD', '2015-09-03', '2016-01-03', 6102.45, 'CREAD', 'SIMEC', 'Não informado', 'Não informado', 1352.45, '26-07-2024-11-54-06-SIMEC-ted-pt-antigo-3277.pdf	', '26-07-2024-11-54-06-TED_3277_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2016-05-23', 'Não informado', NULL),
(80, 2404, '683096', 'MEC-FNDE', 'Termo de Cooperação referente os cursos iniciados em 2014.2', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação Geral de Desenvolvimento e Monitoramento de Programas', 'Curso EAD', '2015-03-17', '2016-03-17', 674430.01, 'CREAD', 'SIMEC', 'Não informado', 'Não informado', 674430.01, '26-07-2024-12-13-27-SIMEC-ted-pt-antigo-2404.pdf	', '26-07-2024-12-13-27-TED_2404_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2016-04-14', 'Não informado', NULL),
(81, 2074, '681533', 'MEC-FNDE', 'Rede e-Tec Brasil – Oferta de Cursos de idiomas na modalidade EaD', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação Geral de Fortalecimento dos Sistemas Públicos de Educação Profissional e Tecnológica', 'Curso EAD', '2014-10-07', '2015-03-07', 12437.20, 'CREAD', 'SIMEC', 'Não informado', 'Não informado', 6135.22, '26-07-2024-12-17-48-SIMEC-ted-pt-antigo-2074.pdf	', '26-07-2024-12-17-48-TED_2074_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2015-12-02', 'Não informado', NULL),
(82, 1694, '681532', 'MEC-FNDE', 'Rede e-Tec Brasil – Oferta de Cursos Técnicos na modalidade EaD', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação Geral de Fortalecimento dos Sistemas Públicos de Educação Profissional e Tecnológica', 'Curso EAD', '2014-10-07', '2015-04-07', 202030.83, 'CREAD', 'SIMEC', 'Não informado', 'Não informado', 171959.85, '26-07-2024-12-22-16-SIMEC-ted-pt-antigo-1694.pdf	', '26-07-2024-12-22-16-TED_1694_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2015-12-02', 'Não informado', NULL),
(83, 1197, '678075', 'MEC-FNDE', 'PROJETO BÁSICO – PRONATEC/BOLSA-FORMAÇÃO', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação Geral de Desenvolvimento e Monitoramento de Programas', 'Curso EAD', '2014-02-07', '2015-02-07', 2250617.88, 'CREAD', 'SIMEC', 'Não informado', 'Não informado', 2090769.59, '26-07-2024-12-27-00-SIMEC-ted-pt-antigo-1197.pdf	', '26-07-2024-12-27-00-TED_1197_ASSINADO.pdf', 'Não era exigido na época', 'Não era exigido na época', 'Não era exigido na época', '2015-02-13', 'Não informado', NULL),
(84, 14325, '1AAVCO', 'MEC-FNDE', 'Ofertas de vagas Mulheres Mil - Ciclo 3/2024', 'Termo em Execução', 'Coordenação Geral de Planejamento e Gestão da Rede', 'Curso Presencial', '2024-12-06', '2026-06-01', 320000.00, 'PROEX', 'SIMEC', '23347.012419.2024-74', 'https://suap.ifms.edu.br/processo_eletronico/processo/124277/', 0.00, '30-04-2025-11-58-09-SIMEC-ted-pt-14325.pdf	', '30-04-2025-11-58-09-TED_14325.pdf', 'Marcio Norimatsu', 'Nayara Santos Rodrigues', 'PORTARIA Nº 45, DE 16 DE JANEIRO DE 2025', '0000-00-00', 'Não informado', NULL),
(85, 14735, '1AAUPI', 'MEC-SETEC', 'Apoio a 4ª Semana Nacional da Educação Profissional e Tecnológica', 'Comprovado no SIAFI.', 'Coordenação Geral de Planejamento e Gestão da Rede', 'Pesquisa', '2024-11-12', '2025-01-31', 31025.00, 'PROPI', 'SIMEC', '23347.011200.2024-58', 'https://suap.ifms.edu.br/processo_eletronico/processo/123058/', 27995.90, '30-04-2025-12-06-56-SIMEC-ted-pt-14735.pdf	', '30-04-2025-12-06-56-TED_14735.pdf', 'Edvanio Chagas', 'Flavio Renato Matsubara', 'PORTARIA Nº 1427 DE 19 DE NOVEMBRO DE 2024', '2025-04-29', 'https://drive.google.com/drive/folders/1BurBWnaVGHl8bxzHqAEBN0dRKZV3SZR8?usp=drive_link', NULL),
(86, 15137, '1AAVGZ', 'MEC-SETEC', 'Pintura e melhoria da infraestrutura do Campus Aquidauana', 'Relatório de cumprimento do objeto em análise pela Coordenação', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2024-12-16', '2025-12-31', 275000.00, 'Campus Aquidauana', 'SIMEC', '23347.012433.2024-78', 'https://suap.ifms.edu.br/processo_eletronico/processo/124291/', 0.00, '30-04-2025-12-16-24-PT_TED_15137.pdf	', '30-04-2025-12-16-24-TED_15137.pdf', 'Franklin Puker de Sousa', 'Darlan de Souza Marquezola', 'PORTARIA Nº 55, DE 21 DE JANEIRO DE 2025', '0000-00-00', 'Não informado', NULL),
(87, 15138, '1AAVTA', 'MEC-SETEC', 'Projeto e-Sports no IFMS', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Extensão', '2024-12-26', '2025-12-31', 275200.00, 'PROEX', 'SIMEC', '23347.000574.2025-29', 'https://suap.ifms.edu.br/processo_eletronico/processo/125203/', 0.00, '30-04-2025-12-19-47-PT_TED_15138.pdf	', '30-04-2025-12-19-47-TED_15138.pdf', 'Amanda Caroline Cipriano Lopes', 'Michele Nakazato', 'PORTARIA Nº 328 DE 27 DE MARÇO DE 2025', '0000-00-00', 'Não informado', NULL),
(88, 15139, '1AAVJG', 'MEC-SETEC', 'Projeto \\\"Olhos que Inspiram\\\":', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Extensão', '2024-12-18', '2025-12-31', 1050000.00, 'PROEX', 'SIMEC', '23347.012583.2024-81', 'https://suap.ifms.edu.br/processo_eletronico/processo/124441/', 0.00, '30-04-2025-12-23-34-PT_TED_15139.pdf	', '30-04-2025-12-23-34-TED_15139.pdf', 'Jerilly Paula Souto Souza', 'Lenir Aparecida dos Santos', 'PORTARIA Nº 44, DE 16 DE JANEIRO DE 2025', '0000-00-00', 'Não informado', NULL);
INSERT INTO `teds` (`id`, `numero_termo`, `numero_siafi`, `concedente`, `titulo_objeto_despesa`, `situacao_documento`, `coordenacao`, `tipo_aplicacao`, `vigencia_inicial`, `vigencia_final`, `valor_firmado`, `executante_ifms`, `plataforma`, `processo_suap`, `link_processo_suap`, `valor_executado`, `plano_trabalho_aprovado`, `termo_aprovado`, `fiscal_ted`, `fiscal_ted_suplente`, `portaria_fiscal`, `data_rco`, `link_drive_rco`, `data_atualizacao`) VALUES
(89, 15143, '1AAVJF', 'MEC-SETEC', 'Projeto \\\"IFMS Presente', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Extensão', '2024-12-18', '2025-12-31', 326350.00, 'PROEX', 'SIMEC', '23347.012578.2024-79', 'https://suap.ifms.edu.br/processo_eletronico/processo/124436/', 0.00, '30-04-2025-12-26-40-PT_TED_15143.pdf	', '30-04-2025-12-26-40-TED_15143.pdf', 'Berinaldo Bueno', 'Lenir Aparecida dos Santos', 'PORTARIA Nº 42, DE 16 DE JANEIRO DE 2025', '0000-00-00', 'Não informado', NULL),
(90, 15144, '1AAVJE', 'MEC-SETEC', 'Concurso público para provimento de cargos efetivos do IFMS', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Treinamento/Capacitação', '2024-12-18', '2025-12-31', 794314.00, 'PROAD', 'SIMEC', '23347.012576.2024-80', 'https://suap.ifms.edu.br/processo_eletronico/processo/124434/', 0.00, '30-04-2025-12-30-27-PT_TED_15144.pdf	', '30-04-2025-12-30-27-TED_15144.pdf', 'Não informado', 'Não informado', 'Não informado', '0000-00-00', 'Não informado', NULL),
(91, 15145, '1AAVWD', 'MEC-SETEC', 'Aquisição de veículos institucionais', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Equipamentos/Moveis', '2024-12-27', '2025-12-31', 2179336.00, 'PROAD', 'SIMEC', '23347.000576.2025-18', 'https://suap.ifms.edu.br/processo_eletronico/processo/125205/', 0.00, '30-04-2025-13-45-41-PT_TED_15145.pdf	', '30-04-2025-13-45-41-ted_15145.pdf', 'Felipe de Freitas Pires', 'Claudio de Lima Fontoura Junior', 'PORTARIA Nº 62, DE 24 DE JANEIRO DE 2025', '0000-00-00', 'Não informado', NULL),
(92, 15360, '1AAWWB', 'MEC-SETEC', 'Construção Restaurante Estudantil Campus Campo Grande', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2025-03-12', '2026-05-27', 2400707.39, 'PRODI', 'SIMEC', '23347.004589.2025-66', 'https://suap.ifms.edu.br/processo_eletronico/processo/129210/', 0.00, '30-04-2025-13-49-31-SIMEC-ted-pt-15360.pdf	', '30-04-2025-13-49-31-15360_TED.pdf', 'Não informado', 'Não informado', 'Não informado', '0000-00-00', 'Não informado', NULL),
(93, 15617, '1AAXGU', 'MEC-SETEC', 'Construção de restaurante estudantil Campus Ponta Porã', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2025-04-28', '2026-05-31', 2225313.93, 'PRODI', 'SIMEC', '23347.007644.2025-70', 'https://suap.ifms.edu.br/processo_eletronico/processo/132262/', 0.00, '30-04-2025-13-54-29-SIMEC-ted-pt-15617.pdf	', '30-04-2025-13-54-29-15617_TED.pdf', 'Izidro dos Santos de Lima Junior', 'Fernando Silveira Alves', 'PORTARIA Nº 718 DE 16 DE JULHO DE 2025\r\n\r\n', '0000-00-00', 'Não informado', NULL),
(94, 15575, '1AAXJF', 'MEC-SETEC', 'Apoio para realização da 49ª Reditec', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Extensão', '2025-05-13', '2026-05-31', 2280000.00, 'PRODI', 'SIMEC', '23347.005617.2025-62', 'https://suap.ifms.edu.br/processo_eletronico/processo/130238/', 0.00, '30-06-2025-11-38-02-SIMEC-ted-pt-15575.pdf	', '30-06-2025-11-38-02-termo_descentralizado_15575.pdf', 'Anderson Martins Correa', 'Lenir Aparecida dos Santos', 'PORTARIA Nº 516 DE 16 DE MAIO DE 2025', '0000-00-00', 'Não informado', NULL),
(95, 15821, '1AAYOY', 'MEC-SETEC', 'Construção de restaurante estudantil Campus Aquidauana', 'Termo em Execução', 'Coordenação-Geral de Planejamento e Gestão da Rede Federal de Educação Profissional, Científica e Tecnológica', 'Obra', '2025-07-15', '2026-07-10', 2023477.43, 'PRODI', 'SIMEC', '23347.007818.2025-02', 'https://suap.ifms.edu.br/processo_eletronico/processo/132436/', 0.00, '25-07-2025-09-29-59-SIMEC-ted-pt-15821.pdf	', '25-07-2025-09-29-59-Termo-de-Execução-Descentralizado-15821.pdf', 'Andrea Marques Rosa', 'Fernando Silveira Alves', 'PORTARIA Nº 753, DE 24 DE JULHO DE 2025', '0000-00-00', 'Não informado', NULL),
(96, 15822, '1AAYMV', 'MEC-SETEC', 'Construção de restaurante estudantil Campus Corumbá', 'Termo em Execução', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2025-07-10', '2026-06-30', 2193515.82, 'PRODI', 'SIMEC', '23347.007647.2025-11', 'https://suap.ifms.edu.br/processo_eletronico/processo/132265/', 0.00, '25-07-2025-09-46-22-Plano-de-Trabalho-Termo-de-Execução-Descentralizada-nº-15822.pdf	', '25-07-2025-09-46-22-Termo-de-Execução-Descentralizada-nº-15822.pdf', 'Renilce Miranda Cebalho Barbosa', 'Fernando Silveira Alves', 'Portaria - Reitoria 720/2025 - PORTA/RT-GABIN/RT/IFMS', '0000-00-00', 'Não informado', NULL),
(97, 15824, '1AAYMU', 'MEC-SETEC', 'Construção de restaurante estudantil Campus Dourados', 'Termo em Execução', 'Coordenação Geral de Infraestrutura da Rede', 'Obra', '2025-07-10', '2026-07-30', 1903498.79, 'PRODI', 'SIMEC', '23347.007650.2025-27', 'https://suap.ifms.edu.br/processo_eletronico/processo/132268/', 0.00, '25-07-2025-09-50-17-Plano-de-Trabalho-Termo-de-Execução-Descentralizada-nº-15824.pdf	', '25-07-2025-09-50-17-Termo-de-Execução-Descentralizada-nº-15824.pdf', 'Ricardo Augusto Lins do Nascimento', 'Fernando Silveira Alves', 'PORTARIA Nº 717 DE 16 DE JULHO DE 2025', '0000-00-00', 'Não informado', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `teds_concedidos`
--

CREATE TABLE `teds_concedidos` (
  `id` int(11) NOT NULL,
  `numero_termo` varchar(50) NOT NULL COMMENT 'Número do TED',
  `numero_siafi` varchar(50) DEFAULT NULL COMMENT 'Número SIAFI',
  `proponente` varchar(255) NOT NULL COMMENT 'Unidade Gestora/Proponente',
  `titulo_objeto_despesa` text NOT NULL COMMENT 'Título Objeto da Despesa',
  `situacao_documento` varchar(100) NOT NULL COMMENT 'Situação do Documento',
  `coordenacao` varchar(255) DEFAULT NULL COMMENT 'Coordenação responsável',
  `tipo_aplicacao` varchar(100) DEFAULT NULL COMMENT 'Tipo de Aplicação',
  `plataforma` varchar(255) DEFAULT NULL COMMENT 'Plataforma',
  `vigencia_inicial` date DEFAULT NULL COMMENT 'Vigência Inicial',
  `vigencia_final` date DEFAULT NULL COMMENT 'Vigência Final',
  `valor_firmado` decimal(15,2) DEFAULT 0.00 COMMENT 'Valor Firmado',
  `valor_executado` decimal(15,2) DEFAULT 0.00 COMMENT 'Valor Executado',
  `processo_suap` varchar(50) DEFAULT NULL COMMENT 'Processo SUAP',
  `link_processo_suap` varchar(500) DEFAULT NULL COMMENT 'Link Processo SUAP',
  `data_rco` date DEFAULT NULL COMMENT 'Data RCO',
  `link_drive_rco` varchar(500) DEFAULT NULL COMMENT 'Link Drive Anexos RCO',
  `plano_trabalho_aprovado` varchar(255) DEFAULT NULL COMMENT 'Nome do arquivo do Plano de Trabalho Aprovado',
  `termo_aprovado` varchar(255) DEFAULT NULL COMMENT 'Nome do arquivo do TED Aprovado',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Data de criação do registro',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Data de última atualização'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela para armazenar TEDs Concedidos';

--
-- Extraindo dados da tabela `teds_concedidos`
--

INSERT INTO `teds_concedidos` (`id`, `numero_termo`, `numero_siafi`, `proponente`, `titulo_objeto_despesa`, `situacao_documento`, `coordenacao`, `tipo_aplicacao`, `plataforma`, `vigencia_inicial`, `vigencia_final`, `valor_firmado`, `valor_executado`, `processo_suap`, `link_processo_suap`, `data_rco`, `link_drive_rco`, `plano_trabalho_aprovado`, `termo_aprovado`, `created_at`, `updated_at`) VALUES
(1, 'TED001_UPLOAD', '', 'IFMS Campus Upload', 'Teste de upload', 'Aguardando aprovação pela Diretoria', 'Coordenação Upload', 'Pesquisa', NULL, '2024-01-01', '2024-12-31', 20000.00, 0.00, '', '', '0000-00-00', '', 'plano_1758295288_4135.pdf', 'termo_1758292691_5332.pdf', '2025-09-19 14:38:11', '2025-09-19 15:21:28');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tipo_aplicacao`
--

CREATE TABLE `tipo_aplicacao` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `tipo_aplicacao`
--

INSERT INTO `tipo_aplicacao` (`id`, `nome`, `ativo`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'Curso Presencial', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(2, 'Equipamentos/Moveis', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(3, 'Extensão', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(4, 'Pesquisa', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(5, 'Obra', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(6, 'TIC', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(7, 'Treinamento/Capacitação', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(9, 'aluguel', 1, '2025-09-26 18:56:57', '2025-09-26 18:56:57');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tipo_comunicacao`
--

CREATE TABLE `tipo_comunicacao` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `tipo_comunicacao`
--

INSERT INTO `tipo_comunicacao` (`id`, `nome`, `ativo`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'OFICIO-CIRCULAR', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(2, 'REGULAMENTO', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(3, 'COMUNICADO', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(4, 'PORTARIA', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(5, 'RESOLUCAO', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(6, 'DECRETO', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(7, 'LEI', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(8, 'INSTRUCAO-NORMATIVA', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(9, 'EDITAL', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(10, 'MANUAL', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(11, 'DIRETRIZ', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(12, 'ORIENTACAO', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tokens_recuperacao`
--

CREATE TABLE `tokens_recuperacao` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `expirado` tinyint(1) NOT NULL DEFAULT 0,
  `usado` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `unidades`
--

CREATE TABLE `unidades` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `unidades`
--

INSERT INTO `unidades` (`id`, `nome`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 'Aquidauana', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(2, 'Campo Grande', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(3, 'Corumbá', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(4, 'Coxim', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(5, 'Dourados', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(6, 'Jardim', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(7, 'Naviraí', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(8, 'Nova Andradina', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(9, 'Ponta Porã', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(10, 'Três Lagoas', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24'),
(11, 'Reitoria', 1, '2025-10-02 17:08:24', '2025-10-02 17:08:24');

-- --------------------------------------------------------

--
-- Estrutura da tabela `unidade_gestora`
--

CREATE TABLE `unidade_gestora` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `unidade_gestora`
--

INSERT INTO `unidade_gestora` (`id`, `nome`, `ativo`, `data_criacao`, `data_atualizacao`) VALUES
(1, 'MEC-SETEC', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(2, 'MEC-FNDE', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(3, 'MCOM', 1, '2025-09-25 17:36:51', '2025-09-26 18:13:49'),
(4, 'SUDECO', 1, '2025-09-25 17:36:51', '2025-09-25 17:36:51'),
(6, 'CAPES', 1, '2025-09-26 18:56:00', '2025-09-26 18:56:00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `nivel` enum('Administrador','Apoio TED','Apoio Comunicação','Apoio Conformidade') NOT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `primeiro_login` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `nivel`, `ativo`, `primeiro_login`, `created_at`, `updated_at`) VALUES
(29, 'Administrador', 'dircc@ifms.edu.br', '123', 'Administrador', 0, 1, '2025-10-03 17:59:20', '2025-10-03 18:00:18'),
(33, 'Administrador', 'admin@ifms.edu.br', '$2y$10$tidcJlhwhOdRnz0uJedk.OT4oL7Bv0gm559XAPTUjOaXBSmiCGzwq', 'Administrador', 1, 0, '2025-10-03 17:59:20', '2025-10-03 17:59:20'),
(37, 'Jaqueline da Silva Amazonas', 'jaqueline.amazonas@ifms.edu.br', '$2y$10$eNj0e6IF/vHgDqihWpFMjufkzTID9sl29.vIBNSmMz7sUFmt/j8e.', 'Apoio TED', 1, 0, '2025-10-03 18:10:50', '2025-10-03 18:12:26');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `com_oficial`
--
ALTER TABLE `com_oficial`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `configuracoes_smtp`
--
ALTER TABLE `configuracoes_smtp`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `coordenacao`
--
ALTER TABLE `coordenacao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `emitente`
--
ALTER TABLE `emitente`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `executante`
--
ALTER TABLE `executante`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `log_atualizacao_simec`
--
ALTER TABLE `log_atualizacao_simec`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `plataforma`
--
ALTER TABLE `plataforma`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `rco`
--
ALTER TABLE `rco`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ted_id` (`ted_id`),
  ADD KEY `idx_tipo` (`tipo`),
  ADD KEY `idx_status` (`status`);

--
-- Índices para tabela `rco_anexos`
--
ALTER TABLE `rco_anexos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_rco_id` (`rco_id`),
  ADD KEY `idx_ativo` (`ativo`);

--
-- Índices para tabela `registro_contabil`
--
ALTER TABLE `registro_contabil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unidade` (`unidade`);

--
-- Índices para tabela `registro_gestao`
--
ALTER TABLE `registro_gestao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unidade` (`unidade`);

--
-- Índices para tabela `situacao`
--
ALTER TABLE `situacao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `teds`
--
ALTER TABLE `teds`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `teds_concedidos`
--
ALTER TABLE `teds_concedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_numero_termo` (`numero_termo`),
  ADD KEY `idx_situacao` (`situacao_documento`),
  ADD KEY `idx_vigencia` (`vigencia_inicial`,`vigencia_final`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Índices para tabela `tipo_aplicacao`
--
ALTER TABLE `tipo_aplicacao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `tipo_comunicacao`
--
ALTER TABLE `tipo_comunicacao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `tokens_recuperacao`
--
ALTER TABLE `tokens_recuperacao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `token` (`token`),
  ADD KEY `email` (`email`);

--
-- Índices para tabela `unidades`
--
ALTER TABLE `unidades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `unidade_gestora`
--
ALTER TABLE `unidade_gestora`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_usuarios_email` (`email`),
  ADD KEY `idx_usuarios_nivel` (`nivel`),
  ADD KEY `idx_usuarios_ativo` (`ativo`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `com_oficial`
--
ALTER TABLE `com_oficial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=319;

--
-- AUTO_INCREMENT de tabela `configuracoes_smtp`
--
ALTER TABLE `configuracoes_smtp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `coordenacao`
--
ALTER TABLE `coordenacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `emitente`
--
ALTER TABLE `emitente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `executante`
--
ALTER TABLE `executante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `log_atualizacao_simec`
--
ALTER TABLE `log_atualizacao_simec`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `plataforma`
--
ALTER TABLE `plataforma`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `rco`
--
ALTER TABLE `rco`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `rco_anexos`
--
ALTER TABLE `rco_anexos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `registro_contabil`
--
ALTER TABLE `registro_contabil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `registro_gestao`
--
ALTER TABLE `registro_gestao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `situacao`
--
ALTER TABLE `situacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de tabela `teds`
--
ALTER TABLE `teds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT de tabela `teds_concedidos`
--
ALTER TABLE `teds_concedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `tipo_aplicacao`
--
ALTER TABLE `tipo_aplicacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `tipo_comunicacao`
--
ALTER TABLE `tipo_comunicacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `tokens_recuperacao`
--
ALTER TABLE `tokens_recuperacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `unidades`
--
ALTER TABLE `unidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `unidade_gestora`
--
ALTER TABLE `unidade_gestora`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `rco_anexos`
--
ALTER TABLE `rco_anexos`
  ADD CONSTRAINT `fk_rco_anexos_rco` FOREIGN KEY (`rco_id`) REFERENCES `rco` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `registro_contabil`
--
ALTER TABLE `registro_contabil`
  ADD CONSTRAINT `registro_contabil_ibfk_1` FOREIGN KEY (`unidade`) REFERENCES `unidades` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `registro_gestao`
--
ALTER TABLE `registro_gestao`
  ADD CONSTRAINT `registro_gestao_ibfk_1` FOREIGN KEY (`unidade`) REFERENCES `unidades` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tokens_recuperacao`
--
ALTER TABLE `tokens_recuperacao`
  ADD CONSTRAINT `tokens_recuperacao_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
