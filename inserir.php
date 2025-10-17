<?php
$pageTitle = "Cadastrar Usuário"; 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_aula";

// Lógica de Processamento do Formulário (CREATE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Conecta ao Banco de Dados
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

    // 2. Recebe e Sanitiza os dados do formulário
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);

    // 3. Prepara a Consulta SQL (Usando Prepared Statements para segurança!)
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
    
    // 'ss' indica que os dois parâmetros são strings
    $stmt->bind_param("ss", $nome, $email);

    // 4. Executa a Consulta
    if ($stmt->execute()) {
        $message = "Novo usuário inserido com sucesso!";
        $message_type = "success";
    } else {
        $message = "Erro ao inserir: " . $stmt->error;
        $message_type = "error";
    }

    // 5. Fecha Statement e Conexão
    $stmt->close();
    $conn->close();

    // Redireciona de volta para a tela principal para ver o resultado
    header("Location: index.php?message=" . urlencode($message) . "&type=" . $message_type);
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="inserir.css"> 
</head>
<body>
    <div class="container">
        <h1><?php echo $pageTitle; ?></h1>
        <form action="inserir.php" method="post">
            
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
            
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>
            
            <div class="button-group">
                <a href="index.php">Voltar para o Menu Principal</a>
                
                <button type="submit">Gravar</button>
                <a href="index.php">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>