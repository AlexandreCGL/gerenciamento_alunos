<?php
// Inicia a sessão (onde vamos guardar os alunos)
session_start();

// Se ainda não existe a lista de alunos, cria um array vazio
if (!isset($_SESSION['alunos'])) {
    $_SESSION['alunos'] = [];
}

// Pega qual aba o usuário clicou (via URL)
// Ex: ?aba=cadastrar
$aba = $_GET['aba'] ?? 'home';

// Função que calcula a média do aluno
function media($a) {
    return ($a['nota1'] + $a['nota2']) / 2;
}

// Função que define se o aluno está aprovado ou reprovado
function situacao($a) {
    // Calcula frequência (considerando 100 aulas)
    $freq = 100 - $a['faltas'];

    // Regra de aprovação
    if (media($a) >= 7 && $freq >= 75) {
        return "Aprovado";
    }

    return "Reprovado";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Alunos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Sistema de Gerenciamento</h1>

<!-- MENU (abas do sistema) -->
<a href="?aba=cadastrar">Cadastrar</a> |
<a href="?aba=listar">Listar</a> |
<a href="?aba=buscar">Buscar</a> |
<a href="?aba=relatorios">Relatórios</a>

<hr>

<!-- ABA HOME -->
<?php if ($aba == 'home'): ?>
    <h2>Bem-vindo ao sistema</h2>
<?php endif; ?>


<!-- ABA CADASTRAR -->
<?php if ($aba == 'cadastrar'): ?>

    <h2>Cadastrar Aluno</h2>

    <!-- Formulário para enviar dados -->
    <form method="POST">
        Matrícula: <input name="matricula"><br>
        Nome: <input name="nome"><br>
        Nota1: <input name="nota1"><br>
        Nota2: <input name="nota2"><br>
        Faltas: <input name="faltas"><br>

        <!-- Botão envia os dados -->
        <button name="cadastrar">Cadastrar</button>
    </form>

    <?php
    // Se clicou no botão cadastrar
    if (isset($_POST['cadastrar'])) {

        // Adiciona o aluno no array da sessão
        $_SESSION['alunos'][] = [
            "matricula" => $_POST['matricula'],
            "nome" => $_POST['nome'],
            "nota1" => $_POST['nota1'],
            "nota2" => $_POST['nota2'],
            "faltas" => $_POST['faltas']
        ];

        echo "<p>Aluno cadastrado!</p>";
    }
    ?>

<?php endif; ?>


<!-- ABA LISTAR -->
<?php if ($aba == 'listar'): ?>

    <h2>Lista de Alunos</h2>

    <?php
    // Se não tiver alunos
    if (count($_SESSION['alunos']) == 0) {
        echo "Nenhum aluno cadastrado";
    }

    // Percorre todos os alunos
    foreach ($_SESSION['alunos'] as $i => $a) {

        // Mostra nome, média e situação
        echo "<b>{$a['nome']}</b>";
        echo " | Média: " . media($a);
        echo " | Situação: " . situacao($a);

        // Links para excluir e alterar
        echo " <a href='?aba=excluir&id=$i'>Excluir</a>";
        echo " <a href='?aba=alterar&id=$i'>Alterar</a>";

        echo "<br><br>";
    }
    ?>

<?php endif; ?>


<!-- ABA BUSCAR -->
<?php if ($aba == 'buscar'): ?>

    <h2>Buscar Aluno</h2>

    <!-- Formulário de busca -->
    <form method="POST">
        Matrícula: <input name="matricula">
        <button name="buscar">Buscar</button>
    </form>

    <?php
    // Quando clicar em buscar
    if (isset($_POST['buscar'])) {

        $encontrou = false;

        // Procura no array
        foreach ($_SESSION['alunos'] as $a) {

            if ($a['matricula'] == $_POST['matricula']) {

                echo "Nome: {$a['nome']}<br>";
                echo "Média: " . media($a) . "<br>";
                echo "Situação: " . situacao($a);

                $encontrou = true;
            }
        }

        // Se não achou
        if (!$encontrou) {
            echo "Aluno não encontrado";
        }
    }
    ?>

<?php endif; ?>


<!-- ABA ALTERAR -->
<?php if ($aba == 'alterar'): 

$id = $_GET['id']; // pega posição do aluno
$a = $_SESSION['alunos'][$id]; // pega dados do aluno

?>

    <h2>Alterar Aluno</h2>

    <!-- Formulário já preenchido -->
    <form method="POST">
        Nome: <input name="nome" value="<?= $a['nome'] ?>"><br>
        Nota1: <input name="nota1" value="<?= $a['nota1'] ?>"><br>
        Nota2: <input name="nota2" value="<?= $a['nota2'] ?>"><br>
        Faltas: <input name="faltas" value="<?= $a['faltas'] ?>"><br>
        <button name="salvar">Salvar</button>
    </form>

    <?php
    // Quando clicar em salvar
    if (isset($_POST['salvar'])) {

        // Atualiza os dados
        $_SESSION['alunos'][$id] = [
            "matricula" => $a['matricula'], // mantém matrícula
            "nome" => $_POST['nome'],
            "nota1" => $_POST['nota1'],
            "nota2" => $_POST['nota2'],
            "faltas" => $_POST['faltas']
        ];

        echo "Atualizado!";
    }
    ?>

<?php endif; ?>


<!-- ABA EXCLUIR -->
<?php if ($aba == 'excluir'): 

$id = $_GET['id']; // pega índice

unset($_SESSION['alunos'][$id]); // remove do array

?>

    <p>Aluno removido!</p>
    <a href="?aba=listar">Voltar</a>

<?php endif; ?>


<!-- ABA RELATÓRIOS -->
<?php if ($aba == 'relatorios'): ?>

    <h2>Relatórios</h2>

    <?php
    $total = count($_SESSION['alunos']); // quantidade
    $soma = 0;
    $maior = null;
    $menor = null;

    // Percorre todos
    foreach ($_SESSION['alunos'] as $a) {

        $m = media($a);
        $soma += $m;

        // maior média
        if ($maior == null || $m > media($maior)) {
            $maior = $a;
        }

        // menor média
        if ($menor == null || $m < media($menor)) {
            $menor = $a;
        }
    }

    // média geral
    $mediaGeral = $total > 0 ? $soma / $total : 0;

    echo "Total de alunos: $total <br>";
    echo "Média da turma: $mediaGeral <br><br>";

    if ($maior) echo "Maior média: {$maior['nome']}<br>";
    if ($menor) echo "Menor média: {$menor['nome']}<br>";

    echo "<h3>Aprovados</h3>";
    foreach ($_SESSION['alunos'] as $a) {
        if (situacao($a) == "Aprovado") {
            echo $a['nome'] . "<br>";
        }
    }

    echo "<h3>Reprovados</h3>";
    foreach ($_SESSION['alunos'] as $a) {
        if (situacao($a) == "Reprovado") {
            echo $a['nome'] . "<br>";
        }
    }
    ?>

<?php endif; ?>

</body>
</html>