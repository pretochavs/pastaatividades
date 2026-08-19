<?php include 'includes/header.php'; ?>

<main>
    <h2>Cadastro de Tênis</h2>
    <form id="form-tenis" action="processa_form.php" method="post">
        <label for="nome">Nome do Tênis:</label>
        <input type="text" id="nome" name="nome" required>
        
        <label for="marca">Marca:</label>
        <input type="text" id="marca" name="marca" required>
        
        <label for="tamanho">Tamanho:</label>
        <input type="number" id="tamanho" name="tamanho" min="30" max="50" required>
        
        <label for="preco">Preço:</label>
        <input type="number" id="preco" name="preco" step="0.01" required>
        
        <button type="submit">Cadastrar</button>
    </form>
</main>

<?php include 'includes/footer.php'; ?>
