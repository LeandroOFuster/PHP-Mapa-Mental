<?php
function adicionarTarefa($lista, $tarefa) {
    $lista[] = $tarefa;
    return $lista;
}

function exibirTarefas($lista) {
    echo "Lista de Tarefas:\n";
    foreach ($lista as $indice => $tarefa) {
        echo ($indice + 1) . " - " . $tarefa . "\n";
    }
}

function removerTarefa($lista, $indice) {
    if (isset($lista[$indice])) {
        unset($lista[$indice]);
        $lista = array_values($lista); // reorganiza os índices
    }
    return $lista;
}

$tarefas = [];
$tarefas = adicionarTarefa($tarefas, "Estudar PHP");
$tarefas = adicionarTarefa($tarefas, "Fazer exercício de loops");
$tarefas = adicionarTarefa($tarefas, "Criar mapa mental");

exibirTarefas($tarefas);

$tarefas = removerTarefa($tarefas, 1); // remove a segunda tarefa
echo "\nApós remover:\n";
exibirTarefas($tarefas);
?>
