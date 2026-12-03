<?php

    // Cadastra uma turma nova. O professor que cadastrou vira o professor da turma
    // e os alunos marcados no formulário entram nela.

    session_start();

    if (!isset($_SESSION['id'])) {
        header("Location:../login.php"); exit;
    }

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        header("Location:../paginas/turmas.php"); exit;
    }

    // Só professores cadastram turmas
    if ($_SESSION['nivel'] != 'professor') {
        header("Location:../paginas/turmas.php"); exit;
    }

    require_once("db_con_init.php");

    $nome = trim($_POST['nome'] ?? '');

    if ($nome == '') {
        $_SESSION['erro'] = 'Dê um nome para a turma.';
        header("Location:../paginas/nova_turma.php"); exit;
    }

    // Ids dos alunos marcados. (int) e array_unique garantem que só vêm números, sem repetir
    $ids_marcados = array_unique(array_map('intval', (array) ($_POST['alunos'] ?? [])));

    // Confere no banco quais desses ids são mesmo alunos ativos
    // (alguém poderia mandar o id de um professor alterando o formulário)
    $alunos = [];
    if (!empty($ids_marcados)) {
        // Um "?" para cada id: IN (?, ?, ?)
        $interrogacoes = implode(', ', array_fill(0, count($ids_marcados), '?'));
        $stmt = $conexao->prepare("SELECT id FROM users WHERE nivel = 'aluno' AND ativo = 1 AND id IN ($interrogacoes)");
        $stmt->execute(array_values($ids_marcados));
        $alunos = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Transação: ou salva a turma com todos os membros, ou não salva nada
    $conexao->beginTransaction();

    $stmt = $conexao->prepare("INSERT INTO turmas (nome) VALUES (?)");
    $stmt->execute([mb_substr($nome, 0, 150)]);
    $id_turma = $conexao->lastInsertId();

    // Quem cadastrou é o professor da turma
    $stmt = $conexao->prepare("INSERT INTO user_modera (id_user, id_turma) VALUES (?, ?)");
    $stmt->execute([$_SESSION['id'], $id_turma]);

    $stmt = $conexao->prepare("INSERT INTO user_participa (id_user, id_turma) VALUES (?, ?)");
    foreach ($alunos as $id_aluno) {
        $stmt->execute([$id_aluno, $id_turma]);
    }

    $conexao->commit();

    $_SESSION['sucesso'] = 'Turma cadastrada com ' . count($alunos) . ' aluno(s)!';
    header("Location:../paginas/turma.php?id=" . $id_turma); exit;

?>
