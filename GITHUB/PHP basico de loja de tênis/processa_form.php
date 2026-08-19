<?php
$dsn = 'mysql:host=localhost;dbname=tenis_db;charset=utf8';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $marca = filter_input(INPUT_POST, 'marca', FILTER_SANITIZE_STRING);
    $tamanho = filter_input(INPUT_POST, 'tamanho', FILTER_VALIDATE_INT);
    $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);

    if ($nome && $marca && $tamanho && $preco) {
        $stmt = $pdo->prepare("INSERT INTO tenis (nome, marca, tamanho, preco) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $marca, $tamanho, $preco]);

        echo "<p>Tênis cadastrado com sucesso!</p>";
    } else {
        echo "<p>Erro nos dados enviados.</p>";
    }
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
