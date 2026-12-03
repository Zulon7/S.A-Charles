<?php
    /**
     * Campo de busca de alunos: o professor digita e aparecem sugestões (o JavaScript está em recursos/script.js).
     * Os alunos escolhidos vão para o formulário como alunos[] (um <input type="hidden"> para cada um).
     * Usado em paginas/nova_turma.php e paginas/turma.php, sempre dentro de um <form>.
     * @var array  $alunos_busca  alunos que podem aparecer nas sugestões (id, nome, email)
     * @var string $rotulo_busca  texto antes do contador, ex: "Alunos"
     * @var string $texto_nenhum  mensagem quando ninguém foi escolhido ainda
     */
?>
<label for="busca-aluno"><?= $rotulo_busca ?> (<span id="total-escolhidos">0</span>)</label>

<!-- data-alunos leva a lista de alunos em JSON para o JavaScript -->
<div class="busca-alunos" data-alunos="<?= htmlspecialchars(json_encode($alunos_busca)) ?>">
    <input type="text" id="busca-aluno" placeholder="Digite o nome ou email do aluno" autocomplete="off">
    <!-- As sugestões aparecem aqui enquanto o professor digita -->
    <ul class="busca-sugestoes" hidden></ul>
</div>

<!-- Os alunos escolhidos aparecem aqui. Cada um leva um <input type="hidden" name="alunos[]">,
     então o PHP recebe a lista em $_POST['alunos'] -->
<ul class="alunos-escolhidos"></ul>
<p class="turmas-vazio" id="nenhum-aluno"><?= $texto_nenhum ?></p>
