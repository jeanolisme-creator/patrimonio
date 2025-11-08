-- Atualizar algumas datas de aquisição para testar a evolução mensal
UPDATE equipamentos SET data_aquisicao = '2024-01-15' WHERE id IN (1, 2, 3);
UPDATE equipamentos SET data_aquisicao = '2024-02-10' WHERE id IN (4, 5, 6);
UPDATE equipamentos SET data_aquisicao = '2024-03-05' WHERE id IN (7, 8, 9);
UPDATE equipamentos SET data_aquisicao = '2024-04-20' WHERE id IN (10, 11, 12);