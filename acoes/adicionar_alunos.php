<?php

    // Adiciona alunos a uma turma. Só o professor da turma pode.

    session_start();

    if (!isset($_SESSION['id'])) {
        header("Location:../login.php"); exit;
    }

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        header("Location:../paginas/turmas.php"); exit;
    }

    require_once("db_con_init.php");
    require_once("permissoes.php");

    // O id da turma vem na URL: adicionar_alunos.php?turma=1
    $id_turma = $_GET['turma'] ?? null;

    if (!e_professor_da_turma($conexao, $_SESSION['id'], $id_turma)) {
        header("Location:../paginas/turmas.php"); exit;
    }

    $voltar = "Location:../paginas/turma.php?id=" . (int) $id_turma;

    // Ids dos alunos escolhidos. (int) e array_unique garantem que só vêm números, sem repetir
    $ids_escolhidos = array_unique(array_map('intval', (array) ($_POST['alunos'] ?? [])));

    if (empty($ids_escolhidos)) {
        $_SESSION['erro'] = 'Escolha pelo menos um aluno para adicionar.';
        header($voltar); exit;
    }

    // Confere no banco quais desses ids são alunos ativos que ainda não estão na turma
    // (alguém poderia mandar o id de um professor, ou de quem já está, alterando o formulário)
    $interrogacoes = implode(', ', array_fill(0, count($ids_escolhidos), '?'));
    $sql = "SELECT id FROM users
            WHERE nivel = 'aluno' AND ativo = 1 AND id IN ($interrogacoes)
              AND id NOT IN (SELECT id_user FROM user_participa WHERE id_turma = ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->execute(array_merge(array_values($ids_escolhidos), [$id_turma]));
    $alunos = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $stmt = $conexao->prepare("INSERT INTO user_participa (id_user, id_turma) VALUES (?, ?)");
    foreach ($alunos as $id_aluno) {
        $stmt->execute([$id_aluno, $id_turma]);
    }

    if (empty($alunos)) {
        $_SESSION['erro'] = 'Esses alunos já estão na turma.';
    } else {
        $_SESSION['sucesso'] = count($alunos) . ' aluno(s) adicionado(s) à turma.';
    }
    header($voltar); exit;

?>
