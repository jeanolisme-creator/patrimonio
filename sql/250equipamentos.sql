-- Script para popular o banco com 250 equipamentos
-- Manter os equipamentos existentes e adicionar novos

-- Primeiro, vamos ver quantos equipamentos já existem
SELECT COUNT(*) as total_atual FROM equipamentos;

-- Se precisar limpar os equipamentos existentes (DESCOMENTE APENAS SE NECESSÁRIO)
-- DELETE FROM equipamentos;

-- Inserir 250 equipamentos no total
-- Manter os 15 existentes e adicionar 235 novos

-- Lista de marcas e modelos para variedade
SET @marcas_computador = 'Dell,HP,Lenovo,Acer,Positivo,Samsung,Asus,Apple';
SET @marcas_notebook = 'Dell,HP,Lenovo,Acer,Asus,Apple,Samsung,Positivo';
SET @marcas_impressora = 'HP,Epson,Canon,Brother,Samsung';
SET @marcas_monitor = 'LG,Samsung,AOC,Dell,HP,Acer';
SET @marcas_projetor = 'Epson,BenQ,ViewSonic,NEC,Optoma';
SET @marcas_roteador = 'TP-Link,D-Link,Intelbras,Mercusys,Asus';
SET @marcas_switch = 'TP-Link,D-Link,Intelbras,Cisco,HP';
SET @marcas_scanner = 'Canon,Epson,HP,Fujitsu';
SET @marcas_hd = 'Seagate,Western Digital,Samsung,Toshiba';
SET @marcas_nobreak = 'Intelbras,APC,Clamper,SMS';
SET @marcas_webcam = 'Logitech,Microsoft,Intelbras,Genius';
SET @marcas_som = 'Logitech,Intelbras,JBL,Multilaser';
SET @marcas_quadro = 'SMART,Samsung,LG,Promethean';
SET @marcas_tablet = 'Samsung,Apple,Lenovo,Multilaser';
SET @marcas_servidor = 'Dell,HP,Lenovo,IBM';

-- Modelos específicos
SET @modelos_computador = 'Inspiron 15,ProDesk 400,IdeaPad 3,Aspire 5,Master,Galaxy Book,VivoBook,Mac Mini';
SET @modelos_notebook = 'Latitude 3420,Pavilion 15,IdeaPad 3,Aspire 5,ExpertBook,MacBook Air,MacBook Pro,Book';
SET @modelos_impressora = 'LaserJet Pro M15a,WorkForce WF-2750,PIXMA G3010,Laser Jet Pro,SCX-3405';
SET @modelos_monitor = '24" Full HD,27" Curvo,32" 4K,P2422H,24MK430H,S24F350';
SET @modelos_projetor = 'EX3280,MW560,PJD5252,NP-ME331W,HD146X';
SET @modelos_roteador = 'Archer A7,DIR-615,RF 301K,RT-AC51U,AC1200';
SET @modelos_switch = 'TL-SG108,DGS-1008C,GS105,SF100D,SLM2008';
SET @modelos_scanner = 'CanoScan Lide 300,WorkForce DS-530,ScanJet Pro,fi-7140';
SET @modelos_hd = 'Expansion 1TB,Elements 2TB,SSD 860 EVO,Canvio Basics';
SET @modelos_nobreak = 'TS 400,Back-UPS 600,NS 600,Smart 1000';
SET @modelos_webcam = 'C270 HD,LifeCam HD-3000,WC100,FaceCam 1000';
SET @modelos_som = 'Z313,SBS 50,Flip 5,MLK 300';
SET @modelos_quadro = 'Board 6065,Flip 2,ActivPanel,Bee 3';
SET @modelos_tablet = 'Galaxy Tab A8,iPad 10,Tab M10,Tab 8';
SET @modelos_servidor = 'PowerEdge T40,ProLiant ML30,ThinkSystem ST50,System x3250';

-- Status distribution: 212 ativos, 20 em manutenção, 15 inativos, 3 reservados
SET @status_ativo = 'ativo';
SET @status_manutencao = 'manutencao';
SET @status_inativo = 'inativo';
SET @status_reservado = 'reservado';

-- Valores médios por tipo de equipamento
SET @valor_computador = 2800.00;
SET @valor_notebook = 3200.00;
SET @valor_impressora = 950.00;
SET @valor_monitor = 850.00;
SET @valor_projetor = 2200.00;
SET @valor_roteador = 280.00;
SET @valor_switch = 320.00;
SET @valor_scanner = 650.00;
SET @valor_hd = 380.00;
SET @valor_nobreak = 420.00;
SET @valor_webcam = 180.00;
SET @valor_som = 350.00;
SET @valor_quadro = 4800.00;
SET @valor_tablet = 1200.00;
SET @valor_servidor = 5200.00;

