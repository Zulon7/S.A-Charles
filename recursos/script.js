function close_element(target) {
    if(typeof(target) != 'string') return;
    // Array.from copia a lista: getElementsByClassName é "viva" e encolhe
    // a cada remove(), o que fazia o for pular elementos
    const elements = Array.from(document.getElementsByClassName(target));

    for (const element of elements) {
        element.remove();
    }
}


// ===== Busca de alunos no cadastro de turma (paginas/nova_turma.php) =====
// O professor digita e aparecem os alunos que combinam com o texto.
// Ao clicar em um (ou apertar Enter), ele vai para a lista de escolhidos.
document.addEventListener('DOMContentLoaded', function () {
    const caixa = document.querySelector('.busca-alunos');
    if (!caixa) return; // esta página não tem a busca

    const alunos = JSON.parse(caixa.dataset.alunos); // [{id, nome, email}, ...]
    const campo = document.getElementById('busca-aluno');
    const sugestoes = caixa.querySelector('.busca-sugestoes');
    const escolhidos = document.querySelector('.alunos-escolhidos');
    const nenhum = document.getElementById('nenhum-aluno');
    const total = document.getElementById('total-escolhidos');

    // Tira acentos e deixa em minúsculas, assim "joao" encontra "João"
    function simplificar(texto) {
        return texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
    }

    // Ids dos alunos que já estão na lista de escolhidos
    function ids_escolhidos() {
        return Array.from(escolhidos.querySelectorAll('input')).map(function (input) {
            return input.value;
        });
    }

    // Atualiza o contador "Alunos (N)" e a mensagem de lista vazia
    function atualizar_total() {
        const quantidade = escolhidos.children.length;
        total.textContent = quantidade;
        nenhum.hidden = quantidade > 0;
    }

    // O primeiro aluno da lista de sugestões, que o Enter escolhe
    let primeira_sugestao = null;

    // Mostra até 8 alunos que combinam com o que foi digitado (e que ainda não foram escolhidos)
    function mostrar_sugestoes() {
        const texto = simplificar(campo.value.trim());
        sugestoes.innerHTML = '';
        primeira_sugestao = null;

        if (texto == '') {
            sugestoes.hidden = true;
            return;
        }

        const ja_escolhidos = ids_escolhidos();
        const encontrados = alunos.filter(function (aluno) {
            return !ja_escolhidos.includes(String(aluno.id))
                && (simplificar(aluno.nome).includes(texto) || simplificar(aluno.email).includes(texto));
        }).slice(0, 8);

        primeira_sugestao = encontrados[0] || null;

        if (encontrados.length == 0) {
            const item = document.createElement('li');
            item.className = 'sugestao-vazia';
            item.textContent = 'Nenhum aluno encontrado';
            sugestoes.appendChild(item);
        }

        for (const aluno of encontrados) {
            const item = document.createElement('li');
            // textContent (e não innerHTML) para o nome nunca virar HTML
            item.textContent = aluno.nome + ' ';
            const email = document.createElement('small');
            email.textContent = aluno.email;
            item.appendChild(email);

            // mousedown em vez de click: acontece antes do campo perder o foco
            item.addEventListener('mousedown', function (evento) {
                evento.preventDefault();
                adicionar(aluno);
            });
            sugestoes.appendChild(item);
        }

        sugestoes.hidden = false;
    }

    // Coloca o aluno na lista de escolhidos, com um botão para tirar
    function adicionar(aluno) {
        const item = document.createElement('li');

        const icone = document.createElement('i');
        icone.className = 'bi bi-person';
        item.appendChild(icone);

        const nome = document.createElement('span');
        nome.textContent = aluno.nome;
        item.appendChild(nome);

        const email = document.createElement('small');
        email.textContent = aluno.email;
        item.appendChild(email);

        // É este campo escondido que vai para o PHP quando o formulário é enviado
        const escondido = document.createElement('input');
        escondido.type = 'hidden';
        escondido.name = 'alunos[]';
        escondido.value = aluno.id;
        item.appendChild(escondido);

        const tirar = document.createElement('button');
        tirar.type = 'button'; // senão o botão enviaria o formulário
        tirar.title = 'Tirar da turma';
        tirar.innerHTML = '<i class="bi bi-x-lg"></i>';
        tirar.addEventListener('click', function () {
            item.remove();
            atualizar_total();
        });
        item.appendChild(tirar);

        escolhidos.appendChild(item);
        atualizar_total();

        // Limpa a busca para o próximo aluno
        campo.value = '';
        sugestoes.hidden = true;
        campo.focus();
    }

    campo.addEventListener('input', mostrar_sugestoes);

    campo.addEventListener('keydown', function (evento) {
        if (evento.key == 'Enter') {
            // Enter escolhe a primeira sugestão, em vez de enviar o formulário
            evento.preventDefault();
            if (primeira_sugestao && !sugestoes.hidden) adicionar(primeira_sugestao);
        } else if (evento.key == 'Escape') {
            sugestoes.hidden = true;
        }
    });

    // Fecha as sugestões ao clicar fora do campo
    campo.addEventListener('blur', function () {
        sugestoes.hidden = true;
    });
    campo.addEventListener('focus', mostrar_sugestoes);

    atualizar_total();
});
