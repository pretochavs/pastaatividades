<?php include 'includes/header.php'; ?>

<main>
    <h2>Bem-vindo à Loja de Tênis</h2>
    <p id="data"></p>
    <p>Encontre os melhores tênis aqui!</p>
</main>

<?php include 'includes/footer.php'; ?>

<main>
    <h2>Lista de Tênis Cadastrados</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Marca</th>
            <th>Tamanho</th>
            <th>Preço</th>
            <th>Data</th>
        </tr>
        <?php
        $pdo = new PDO($dsn, $user, $pass);
        $stmt = $pdo->query("SELECT * FROM tenis");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nome']}</td>
                <td>{$row['marca']}</td>
                <td>{$row['tamanho']}</td>
                <td>{$row['preco']}</td>
                <td>{$row['data_cadastro']}</td>
            </tr>";
        }
        ?>
    </table>
</main>
