# 📋 Lista de Tarefas em PHP

Este projeto é um exemplo simples de aplicação em PHP que demonstra o uso de **funções** e **estruturas de repetição**.  
Foi desenvolvido como atividade prática para consolidar os conteúdos estudados em sala.

---

## 🚀 Objetivo
- Mostrar como criar funções em PHP para organizar o código.
- Utilizar estruturas de repetição (`foreach`) para percorrer listas.
- Implementar operações básicas de uma lista de tarefas: adicionar, exibir e remover.

---

## 🛠️ Funcionalidades
- **Adicionar tarefa**: insere uma nova tarefa na lista.
- **Exibir tarefas**: percorre a lista com `foreach` e mostra todas as tarefas.
- **Remover tarefa**: exclui uma tarefa pelo índice e reorganiza os elementos.

---

## 📂 Estrutura do Código
```php
<?php
// Função para adicionar uma tarefa
function adicionarTarefa($lista, $tarefa) {
    $lista[] = $tarefa;
    return $lista;
}

// Função para exibir todas as tarefas
function exibirTarefas($lista) {
    echo "Lista de Tarefas:\n";
    foreach ($lista as $indice => $tarefa) {
        echo ($indice + 1) . " - " . $tarefa . "\n";
    }
}

// Função para remover uma tarefa pelo índice
function removerTarefa($lista, $indice) {
    if (isset($lista[$indice])) {
        unset($lista[$indice]);
        $lista = array_values($lista); // reorganiza os índices
    }
    return $lista;
}

// Programa principal
$tarefas = [];
$tarefas = adicionarTarefa($tarefas, "Estudar PHP");
$tarefas = adicionarTarefa($tarefas, "Fazer exercício de loops");
$tarefas = adicionarTarefa($tarefas, "Criar mapa mental");

exibirTarefas($tarefas);

$tarefas = removerTarefa($tarefas, 1); // remove a segunda tarefa
echo "\nApós remover:\n";
exibirTarefas($tarefas);
?>
