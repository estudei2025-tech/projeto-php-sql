<?php
require_once 'BibliotecaManager.php';
$manager = new BibliotecaManager();

$mensagemResultado = "";
$classeMensagem = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'emprestar') {
    $usuarioId = filter_input(INPUT_POST, 'usuario_id', FILTER_VALIDATE_INT);
    $livroId = filter_input(INPUT_POST, 'livro_id', FILTER_VALIDATE_INT);

    if ($usuarioId && $livroId) {
        $resultado = $manager->registrarEmprestimo($usuarioId, $livroId);
        $mensagemResultado = $resultado['mensagem'];
        $classeMensagem = $resultado['sucesso'] ? "alerta-sucesso" : "alerta-erro";
    } else {
        $mensagemResultado = "Dados do formulário inválidos.";
        $classeMensagem = "alerta-erro";
    }
}


$livrosCadastrados = $manager->buscarLivrosPorTitulo("");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gerenciamento de Biblioteca</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; color: #333; }
        h1, h2 { color: #2c3e50; }
        .container { max-width: 900px; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .formulario { display: flex; gap: 15px; margin-bottom: 30px; align-items: flex-end; }
        .campo { display: flex; flex-direction: column; gap: 5px; }
        select, button { padding: 10px; border-radius: 4px; border: 1px solid #ccc; font-size: 14px; }
        button { background-color: #27ae60; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #219150; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .alerta { padding: 15px; margin-bottom: 20px; border-radius: 4px; font-weight: bold; }
        .alerta-sucesso { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alerta-erro { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<div class="container">
    <h1>Gerenciamento de Biblioteca</h1>
    <p>Demonstração Prática de Conexão Segura, Logs e Controle de Transações Relacionais em PHP/PDO.</p>
    
    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    <?php if (!empty($mensagemResultado)): ?>
        <div class="alerta <?= $classeMensagem ?>">
            <?= htmlspecialchars($mensagemResultado) ?>
        </div>
    <?php endif; ?>

    <h2>Simular Novo Empréstimo (Operação Transacional)</h2>
    <form class="formulario" method="POST" action="">
        <input type="hidden" name="acao" value="emprestar">
        
        <div class="campo">
            <label for="usuario_id">Selecione o Usuário (Leitor):</label>
            <select name="usuario_id" id="usuario_id" required>
                <option value="1">João Silva (ID: 1)</option>
                <option value="2">Maria Oliveira (ID: 2)</option>
            </select>
        </div>

        <div class="campo">
            <label for="livro_id">Selecione o Livro:</label>
            <select name="livro_id" id="livro_id" required>
                <?php foreach ($livrosCadastrados as $livro): ?>
                    <option value="<?= $livro['id'] ?>">
                        <?= htmlspecialchars($livro['titulo']) ?> (Disponível: <?= $livro['quantidade_disponivel'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit">Confirmar Empréstimo</button>
    </form>

    <h2>Livros em Catálogo (Consulta Otimizada via Índice)</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>ISBN (Unique Key)</th>
                <th>Qtd. Disponível</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livrosCadastrados as $livro): ?>
                <tr>
                    <td><?= $livro['id'] ?></td>
                    <td><strong><?= htmlspecialchars($livro['titulo']) ?></strong></td>
                    <td><?= htmlspecialchars($livro['autor']) ?></td>
                    <td><code><?= htmlspecialchars($livro['isbn']) ?></code></td>
                    <td><?= $livro['quantidade_disponivel'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>