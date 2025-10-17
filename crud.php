<?php
// Arquivo de processamento de ações CRUD
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_aula";

// Verifica se a ação e o ID foram passados na URL
if (isset($_GET['action']) && isset($_GET['id'])) {
    
    $action = $_GET['action'];
    $id = intval($_GET['id']); // Converte o ID para inteiro para segurança

    // 1. Conecta ao Banco de Dados
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }
    
    $message = "";
    $message_type = "";

    // Lógica de Exclusão (DELETE)
    if ($action == 'delete' && $id > 0) {
        // Usa Prepared Statement para segurança
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id); // 'i' indica que o parâmetro é um inteiro

        if ($stmt->execute()) {
            $message = "Usuário ID $id excluído com sucesso!";
            $message_type = "success";
        } else {
            $message = "Erro ao excluir: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    } 
    
    // Futura Lógica de Atualização (UPDATE) viria aqui, se necessário

    // Fecha Conexão
    $conn->close();
    
    // Redireciona para a tela principal
    header("Location: index.php?message=" . urlencode($message) . "&type=" . $message_type);
    exit();

} else {
    // Se a ação não foi especificada corretamente, redireciona para a página principal
    header("Location: index.php");
    exit();
}
?>