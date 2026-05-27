<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 50px auto; }
        input { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>Cadastro de Pessoas</h2>
    <form action="cadastrar.php" method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Sobrenome:</label>
        <input type="text" name="sobrenome" required>

        <label>Endereço:</label>
        <input type="text" name="endereco" required>

        <button type="submit">Cadastrar</button>
    </form>
    <br>
    <a href="listar.php">Ver cadastros</a>
</body>
</html>
