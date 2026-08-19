// Exibir a data atual
document.getElementById('data').textContent = `Data Atual: ${new Date().toLocaleDateString('pt-BR')}`;

// Validação do formulário
document.getElementById('form-tenis').addEventListener('submit', function (event) {
    const nome = document.getElementById('nome').value;
    const tamanho = document.getElementById('tamanho').value;

    if (nome.length < 3) {
        alert('O nome do tênis deve ter pelo menos 3 caracteres.');
        event.preventDefault();
    }

    if (tamanho < 30 || tamanho > 50) {
        alert('O tamanho deve estar entre 30 e 50.');
        event.preventDefault();
    }
});
