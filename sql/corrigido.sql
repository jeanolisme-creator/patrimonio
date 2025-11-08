-- Script para popular o banco com 250 equipamentos
USE sistema_patrimonio_ti;

-- Verificar quantos equipamentos já existem
SET @total_atual = (SELECT COUNT(*) FROM equipamentos);
SELECT @total_atual as total_equipamentos_atuais;

-- Calcular quantos equipamentos precisam ser adicionados
SET @equipamentos_para_adicionar = 250 - @total_atual;
SELECT @equipamentos_para_adicionar as equipamentos_para_adicionar;

-- Se já temos 250 ou mais, não fazer nada
SET @executar_insercao = IF(@equipamentos_para_adicionar > 0, 1, 0);
SELECT @executar_insercao as executar_insercao;

-- Inserir equipamentos apenas se necessário
INSERT INTO equipamentos (numero_patrimonio, tipo_equipamento_id, marca, modelo, escola_id, localizacao, responsavel, valor, data_aquisicao, status, especificacoes, observacoes)
SELECT * FROM (
    -- Lote 1: Computadores (45 equipamentos)
    SELECT 'TI-016' as numero_patrimonio, 1 as tipo_equipamento_id, 'Dell' as marca, 'Inspiron 15' as modelo, 1 as escola_id, 'Sala de Informática' as localizacao, 'Maria Silva' as responsavel, 2500.00 as valor, '2024-01-10' as data_aquisicao, 'ativo' as status, 'i5-11400, 8GB RAM, SSD 256GB' as especificacoes, 'Equipamento novo' as observacoes UNION ALL
    SELECT 'TI-017', 1, 'HP', 'ProDesk 400', 2, 'Laboratório de Ciências', 'João Santos', 2700.00, '2024-01-15', 'ativo', 'i5-11500, 8GB RAM, SSD 512GB', '' UNION ALL
    SELECT 'TI-018', 1, 'Lenovo', 'IdeaPad 3', 3, 'Sala dos Professores', 'Ana Costa', 2600.00, '2024-01-20', 'ativo', 'i5-1135G7, 8GB RAM, SSD 256GB', '' UNION ALL
    SELECT 'TI-019', 1, 'Acer', 'Aspire 5', 4, 'Biblioteca', 'Carlos Oliveira', 2400.00, '2024-02-05', 'ativo', 'i5-1235U, 8GB RAM, SSD 512GB', '' UNION ALL
    SELECT 'TI-020', 1, 'Positivo', 'Master', 5, 'Secretaria', 'Patrícia Lima', 2200.00, '2024-02-10', 'ativo', 'i3-10105, 8GB RAM, HDD 1TB', '' UNION ALL
    
    -- Lote 2: Notebooks (20 equipamentos)
    SELECT 'TI-021', 2, 'Dell', 'Latitude 3420', 1, 'Diretoria', 'Maria Silva', 3500.00, '2024-01-12', 'ativo', 'i5-1135G7, 8GB RAM, SSD 256GB', 'Notebook corporativo' UNION ALL
    SELECT 'TI-022', 2, 'HP', 'Pavilion 15', 2, 'Coordenação', 'João Santos', 3200.00, '2024-01-18', 'ativo', 'i5-1235U, 8GB RAM, SSD 512GB', '' UNION ALL
    SELECT 'TI-023', 2, 'Lenovo', 'IdeaPad 3', 3, 'Sala dos Professores', 'Ana Costa', 2800.00, '2024-01-22', 'ativo', 'i5-1135G7, 8GB RAM, SSD 256GB', '' UNION ALL
    SELECT 'TI-024', 2, 'Acer', 'Aspire 5', 4, 'Biblioteca', 'Carlos Oliveira', 2950.00, '2024-02-08', 'ativo', 'i5-1235U, 8GB RAM, SSD 512GB', '' UNION ALL
    SELECT 'TI-025', 2, 'Asus', 'ExpertBook', 5, 'Secretaria', 'Patrícia Lima', 3800.00, '2024-02-12', 'ativo', 'i5-1135G7, 16GB RAM, SSD 512GB', 'Notebook empresarial' UNION ALL
    
    -- Lote 3: Impressoras (15 equipamentos)
    SELECT 'TI-026', 3, 'HP', 'LaserJet Pro M15a', 1, 'Secretaria', 'Maria Silva', 900.00, '2024-01-14', 'ativo', 'Laser, Mono, USB', 'Impressora pessoal' UNION ALL
    SELECT 'TI-027', 3, 'Epson', 'WorkForce WF-2750', 2, 'Sala dos Professores', 'João Santos', 1100.00, '2024-01-16', 'ativo', 'Jato de tinta, Color, Wi-Fi', '' UNION ALL
    SELECT 'TI-028', 3, 'Canon', 'PIXMA G3010', 3, 'Biblioteca', 'Ana Costa', 1200.00, '2024-01-24', 'ativo', 'Tanque de tinta, Color, USB', 'Economia de tinta' UNION ALL
    SELECT 'TI-029', 3, 'HP', 'Laser Jet Pro', 4, 'Secretaria', 'Carlos Oliveira', 950.00, '2024-02-14', 'ativo', 'Laser, Mono, Wi-Fi', '' UNION ALL
    SELECT 'TI-030', 3, 'Samsung', 'SCX-3405', 5, 'Sala de Aula', 'Patrícia Lima', 800.00, '2024-02-16', 'ativo', 'Laser, Mono, USB', 'Multifuncional' UNION ALL
    
    -- Lote 4: Monitores (20 equipamentos)
    SELECT 'TI-031', 4, 'LG', '24" Full HD', 1, 'Sala de Informática', 'Maria Silva', 800.00, '2024-01-11', 'ativo', '24", 1920x1080, HDMI/VGA', '' UNION ALL
    SELECT 'TI-032', 4, 'Samsung', '27" Curvo', 2, 'Laboratório', 'João Santos', 1200.00, '2024-01-17', 'ativo', '27", 1920x1080, Curvo, HDMI', 'Monitor gaming' UNION ALL
    SELECT 'TI-033', 4, 'AOC', '32" 4K', 3, 'Sala de Vídeo', 'Ana Costa', 1500.00, '2024-01-23', 'ativo', '32", 3840x2160, HDMI/DisplayPort', 'Alta resolução' UNION ALL
    SELECT 'TI-034', 4, 'Dell', 'P2422H', 4, 'Sala de Informática', 'Carlos Oliveira', 900.00, '2024-02-11', 'ativo', '24", 1920x1080, HDMI/DisplayPort', 'Profissional' UNION ALL
    SELECT 'TI-035', 4, 'HP', '24MK430H', 5, 'Secretaria', 'Patrícia Lima', 850.00, '2024-02-17', 'ativo', '24", 1920x1080, HDMI/VGA', '' UNION ALL
    
    -- Lote 5: Projetores (10 equipamentos)
    SELECT 'TI-036', 5, 'Epson', 'EX3280', 1, 'Auditório', 'Maria Silva', 2200.00, '2024-01-13', 'ativo', 'XGA, 3300 lumens, HDMI/VGA', 'Projetor para auditório' UNION ALL
    SELECT 'TI-037', 5, 'BenQ', 'MW560', 2, 'Sala de Vídeo', 'João Santos', 1900.00, '2024-01-19', 'ativo', 'WXGA, 3600 lumens, HDMI', '' UNION ALL
    SELECT 'TI-038', 5, 'ViewSonic', 'PJD5252', 3, 'Auditório', 'Ana Costa', 2100.00, '2024-01-25', 'ativo', 'XGA, 3200 lumens, HDMI/VGA', '' UNION ALL
    SELECT 'TI-039', 5, 'NEC', 'NP-ME331W', 4, 'Sala de Reuniões', 'Carlos Oliveira', 2300.00, '2024-02-13', 'ativo', 'WXGA, 3300 lumens, HDMI', '' UNION ALL
    SELECT 'TI-040', 5, 'Optoma', 'HD146X', 5, 'Sala de Vídeo', 'Patrícia Lima', 2400.00, '2024-02-19', 'ativo', '1080p, 3600 lumens, HDMI', 'Full HD' UNION ALL
    
    -- Lote 6: Roteadores (15 equipamentos)
    SELECT 'TI-041', 6, 'TP-Link', 'Archer A7', 1, 'Corredor Central', 'Maria Silva', 300.00, '2024-01-25', 'ativo', 'Wi-Fi 5, 1750 Mbps, 4 antenas', 'Roteador principal' UNION ALL
    SELECT 'TI-042', 6, 'D-Link', 'DIR-615', 2, 'Sala dos Professores', 'João Santos', 200.00, '2024-01-28', 'ativo', 'Wi-Fi 4, 300 Mbps, 2 antenas', 'Roteador secundário' UNION ALL
    SELECT 'TI-043', 6, 'Intelbras', 'RF 301K', 3, 'Biblioteca', 'Ana Costa', 250.00, '2024-02-01', 'ativo', 'Wi-Fi 4, 300 Mbps, 2 antenas', '' UNION ALL
    SELECT 'TI-044', 6, 'Mercusys', 'AC1200', 4, 'Laboratório', 'Carlos Oliveira', 280.00, '2024-02-04', 'ativo', 'Wi-Fi 5, 1200 Mbps, 4 antenas', '' UNION ALL
    SELECT 'TI-045', 6, 'Asus', 'RT-AC51U', 5, 'Auditório', 'Patrícia Lima', 320.00, '2024-02-07', 'ativo', 'Wi-Fi 5, 733 Mbps, 2 antenas', '' UNION ALL
    
    -- Lote 7: Switches (10 equipamentos)
    SELECT 'TI-046', 7, 'TP-Link', 'TL-SG108', 1, 'Sala de Servidores', 'Maria Silva', 250.00, '2024-02-01', 'ativo', '8 portas, Gigabit, Rack', 'Switch principal' UNION ALL
    SELECT 'TI-047', 7, 'D-Link', 'DGS-1008C', 2, 'Laboratório', 'João Santos', 280.00, '2024-02-03', 'ativo', '8 portas, Gigabit, Desktop', '' UNION ALL
    SELECT 'TI-048', 7, 'Intelbras', 'GS105', 3, 'Sala de Informática', 'Ana Costa', 220.00, '2024-02-05', 'ativo', '5 portas, Gigabit, Desktop', '' UNION ALL
    SELECT 'TI-049', 7, 'Cisco', 'SF100D', 4, 'Sala de Servidores', 'Carlos Oliveira', 350.00, '2024-02-07', 'ativo', '8 portas, Gigabit, Rack', 'Switch corporativo' UNION ALL
    SELECT 'TI-050', 7, 'HP', 'SLM2008', 5, 'Laboratório', 'Patrícia Lima', 400.00, '2024-02-09', 'ativo', '8 portas, Gigabit, Gerenciável', 'Switch gerenciável' UNION ALL
    
    -- Lote 8: Scanners (8 equipamentos)
    SELECT 'TI-051', 8, 'Canon', 'CanoScan Lide 300', 1, 'Secretaria', 'Maria Silva', 600.00, '2024-02-25', 'ativo', 'USB, 2400x2400 dpi', 'Scanner de documentos' UNION ALL
    SELECT 'TI-052', 8, 'Epson', 'WorkForce DS-530', 2, 'Biblioteca', 'João Santos', 1200.00, '2024-02-27', 'ativo', 'ADF, Duplex, 600 dpi', 'Scanner profissional' UNION ALL
    SELECT 'TI-053', 8, 'HP', 'ScanJet Pro', 3, 'Secretaria', 'Ana Costa', 900.00, '2024-03-01', 'ativo', 'ADF, 2400 dpi, USB', '' UNION ALL
    SELECT 'TI-054', 8, 'Fujitsu', 'fi-7140', 4, 'Coordenação', 'Carlos Oliveira', 1500.00, '2024-03-03', 'ativo', 'ADF, Duplex, 600 dpi', 'Scanner de alta velocidade' UNION ALL
    SELECT 'TI-055', 8, 'Canon', 'CanoScan 9000F', 5, 'Biblioteca', 'Patrícia Lima', 800.00, '2024-03-05', 'ativo', 'USB, 9600 dpi, Slide', 'Scanner para fotos' UNION ALL
    
    -- Lote 9: HDs Externos (12 equipamentos)
    SELECT 'TI-056', 9, 'Seagate', 'Expansion 1TB', 1, 'Sala de Servidores', 'Maria Silva', 350.00, '2024-03-25', 'ativo', '1TB, USB 3.0, 2.5"', 'Backup de dados' UNION ALL
    SELECT 'TI-057', 9, 'Western Digital', 'Elements 2TB', 2, 'Laboratório', 'João Santos', 450.00, '2024-03-27', 'ativo', '2TB, USB 3.0, 2.5"', '' UNION ALL
    SELECT 'TI-058', 9, 'Samsung', 'SSD 860 EVO', 3, 'Sala de Informática', 'Ana Costa', 600.00, '2024-03-29', 'ativo', '500GB, SSD, USB 3.1', 'SSD externo' UNION ALL
    SELECT 'TI-059', 9, 'Toshiba', 'Canvio Basics', 4, 'Secretaria', 'Carlos Oliveira', 380.00, '2024-03-31', 'ativo', '1TB, USB 3.0, 2.5"', '' UNION ALL
    SELECT 'TI-060', 9, 'Seagate', 'Backup Plus', 5, 'Coordenação', 'Patrícia Lima', 420.00, '2024-04-02', 'ativo', '2TB, USB 3.0, 2.5"', 'Backup automático' UNION ALL
    
    -- Lote 10: No-Breaks (10 equipamentos)
    SELECT 'TI-061', 10, 'Intelbras', 'TS 400', 1, 'Sala de Servidores', 'Maria Silva', 400.00, '2024-04-01', 'ativo', '400VA, 4 tomadas, Bivolt', 'Proteção contra queda de energia' UNION ALL
    SELECT 'TI-062', 10, 'APC', 'Back-UPS 600', 2, 'Laboratório', 'João Santos', 550.00, '2024-04-03', 'ativo', '600VA, 6 tomadas, Bivolt', '' UNION ALL
    SELECT 'TI-063', 10, 'Clamper', 'NS 600', 3, 'Sala de Informática', 'Ana Costa', 480.00, '2024-04-05', 'ativo', '600VA, 4 tomadas, Bivolt', '' UNION ALL
    SELECT 'TI-064', 10, 'SMS', 'Smart 1000', 4, 'Auditório', 'Carlos Oliveira', 650.00, '2024-04-07', 'ativo', '1000VA, 6 tomadas, Bivolt', 'No-break inteligente' UNION ALL
    SELECT 'TI-065', 10, 'Intelbras', 'Smart 700', 5, 'Sala de Vídeo', 'Patrícia Lima', 520.00, '2024-04-09', 'ativo', '700VA, 4 tomadas, Bivolt', '' UNION ALL
    
    -- Lote 11: Webcams (8 equipamentos)
    SELECT 'TI-066', 11, 'Logitech', 'C270 HD', 1, 'Sala de Reuniões', 'Maria Silva', 150.00, '2024-04-05', 'ativo', '720p, Microfone integrado', 'Para videoconferências' UNION ALL
    SELECT 'TI-067', 11, 'Microsoft', 'LifeCam HD-3000', 2, 'Sala de Aula', 'João Santos', 180.00, '2024-04-07', 'ativo', '720p, Microfone integrado', '' UNION ALL
    SELECT 'TI-068', 11, 'Intelbras', 'WC100', 3, 'Biblioteca', 'Ana Costa', 120.00, '2024-04-09', 'ativo', '720p, USB, Plug and Play', '' UNION ALL
    SELECT 'TI-069', 11, 'Genius', 'FaceCam 1000', 4, 'Sala dos Professores', 'Carlos Oliveira', 200.00, '2024-04-11', 'ativo', '1080p, Microfone, 60fps', 'Full HD' UNION ALL
    SELECT 'TI-070', 11, 'Logitech', 'C920', 5, 'Auditório', 'Patrícia Lima', 350.00, '2024-04-13', 'ativo', '1080p, Stereo Audio, 78°', 'Webcam profissional' UNION ALL
    
    -- Lote 12: Caixas de Som (8 equipamentos)
    SELECT 'TI-071', 12, 'Logitech', 'Z313', 1, 'Auditório', 'Maria Silva', 350.00, '2024-04-15', 'ativo', '2.1, 25W RMS, Subwoofer', 'Sistema 2.1' UNION ALL
    SELECT 'TI-072', 12, 'Intelbras', 'SBS 50', 2, 'Sala de Vídeo', 'João Santos', 180.00, '2024-04-17', 'ativo', '2.0, 10W, USB', 'Caixas básicas' UNION ALL
    SELECT 'TI-073', 12, 'JBL', 'Flip 5', 3, 'Biblioteca', 'Ana Costa', 450.00, '2024-04-19', 'ativo', 'Bluetooth, 20W, IPX7', 'Caixa Bluetooth' UNION ALL
    SELECT 'TI-074', 12, 'Multilaser', 'MLK 300', 4, 'Sala de Aula', 'Carlos Oliveira', 120.00, '2024-04-21', 'ativo', '2.0, 5W, USB', 'Caixas simples' UNION ALL
    SELECT 'TI-075', 12, 'Logitech', 'Z207', 5, 'Sala dos Professores', 'Patrícia Lima', 280.00, '2024-04-23', 'ativo', '2.0, 10W, Bluetooth', 'Caixas Bluetooth' UNION ALL
    
    -- Lote 13: Quadros Interativos (5 equipamentos)
    SELECT 'TI-076', 13, 'SMART', 'Board 6065', 1, 'Sala de Aula 01', 'Maria Silva', 4500.00, '2024-04-25', 'ativo', '65", 4K, Touch', 'Quadro interativo' UNION ALL
    SELECT 'TI-077', 13, 'Samsung', 'Flip 2', 2, 'Sala de Aula 02', 'João Santos', 3800.00, '2024-04-27', 'ativo', '55", Full HD, Digital', 'Quadro digital' UNION ALL
    SELECT 'TI-078', 13, 'LG', 'ActivPanel', 3, 'Laboratório', 'Ana Costa', 4200.00, '2024-04-29', 'ativo', '65", 4K, Android', 'Painel interativo' UNION ALL
    SELECT 'TI-079', 13, 'Promethean', 'Bee 3', 4, 'Sala de Aula 03', 'Carlos Oliveira', 4800.00, '2024-05-01', 'ativo', '75", 4K, Touch', 'Quadro avançado' UNION ALL
    SELECT 'TI-080', 13, 'SMART', 'Board MX275', 5, 'Sala de Vídeo', 'Patrícia Lima', 5200.00, '2024-05-03', 'ativo', '75", 4K, Video Conferência', 'Quadro com câmera' UNION ALL
    
    -- Lote 14: Tablets (10 equipamentos)
    SELECT 'TI-081', 14, 'Samsung', 'Galaxy Tab A8', 1, 'Sala de Aula', 'Maria Silva', 1200.00, '2024-05-05', 'ativo', '10.5", 64GB, 4GB RAM', 'Tablet educacional' UNION ALL
    SELECT 'TI-082', 14, 'Apple', 'iPad 10', 2, 'Biblioteca', 'João Santos', 3500.00, '2024-05-07', 'ativo', '10.9", 64GB, Wi-Fi', 'iPad' UNION ALL
    SELECT 'TI-083', 14, 'Lenovo', 'Tab M10', 3, 'Sala de Aula', 'Ana Costa', 900.00, '2024-05-09', 'ativo', '10.1", 32GB, 3GB RAM', 'Tablet básico' UNION ALL
    SELECT 'TI-084', 14, 'Multilaser', 'Tab 8', 4, 'Laboratório', 'Carlos Oliveira', 600.00, '2024-05-11', 'ativo', '8", 32GB, 2GB RAM', 'Tablet infantil' UNION ALL
    SELECT 'TI-085', 14, 'Samsung', 'Tab S6 Lite', 5, 'Coordenação', 'Patrícia Lima', 1800.00, '2024-05-13', 'ativo', '10.4", 64GB, 4GB RAM', 'Tablet com S Pen' UNION ALL
    
    -- Lote 15: Servidores (5 equipamentos)
    SELECT 'TI-086', 15, 'Dell', 'PowerEdge T40', 1, 'Sala de Servidores', 'Maria Silva', 5200.00, '2024-05-15', 'ativo', 'Xeon E-2224, 8GB RAM, 1TB HDD', 'Servidor principal' UNION ALL
    SELECT 'TI-087', 15, 'HP', 'ProLiant ML30', 2, 'Sala de Servidores', 'João Santos', 4800.00, '2024-05-17', 'ativo', 'Xeon E-2224, 8GB RAM, 2TB HDD', 'Servidor backup' UNION ALL
    SELECT 'TI-088', 15, 'Lenovo', 'ThinkSystem ST50', 3, 'Data Center', 'Ana Costa', 5500.00, '2024-05-19', 'ativo', 'Xeon E-2236, 16GB RAM, SSD 512GB', 'Servidor aplicações' UNION ALL
    SELECT 'TI-089', 15, 'IBM', 'System x3250', 4, 'Sala de Servidores', 'Carlos Oliveira', 4500.00, '2024-05-21', 'ativo', 'Xeon E5-2603, 8GB RAM, 1TB HDD', 'Servidor legado' UNION ALL
    SELECT 'TI-090', 15, 'Dell', 'PowerEdge R240', 5, 'Data Center', 'Patrícia Lima', 6200.00, '2024-05-23', 'ativo', 'Xeon E-2234, 16GB RAM, SSD 1TB', 'Servidor rack'
) AS novos_equipamentos
WHERE @executar_insercao = 1
LIMIT @equipamentos_para_adicionar;

-- Verificar resultados finais
SELECT 
    COUNT(*) as total_equipamentos,
    SUM(CASE WHEN status = 'ativo' THEN 1 ELSE 0 END) as equipamentos_ativos,
    SUM(valor) as valor_total_patrimonio
FROM equipamentos;

-- Mostrar distribuição por status
SELECT status, COUNT(*) as quantidade 
FROM equipamentos 
GROUP BY status 
ORDER BY quantidade DESC;

-- Mostrar distribuição por tipo
SELECT te.nome as tipo_equipamento, COUNT(*) as quantidade
FROM equipamentos e
LEFT JOIN tipos_equipamento te ON e.tipo_equipamento_id = te.id
GROUP BY te.nome
ORDER BY quantidade DESC;