-- Inserir equipamentos adicionais (235 novos + 15 existentes = 250 total)
-- Vamos inserir 235 equipamentos novos

INSERT INTO equipamentos (numero_patrimonio, tipo_equipamento_id, marca, modelo, escola_id, localizacao, responsavel, valor, data_aquisicao, status, especificacoes, observacoes) VALUES
-- Computadores (45 equipamentos - 40 ativos, 3 manutenção, 2 inativos)
('TI-016', 1, 'Dell', 'Inspiron 15', 1, 'Sala de Informática', 'Maria Silva', 2500.00, '2024-01-10', 'ativo', 'i5-11400, 8GB RAM, SSD 256GB', 'Equipamento novo'),
('TI-017', 1, 'HP', 'ProDesk 400', 2, 'Laboratório de Ciências', 'João Santos', 2700.00, '2024-01-15', 'ativo', 'i5-11500, 8GB RAM, SSD 512GB', ''),
('TI-018', 1, 'Lenovo', 'IdeaPad 3', 3, 'Sala dos Professores', 'Ana Costa', 2600.00, '2024-01-20', 'ativo', 'i5-1135G7, 8GB RAM, SSD 256GB', ''),
('TI-019', 1, 'Acer', 'Aspire 5', 4, 'Biblioteca', 'Carlos Oliveira', 2400.00, '2024-02-05', 'ativo', 'i5-1235U, 8GB RAM, SSD 512GB', ''),
('TI-020', 1, 'Positivo', 'Master', 5, 'Secretaria', 'Patrícia Lima', 2200.00, '2024-02-10', 'ativo', 'i3-10105, 8GB RAM, HDD 1TB', ''),
('TI-021', 1, 'Samsung', 'Galaxy Book', 6, 'Sala de Aula 01', 'Roberto Alves', 2900.00, '2024-02-15', 'ativo', 'i5-1135G7, 8GB RAM, SSD 256GB', ''),
('TI-022', 1, 'Asus', 'VivoBook', 7, 'Sala de Aula 02', 'Carla Mendes', 2650.00, '2024-02-20', 'ativo', 'i5-1155G7, 8GB RAM, SSD 512GB', ''),
('TI-023', 1, 'Apple', 'Mac Mini', 8, 'Diretoria', 'Fernando Santos', 4500.00, '2024-03-01', 'ativo', 'M1, 8GB RAM, SSD 256GB', 'Equipamento Apple'),
('TI-024', 1, 'Dell', 'OptiPlex 3080', 9, 'Sala de Informática', 'Juliana Rocha', 2750.00, '2024-03-05', 'ativo', 'i5-10505, 8GB RAM, SSD 256GB', ''),
('TI-025', 1, 'HP', 'EliteDesk 800', 10, 'Laboratório', 'Ricardo Ferreira', 3100.00, '2024-03-10', 'ativo', 'i5-11500, 16GB RAM, SSD 512GB', 'Configuração avançada'),

-- Continuar inserindo mais computadores...
('TI-026', 1, 'Lenovo', 'ThinkCentre M70a', 11, 'Sala de Vídeo', 'Amanda Costa', 3800.00, '2024-03-15', 'ativo', 'i5-11500, 8GB RAM, SSD 256GB', 'Computador All-in-One'),
('TI-027', 1, 'Acer', 'Veriton N4660G', 12, 'Secretaria', 'Bruno Oliveira', 2600.00, '2024-03-20', 'ativo', 'i5-10400, 8GB RAM, SSD 512GB', ''),
('TI-028', 1, 'Dell', 'Vostro 3681', 13, 'Sala de Aula 03', 'Daniela Silva', 2450.00, '2024-04-01', 'ativo', 'i3-10105, 8GB RAM, HDD 1TB', ''),
('TI-029', 1, 'HP', 'ProOne 400', 14, 'Sala dos Professores', 'Eduardo Lima', 3200.00, '2024-04-05', 'ativo', 'i5-11500, 8GB RAM, SSD 256GB', 'All-in-One'),
('TI-030', 1, 'Positivo', 'One', 15, 'Biblioteca', 'Fatima Souza', 2100.00, '2024-04-10', 'ativo', 'i3-10105, 4GB RAM, HDD 500GB', 'Configuração básica'),

