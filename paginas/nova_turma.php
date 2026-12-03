<?php include(__DIR__ . '/../header.php'); ?>

<?php
    require_once(__DIR__ . '/../acoes/db_con_init.php');

    // Só professores cadastram turmas
    if ($_SESSION['nivel'] != 'professor') {
        echo '<h2 class="titulo">Só professores podem cadastrar turmas</h2>';
        include(__DIR__ . '/../footer.php');
        exit;
    }

    // Todos os alunos ativos. A lista vai para o JavaScript (recursos/script.js),
    // que mostra as sugestões enquanto o professor digita na busca.
    $sql = "SELECT id, nome, email FROM users WHERE nivel = 'aluno' AND ativo = 1 ORDER BY nome";
    $alunos = $conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="titulo">Cadastrar turma</h2>
<p class="turma-info">Você será o professor da turma. Depois de criar, você pode criar propostas nela.</p>

<?php include(__DIR__ . '/../avisos.php'); ?>

<form class="form-simples" action="<?= $base ?>/acoes/criar_turma.php" method="POST">
    <label for="nome">Nome da turma</label>
    <input type="text" id="nome" name="nome" maxlength="150" required placeholder="Ex: 2º Ano A - Desenvolvimento de Sistemas">

    <?php
        // Campo de busca de alunos (ver busca_alunos.php)
        $alunos_busca = $alunos;
        $rotulo_busca = 'Alunos';
        $texto_nenhum = 'Nenhum aluno adicionado. Você também pode criar a turma sem alunos e adicionar depois.';
        include(__DIR__ . '/../busca_alunos.php');
    ?>

    <button type="submit"><i class="bi bi-plus-lg"></i> Cadastrar turma</button>
    <a href="<?= $base ?>/paginas/turmas.php">Cancelar</a>
</form>

<?php include(__DIR__ . '/../footer.php'); ?>
