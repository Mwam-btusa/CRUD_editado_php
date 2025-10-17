<?php
$pageTitle = "Editar Usuário";
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_aula";

// 1. Conexão com o Banco de Dados
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$id = 0;
$nome = '';
$email = '';
$message = '';
$message_type = '';

// --- Lógica de Processamento do Formulário (POST - UPDATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recebe e sanitiza os dados
    $id = intval($_POST['id']);
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);

    // Prepara e executa o UPDATE (Prepared Statement)
    $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nome, $email, $id); // 'ssi' -> 2 strings, 1 integer

    if ($stmt->execute()) {
        $message = "Usuário ID $id atualizado com sucesso!";
        $message_type = "success";
    } else {
        $message = "Erro ao atualizar: " . $stmt->error;
        $message_type = "error";
    }

    $stmt->close();
    
    // Redireciona de volta para a tela principal
    header("Location: index.php?message=" . urlencode($message) . "&type=" . $message_type);
    exit();
}

// --- Lógica de Carregamento dos Dados (GET - Read/Load) ---
// Verifica se o ID foi passado na URL para carregar os dados
if (isset($_GET['id']) && $_GET['id'] > 0) {
    $id = intval($_GET['id']);

    // Prepara e executa a busca
    $stmt = $conn->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $nome = $row['nome']; // Variável $nome e $email populada para o formulário
        $email = $row['email'];
    } else {
        // Se o usuário não for encontrado
        $conn->close();
        header("Location: index.php?message=" . urlencode("Usuário não encontrado.") . "&type=error");
        exit();
    }
    $stmt->close();
} else {
    // Se o ID não foi passado na URL
    $conn->close();
    header("Location: index.php?message=" . urlencode("ID de usuário inválido.") . "&type=error");
    exit();
}
// A conexão permanece aberta para ser fechada no final do arquivo

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . " | " . htmlspecialchars($nome); ?></title>
    <link rel="stylesheet" href="editar.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $pageTitle . ": " . htmlspecialchars($nome); ?></h1>
        
        <form action="editar.php" method="post">
            
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required>
            
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            
            <div class="button-group">
                <a href="index.php">Voltar para o Menu Principal</a>
                
                <button type="submit">Salvar Alterações</button>
                
                <a href="index.php">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
<?php
// Fecha a conexão após a exibição da página
$conn->close(); 
?>