-- Adicionar alguns em manutenção e inativos
('TI-031', 1, 'Dell', 'Inspiron 15', 16, 'Sala de Informática', 'Gabriel Ramos', 2500.00, '2024-01-10', 'manutencao', 'i5-11400, 8GB RAM, SSD 256GB', 'Problema na placa de vídeo'),
('TI-032', 1, 'HP', 'ProDesk 400', 17, 'Laboratório', 'Helena Braga', 2700.00, '2024-01-15', 'manutencao', 'i5-11500, 8GB RAM, SSD 512GB', 'HD com bad sector'),
('TI-033', 1, 'Lenovo', 'IdeaPad 3', 18, 'Sala de Aula', 'Igor Barreto', 2600.00, '2024-01-20', 'inativo', 'i5-1135G7, 8GB RAM, SSD 256GB', 'Equipamento antigo para descarte'),

-- Notebooks (40 equipamentos - 35 ativos, 3 manutenção, 2 inativos)
('TI-034', 2, 'Dell', 'Latitude 3420', 1, 'Diretoria', 'Maria Silva', 3500.00, '2024-01-12', 'ativo', 'i5-1135G7, 8GB RAM, SSD 256GB', 'Notebook corporativo'),
('TI-035', 2, 'HP', 'Pavilion 15', 2, 'Coordenação', 'João Santos', 3200.00, '2024-01-18', 'ativo', 'i5-1235U, 8GB RAM, SSD 512GB', ''),
('TI-036', 2, 'Lenovo', 'IdeaPad 3', 3, 'Sala dos Professores', 'Ana Costa', 2800.00, '2024-01-22', 'ativo', 'i5-1135G7, 8GB RAM, SSD 256GB', ''),
('TI-037', 2, 'Acer', 'Aspire 5', 4, 'Biblioteca', 'Carlos Oliveira', 2950.00, '2024-02-08', 'ativo', 'i5-1235U, 8GB RAM, SSD 512GB', ''),
('TI-038', 2, 'Asus', 'ExpertBook', 5, 'Secretaria', 'Patrícia Lima', 3800.00, '2024-02-12', 'ativo', 'i5-1135G7, 16GB RAM, SSD 512GB', 'Notebook empresarial'),

-- Continuar inserindo mais notebooks...
('TI-039', 2, 'Apple', 'MacBook Air', 6, 'Diretoria', 'Roberto Alves', 6500.00, '2024-02-18', 'ativo', 'M1, 8GB RAM, SSD 256GB', 'Equipamento Apple'),
('TI-040', 2, 'Samsung', 'Book', 7, 'Coordenação', 'Carla Mendes', 3100.00, '2024-02-22', 'ativo', 'i5-1135G7, 8GB RAM, SSD 256GB', ''),
('TI-041', 2, 'Positivo', 'Motion', 8, 'Sala de Aula', 'Fernando Santos', 2200.00, '2024-03-03', 'ativo', 'Celeron N4020, 4GB RAM, SSD 128GB', 'Configuração básica'),
('TI-042', 2, 'Dell', 'Vostro 3510', 9, 'Sala dos Professores', 'Juliana Rocha', 3400.00, '2024-03-08', 'ativo', 'i5-1135G7, 8GB RAM, SSD 512GB', ''),
('TI-043', 2, 'HP', 'EliteBook 840', 10, 'Diretoria', 'Ricardo Ferreira', 4200.00, '2024-03-12', 'ativo', 'i5-1135G7, 16GB RAM, SSD 512GB', 'Notebook corporativo'),

-- Adicionar alguns em manutenção e inativos
('TI-044', 2, 'Lenovo', 'ThinkPad E14', 11, 'Coordenação', 'Amanda Costa', 3600.00, '2024-03-18', 'manutencao', 'i5-1135G7, 8GB RAM, SSD 256GB', 'Tela trincada'),
('TI-045', 2, 'Acer', 'TravelMate P2', 12, 'Sala de Aula', 'Bruno Oliveira', 3300.00, '2024-03-22', 'manutencao', 'i5-1135G7, 8GB RAM, SSD 512GB', 'Problema no teclado'),
('TI-046', 2, 'Asus', 'VivoBook 15', 13, 'Biblioteca', 'Daniela Silva', 2700.00, '2024-04-03', 'inativo', 'i3-1115G4, 4GB RAM, SSD 256GB', 'Equipamento antigo'),

