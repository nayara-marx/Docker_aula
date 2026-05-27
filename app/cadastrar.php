<?php
$host = 'db';
$user = 'root';
$pass = 'secret';
$db   = 'cadastro';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Cria a tabela se não existir
$conn->query("CREATE TABLE IF NOT EXISTS pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    sobrenome VARCHAR(100),
    endereco VARCHAR(255)
)");

$nome      = $_POST['nome'];
$sobrenome = $_POST['sobrenome'];
$endereco  = $_POST['endereco'];

$sql = "INSERT INTO pessoas (nome, sobrenome, endereco) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nome, $sobrenome, $endereco);

if ($stmt->execute()) {
    echo "<h3>Cadastrado com sucesso!</h3>";
    echo "<a href='index.php'>Voltar</a> | <a href='listar.php'>Ver cadastros</a>";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>
