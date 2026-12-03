
    -- senha de todos os usuários: 123456 (hash gerado com password_hash)
    INSERT INTO users (id, nome, email, senha, data_criado, ativo, nivel) VALUES
    (1, 'CaraLegal',      'caralegal@example.com',      '$2y$10$WkbIxE2CfLItm33GCIXk2eQ7qP7bsE9WyK2ySjRguTr8tQMJAOY3.', CURRENT_DATE(), 1, 'aluno'),
    (2, 'CaraRuim',       'cararuim@example.com',       '$2y$10$WkbIxE2CfLItm33GCIXk2eQ7qP7bsE9WyK2ySjRguTr8tQMJAOY3.', CURRENT_DATE(), 1, 'professor'),
    (3, 'AnaSouza',       'anasouza@example.com',       '$2y$10$WkbIxE2CfLItm33GCIXk2eQ7qP7bsE9WyK2ySjRguTr8tQMJAOY3.', CURRENT_DATE(), 1, 'aluno'),
    (4, 'BrunoLima',      'brunolima@example.com',      '$2y$10$WkbIxE2CfLItm33GCIXk2eQ7qP7bsE9WyK2ySjRguTr8tQMJAOY3.', CURRENT_DATE(), 1, 'aluno'),
    (5, 'CarlaMendes',    'carlamendes@example.com',    '$2y$10$WkbIxE2CfLItm33GCIXk2eQ7qP7bsE9WyK2ySjRguTr8tQMJAOY3.', CURRENT_DATE(), 1, 'aluno'),
    (6, 'DiegoRocha',     'diegorocha@example.com',     '$2y$10$WkbIxE2CfLItm33GCIXk2eQ7qP7bsE9WyK2ySjRguTr8tQMJAOY3.', CURRENT_DATE(), 1, 'aluno'),
    (7, 'EduardaAlves',   'eduardaalves@example.com',   '$2y$10$WkbIxE2CfLItm33GCIXk2eQ7qP7bsE9WyK2ySjRguTr8tQMJAOY3.', CURRENT_DATE(), 1, 'aluno'),
    (8, 'FernandaCosta',  'fernandacosta@example.com',  '$2y$10$WkbIxE2CfLItm33GCIXk2eQ7qP7bsE9WyK2ySjRguTr8tQMJAOY3.', CURRENT_DATE(), 1, 'professor');

    INSERT INTO turmas (id, nome, data_criado) VALUES
    (1, 'Turma do Charles',                       '2026-02-02'),
    (2, '2º Ano A - Desenvolvimento de Sistemas', '2026-02-10'),
    (3, '3º Ano B - Mecatrônica',                 '2026-03-01'),
    (4, 'Robótica (Contraturno)',                 '2026-08-03');

    -- Alunos em cada turma
    -- EduardaAlves (7) não está em nenhuma turma, para testar a página vazia
    -- A turma 4 ainda não tem alunos
    INSERT INTO user_participa (id_user, id_turma) VALUES
    (1, 1), (3, 1), (4, 1),
    (1, 2), (5, 2), (6, 2),
    (3, 3), (4, 3), (5, 3), (6, 3);

    -- Professores de cada turma
    -- A turma 3 tem dois professores
    INSERT INTO user_modera (id_user, id_turma) VALUES
    (2, 1),
    (8, 2),
    (2, 3), (8, 3),
    (8, 4);

    -- Propostas criadas pelos professores em cada turma
    -- A turma 4 (Robótica) ainda não tem propostas
    -- A proposta 5 não tem data de entrega, para testar esse caso
    -- As datas de entrega abertas são contadas a partir do dia em que o seed roda
    -- (CURRENT_DATE() + INTERVAL ...), assim elas nunca ficam vencidas.
    -- A proposta 2 tem a entrega no passado de propósito, para testar o prazo encerrado.
    INSERT INTO propostas (id, id_turma, id_professor, nome, descricao, data_criado, data_entrega) VALUES
    (1, 1, 2, 'Site da Escola',          'Criar um site com as informações da escola usando HTML e CSS.', '2026-02-15', CURRENT_DATE() + INTERVAL 30 DAY),
    (2, 1, 2, 'Calculadora em PHP',      'Calculadora com as quatro operações básicas.',                  '2026-03-10', '2026-04-10'),
    (3, 2, 8, 'Sistema de Biblioteca',   'Cadastro de livros e empréstimos com banco de dados.',          '2026-03-05', CURRENT_DATE() + INTERVAL 45 DAY),
    (4, 3, 2, 'Braço Robótico',          'Montar e programar um braço robótico com Arduino.',             '2026-04-01', CURRENT_DATE() + INTERVAL 60 DAY),
    (5, 3, 8, 'Esteira Automatizada',    NULL,                                                             '2026-09-15', NULL);

    -- Projetos enviados pelos alunos
    -- CaraLegal (1) enviou para a proposta 2, mas ainda não para a 1 nem para a 3
    -- O projeto 4 (BiblioTech) ainda é rascunho (data_enviado NULL), para testar o botão de enviar
    INSERT INTO projetos (id, id_proposta, id_aluno, nome, descricao, data_criado, data_enviado) VALUES
    (1, 1, 3, 'Site da ETEC Charles',   'Site com página inicial, cursos e contato.',      '2026-03-20 14:30:00', '2026-03-20 14:30:00'),
    (2, 2, 1, 'Minha Calculadora',      'Calculadora feita com formulário e PHP.',         '2026-04-08 10:15:00', '2026-04-08 10:15:00'),
    (3, 2, 4, 'Calculadora Científica', 'Além das quatro operações, tem raiz e potência.', '2026-04-09 16:45:00', '2026-04-09 16:45:00'),
    (4, 3, 5, 'BiblioTech',             NULL,                                              '2026-05-02 09:00:00', NULL),
    (5, 4, 6, 'Braço com Servos',       'Braço com 3 servos controlados por Arduino Uno.', '2026-09-28 11:20:00', '2026-09-28 11:20:00');

    -- Curtidas nos projetos enviados (no feed, os mais curtidos ficam no topo)
    -- Site da ETEC Charles (1) tem 3, Calculadora Científica (3) tem 2, os projetos 2 e 5 têm 1
    INSERT INTO curtidas (id_user, id_projeto) VALUES
    (1, 1), (4, 1), (5, 1),
    (1, 3), (3, 3),
    (3, 2),
    (5, 5);