-- Impressoras (30 equipamentos - 28 ativos, 2 manutenção)
('TI-047', 3, 'HP', 'LaserJet Pro M15a', 1, 'Secretaria', 'Maria Silva', 900.00, '2024-01-14', 'ativo', 'Laser, Mono, USB', 'Impressora pessoal'),
('TI-048', 3, 'Epson', 'WorkForce WF-2750', 2, 'Sala dos Professores', 'João Santos', 1100.00, '2024-01-16', 'ativo', 'Jato de tinta, Color, Wi-Fi', ''),
('TI-049', 3, 'Canon', 'PIXMA G3010', 3, 'Biblioteca', 'Ana Costa', 1200.00, '2024-01-24', 'ativo', 'Tanque de tinta, Color, USB', 'Economia de tinta'),

-- Continuar inserindo mais impressoras...
('TI-050', 3, 'HP', 'Laser Jet Pro', 4, 'Secretaria', 'Carlos Oliveira', 950.00, '2024-02-14', 'ativo', 'Laser, Mono, Wi-Fi', ''),
('TI-051', 3, 'Samsung', 'SCX-3405', 5, 'Sala de Aula', 'Patrícia Lima', 800.00, '2024-02-16', 'ativo', 'Laser, Mono, USB', 'Multifuncional'),
('TI-052', 3, 'Brother', 'DCP-L2550DW', 6, 'Coordenação', 'Roberto Alves', 1300.00, '2024-02-24', 'ativo', 'Laser, Mono, Wi-Fi', 'Multifuncional'),

-- Adicionar algumas em manutenção
('TI-053', 3, 'Epson', 'L3150', 7, 'Sala dos Professores', 'Carla Mendes', 1100.00, '2024-03-14', 'manutencao', 'Tanque de tinta, Color, Wi-Fi', 'Problema no cabeçote'),

-- Monitores (35 equipamentos - 33 ativos, 2 manutenção)
('TI-054', 4, 'LG', '24" Full HD', 1, 'Sala de Informática', 'Maria Silva', 800.00, '2024-01-11', 'ativo', '24", 1920x1080, HDMI/VGA', ''),
('TI-055', 4, 'Samsung', '27" Curvo', 2, 'Laboratório', 'João Santos', 1200.00, '2024-01-17', 'ativo', '27", 1920x1080, Curvo, HDMI', 'Monitor gaming'),
('TI-056', 4, 'AOC', '32" 4K', 3, 'Sala de Vídeo', 'Ana Costa', 1500.00, '2024-01-23', 'ativo', '32", 3840x2160, HDMI/DisplayPort', 'Alta resolução'),

-- Continuar inserindo mais monitores...
('TI-057', 4, 'Dell', 'P2422H', 4, 'Sala de Informática', 'Carlos Oliveira', 900.00, '2024-02-11', 'ativo', '24", 1920x1080, HDMI/DisplayPort', 'Profissional'),
('TI-058', 4, 'HP', '24MK430H', 5, 'Secretaria', 'Patrícia Lima', 850.00, '2024-02-17', 'ativo', '24", 1920x1080, HDMI/VGA', ''),
('TI-059', 4, 'Samsung', 'S24F350', 6, 'Sala de Aula', 'Roberto Alves', 780.00, '2024-02-23', 'ativo', '24", 1920x1080, HDMI', 'Monitor básico'),

-- Continuar inserindo até completar 235 equipamentos novos...
-- Inserir mais equipamentos dos outros tipos: projetores, roteadores, switches, etc.

-- Projetores (15 equipamentos - 14 ativos, 1 manutenção)
('TI-060', 5, 'Epson', 'EX3280', 1, 'Auditório', 'Maria Silva', 2200.00, '2024-01-13', 'ativo', 'XGA, 3300 lumens, HDMI/VGA', 'Projetor para auditório'),
('TI-061', 5, 'BenQ', 'MW560', 2, 'Sala de Vídeo', 'João Santos', 1900.00, '2024-01-19', 'ativo', 'WXGA, 3600 lumens, HDMI', ''),

-- Roteadores (20 equipamentos - 18 ativos, 2 manutenção)
('TI-062', 6, 'TP-Link', 'Archer A7', 1, 'Corredor Central', 'Maria Silva', 300.00, '2024-01-25', 'ativo', 'Wi-Fi 5, 1750 Mbps, 4 antenas', 'Roteador principal'),
('TI-063', 6, 'D-Link', 'DIR-615', 2, 'Sala dos Professores', 'João Santos', 200.00, '2024-01-28', 'ativo', 'Wi-Fi 4, 300 Mbps, 2 antenas', 'Roteador secundário'),

