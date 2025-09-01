<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
        }
        .noticia {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
        }

        .noticia img {
            max-width: 80%; /* Reduzimos o tamanho da imagem para 80% da largura do contêiner pai */
            height: auto;
            margin-top: 10px;
            margin-bottom: 10px;
            display: block; /* Isso ajuda a centralizar a imagem */
            margin-left: auto;
            margin-right: auto;
        }
        h2 {
            color: #333;
        }

        form {
            max-width: 600px;
            margin: 20px 0;
        }

        label {
            display: block;
            margin: 10px 0;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h2>Adicionar Matéria</h2>
    <form action="processo_noticia.php" method="post">
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" required>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" required></textarea>

        <label for="autor">Autor:</label>
        <input type="text" name="autor" required>

        <label for="imagem_url">URL da Imagem:</label>
        <input type="text" name="imagem_url" required>

        <label for="creditos_imagem">Créditos da Imagem:</label>
        <input type="text" name="creditos_imagem" required>

        <label for="conteudo">Matéria:</label>
        <textarea name="conteudo" required></textarea>

        <input type="submit" value="Adicionar Matéria">
        
    </form>

    <h2>Notícias Adicionadas</h2>

<?php
// Recuperar e exibir notícias adicionadas
$dbHost = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "why_news";

$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$consulta_noticias = $conn->query("SELECT * FROM news ORDER BY data_publicacao DESC");

if (!$consulta_noticias) {
    die("Erro na consulta: " . $conn->error);
}

while ($noticia = $consulta_noticias->fetch_assoc()) {
    echo "<div class='noticia'>";
    echo "<h3>{$noticia['titulo']}</h3>";
    echo "<p>{$noticia['descricao']}</p>";
    echo "<p>Por: {$noticia['autor']}</p>";
    echo "<p>Data de Publicação: {$noticia['data_publicacao']}</p>";
    echo "<img src='{$noticia['image_url']}' alt='Descrição da imagem' class='custom-image'>";
    echo "<p>{$noticia['conteudo']}</p>";
    echo "<h6>Créditos: {$noticia['creditos_imagem']}</h6>";
    // Botões de ação
echo "<form action='editar_news.php' method='get'>";
echo "<input type='hidden' name='id' value='{$noticia['id']}'>";
echo "<input type='submit' value='Editar'>";
echo "</form>";

echo "<form action='excluir_noticia.php' method='post'>";
echo "<input type='hidden' name='id' value='{$noticia['id']}'>";
echo "<input type='submit' value='Excluir'>";
    echo "</div>";
    
}

// Fechar a conexão
$conn->close();
?>
</body>
</html>
