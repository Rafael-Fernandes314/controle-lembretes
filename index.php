
<?php
require_once "conexao.php";

$acao = $_POST['acao'] ?? '';

if ($acao == 'cadastrar') {

    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $data = $_POST['data_lembrete'];
    $horario = $_POST['horario'];

    $sql = "INSERT INTO lembretes
            (titulo, descricao, data_lembrete, horario)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $descricao, $data, $horario]);

    header("Location: index.php");
    exit;
}

if ($acao == 'editar') {

    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $data = $_POST['data_lembrete'];
    $horario = $_POST['horario'];

    $sql = "UPDATE lembretes
            SET titulo = ?, descricao = ?,
                data_lembrete = ?, horario = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $descricao, $data, $horario, $id]);

    header("Location: index.php");
    exit;
}

if ($acao == 'excluir') {

    $id = $_POST['id'];

    $sql = "DELETE FROM lembretes WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
}

if ($acao == 'concluir') {

    $id = $_POST['id'];

    $sql = "UPDATE lembretes
            SET status = CASE
                WHEN status = 'pendente' THEN 'concluido'
                ELSE 'pendente'
            END
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM lembretes
        ORDER BY data_lembrete ASC, horario ASC";

$stmt = $pdo->query($sql);
$lembretes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$editando = null;

if (isset($_GET['editar'])) {

    $id = $_GET['editar'];

    $stmt = $pdo->prepare("SELECT * FROM lembretes WHERE id = ?");
    $stmt->execute([$id]);

    $editando = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembretes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <header>
        <h1>Lembretes</h1>
        <p>Organize suas tarefas e compromissos.</p>
    </header>

    <section class="formulario">

        <h2>
            <?= $editando ? 'Editar lembrete' : 'Novo lembrete' ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="acao"
                   value="<?= $editando ? 'editar' : 'cadastrar' ?>">

            <?php if ($editando): ?>
                <input type="hidden" name="id"
                       value="<?= $editando['id'] ?>">
            <?php endif; ?>

            <label>Título</label>

            <input type="text" name="titulo"
                   placeholder="Digite o título"
                   value="<?= htmlspecialchars($editando['titulo'] ?? '') ?>"
                   required>

            <label>Descrição</label>

            <textarea name="descricao"
                      placeholder="Descreva seu lembrete"><?= htmlspecialchars($editando['descricao'] ?? '') ?></textarea>

            <label>Data</label>

            <input type="date" name="data_lembrete"
                   value="<?= $editando['data_lembrete'] ?? '' ?>"
                   required>

            <label>Horário</label>

            <input type="time" name="horario"
                   value="<?= isset($editando['horario']) ? substr($editando['horario'], 0, 5) : '' ?>"
                   required>

            <button type="submit">
                <?= $editando ? 'Salvar alterações' : 'Cadastrar lembrete' ?>
            </button>

            <?php if ($editando): ?>
                <a href="index.php" class="cancelar">Cancelar</a>
            <?php endif; ?>

        </form>

    </section>

    <section class="lista">

        <h2>Meus lembretes</h2>

        <?php if (count($lembretes) == 0): ?>

            <p>Nenhum lembrete cadastrado.</p>

        <?php endif; ?>

        <?php foreach ($lembretes as $l): ?>

            <div class="lembrete">

                <h3>
                    <?= htmlspecialchars($l['titulo']) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($l['descricao'] ?? '') ?>
                </p>

                <p>
                    Data:
                    <?= date('d/m/Y', strtotime($l['data_lembrete'])) ?>
                </p>

                <p>
                    Horário:
                    <?= substr($l['horario'], 0, 5) ?>
                </p>

                <p>
                    Status:
                    <strong>
                        <?= $l['status'] == 'pendente' ? 'Pendente' : 'Concluído' ?>
                    </strong>
                </p>

                <div class="acoes">

                    <a href="index.php?editar=<?= $l['id'] ?>">
                        Editar
                    </a>

                    <form method="POST">
                        <input type="hidden" name="acao" value="concluir">
                        <input type="hidden" name="id" value="<?= $l['id'] ?>">

                        <button type="submit">
                            <?= $l['status'] == 'pendente' ? 'Concluir' : 'Reabrir' ?>
                        </button>
                    </form>

                    <form method="POST"
                          onsubmit="return confirm('Deseja excluir este lembrete?')">

                        <input type="hidden" name="acao" value="excluir">
                        <input type="hidden" name="id" value="<?= $l['id'] ?>">

                        <button type="submit" class="excluir">
                            Excluir
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>
</body>
</html>