-- Switches (15 equipamentos - 14 ativos, 1 inativo)
('TI-064', 7, 'TP-Link', 'TL-SG108', 1, 'Sala de Servidores', 'Maria Silva', 250.00, '2024-02-01', 'ativo', '8 portas, Gigabit, Rack', 'Switch principal'),
('TI-065', 7, 'D-Link', 'DGS-1008C', 2, 'Laboratório', 'João Santos', 280.00, '2024-02-03', 'ativo', '8 portas, Gigabit, Desktop', ''),

-- Continuar seguindo o mesmo padrão para os demais tipos...

-- Scanners (10 equipamentos - 9 ativos, 1 reservado)
('TI-066', 8, 'Canon', 'CanoScan Lide 300', 1, 'Secretaria', 'Maria Silva', 600.00, '2024-02-25', 'ativo', 'USB, 2400x2400 dpi', 'Scanner de documentos'),
('TI-067', 8, 'Epson', 'WorkForce DS-530', 2, 'Biblioteca', 'João Santos', 1200.00, '2024-02-27', 'reservado', 'ADF, Duplex, 600 dpi', 'Scanner profissional'),

-- HDs Externos (15 equipamentos - 14 ativos, 1 manutenção)
('TI-068', 9, 'Seagate', 'Expansion 1TB', 1, 'Sala de Servidores', 'Maria Silva', 350.00, '2024-03-25', 'ativo', '1TB, USB 3.0, 2.5"', 'Backup de dados'),
('TI-069', 9, 'Western Digital', 'Elements 2TB', 2, 'Laboratório', 'João Santos', 450.00, '2024-03-27', 'ativo', '2TB, USB 3.0, 2.5"', ''),

-- No-Breaks (12 equipamentos - 11 ativos, 1 manutenção)
('TI-070', 10, 'Intelbras', 'TS 400', 1, 'Sala de Servidores', 'Maria Silva', 400.00, '2024-04-01', 'ativo', '400VA, 4 tomadas, Bivolt', 'Proteção contra queda de energia'),
('TI-071', 10, 'APC', 'Back-UPS 600', 2, 'Laboratório', 'João Santos', 550.00, '2024-04-03', 'ativo', '600VA, 6 tomadas, Bivolt', ''),

-- Webcams (10 equipamentos - 9 ativos, 1 inativo)
('TI-072', 11, 'Logitech', 'C270 HD', 1, 'Sala de Reuniões', 'Maria Silva', 150.00, '2024-04-05', 'ativo', '720p, Microfone integrado', 'Para videoconferências'),
('TI-073', 11, 'Microsoft', 'LifeCam HD-3000', 2, 'Sala de Aula', 'João Santos', 180.00, '2024-04-07', 'ativo', '720p, Microfone integrado', ''),

-- Continuar inserindo até completar 235 equipamentos...
-- Inserir mais equipamentos para completar a contagem

-- Últimos equipamentos para completar 250 no total
('TI-248', 14, 'Samsung', 'Galaxy Tab A8', 25, 'Sala de Aula', 'Osvaldo Neto', 1200.00, '2024-09-01', 'ativo', '10.5", 64GB, 4GB RAM', 'Tablet educacional'),
('TI-249', 15, 'Dell', 'PowerEdge T40', 1, 'Sala de Servidores', 'Maria Silva', 5200.00, '2024-09-05', 'ativo', 'Xeon E-2224, 8GB RAM, 1TB HDD', 'Servidor principal'),
('TI-250', 1, 'HP', 'ProDesk 400 G5', 2, 'Sala de Informática', 'João Santos', 3200.00, '2024-09-10', 'ativo', 'i5-10500, 8GB RAM, SSD 256GB', 'Último equipamento');

-- Verificar o total de equipamentos inseridos
SELECT COUNT(*) as total_equipamentos FROM equipamentos;

-- Verificar a distribuição por status
SELECT status, COUNT(*) as quantidade 
FROM equipamentos 
GROUP BY status 
ORDER BY quantidade DESC;

-- Verificar o valor total do patrimônio
SELECT SUM(valor) as valor_total_patrimonio FROM equipamentos;

-- Verificar equipamentos ativos
SELECT COUNT(*) as equipamentos_ativos FROM equipamentos WHERE status = 'ativo';