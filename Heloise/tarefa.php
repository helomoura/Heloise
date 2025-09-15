<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Tarefas</title>
</head>
<body>
    <div class="container">
        <h2>Cadastro de Tarefas</h2>

        <form action="cadastro_tarefas.php" method="POST">
            <label for="titulo">Título da Tarefa:</label>
            <input type="text" id="titulo" name="titulo" required>

            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" required></textarea>

            <button type="submit" name="register_task">Cadastrar Tarefa</button>
        </form>

        <a href="index.php">Voltar ao Cadastro de Usuário</a>
    </div>
</body>
</html>