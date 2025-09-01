<?php
$dbHost = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "why_news";

$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $noticia_id = $_GET['id']; // Certifique-se de validar e sanitizar isso

    // Consulta SQL para obter os detalhes da notícia com base no ID
    $consulta = $conn->prepare("SELECT * FROM news WHERE id = ?");
    $consulta->bind_param("i", $noticia_id);
    $consulta->execute();
    $resultado = $consulta->get_result();
    $noticia = $resultado->fetch_assoc();

    // Exibir um formulário de edição com os dados atuais
    ?>

    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar Notícia</title>
    </head>
    <body>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            color: #333;
        }

        form {
            max-width: 600px;
            margin: 20px auto;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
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
        <h2>Editar Notícia</h2>
        <form action="processar_edicao_noticia.php" method="post">
            <input type="hidden" name="id" value="<?php echo $noticia['id']; ?>">
            
            <label for="titulo">Título:</label>
            <input type="text" name="titulo" value="<?php echo $noticia['titulo']; ?>" required><br>

            <label for="descricao">Descrição:</label>
            <textarea name="descricao" required><?php echo $noticia['descricao']; ?></textarea><br>

            <label for="autor">Autor:</label>
            <input type="text" name="autor" value="<?php echo $noticia['autor']; ?>" required><br>

            <label for="imagem_url">URL da Imagem:</label>
            <input type="text" name="image_url" value="<?php echo $noticia['image_url']; ?>" required><br>

            <label for="creditos_imagem">Créditos da Imagem:</label>
            <input type="text" name="creditos_imagem" value="<?php echo $noticia['creditos_imagem']; ?>" required><br>

            <label for="conteudo">Matéria:</label>
            <textarea name="conteudo" required><?php echo $noticia['conteudo']; ?></textarea><br>

            <!-- Adicione outros campos conforme necessário para editar outras informações -->

            <input type="submit" value="Salvar Edições">
        </form>
    </body>
    </html>

    <?php
}

// Fechar a conexão
$conn->close();
?>
