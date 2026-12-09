
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Abrir Chamado</title></head>
<body>
    <h1>Novo Chamado Técnico</h1>
    <?php if (!empty($erros)): ?>
        <ul style="color: red;">
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="?url=chamado/salvar" method="POST">
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?= htmlspecialchars($dadosAntigos['titulo'] ?? '') ?>"><br><br>

        <label>Prioridade:</label><br>
        <select name="prioridade">
            <option value="Baixa">Baixa</option>
            <option value="Media" selected>Média</option>
            <option value="Alta">Alta</option>
        </select><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao"><?= htmlspecialchars($dadosAntigos['descricao'] ?? '') ?></textarea><br><br>

        <button type="submit">Registrar Chamado</button>
    </form>
</body>
</html>