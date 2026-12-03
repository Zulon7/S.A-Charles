<?php

    // Tira um aluno da turma. Só o professor da turma pode.
    // Os projetos do aluno continuam salvos: ele ainda vê os próprios projetos,
    // mas deixa de ver as propostas da turma e não pode criar projetos novos nela.

    session_start();

    if (!isset($_SESSION['id'])) {
        header("Location:../login.php"); exit;
    }

    // Só por POST (pelo botão do formulário), nunca por um link
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        header("Location:../paginas/turmas.php"); exit;
    }

    require_once("db_con_init.php");
    require_once("permissoes.php");

    // O id da turma vem na URL (remover_aluno.php?turma=1) e o do aluno no formulário
    $id_turma = $_GET['turma'] ?? null;
    $id_aluno = $_POST['aluno'] ?? null;

    if (!e_professor_da_turma($conexao, $_SESSION['id'], $id_turma)) {
        header("Location:../paginas/turmas.php"); exit;
    }

    $stmt = $conexao->prepare("DELETE FROM user_participa WHERE id_user = ? AND id_turma = ?");
    $stmt->execute([$id_aluno, $id_turma]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['sucesso'] = 'Aluno tirado da turma.';
    } else {
        $_SESSION['erro'] = 'Esse aluno não está na turma.';
    }

    header("Location:../paginas/turma.php?id=" . (int) $id_turma); exit;

?>
