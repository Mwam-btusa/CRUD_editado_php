<?php
// Título da página
$pageTitle = "Projeto CRUD PHP | Usuários";

// --- Configurações do Banco de Dados ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_aula";

// --- Conexão com o Banco de Dados ---
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// --- Consulta SQL ---
// Seleciona todos os dados da tabela 'usuarios'
$sql = "SELECT id, nome, email FROM usuarios";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $pageTitle; ?></h1>

        <?php
        // Verifica se uma mensagem foi passada pela URL (após inserir, editar ou excluir)
        if (isset($_GET['message']) && isset($_GET['type'])) {
            $msg = htmlspecialchars($_GET['message']);
            $type = htmlspecialchars($_GET['type']);
            
            // A classe CSS 'alert' e a classe dinâmica ('success' ou 'error')
            // podem ser usadas para estilizar a mensagem no seu arquivo style.css
            echo "<div class='alert $type'>$msg</div>";
        }
        ?>

        <p>
            <a href="inserir.php" class="button primary">Inserir Novo Usuário</a>
        </p>

        <?php
        // --- Exibição dos Dados ---
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Ações</th></tr></thead>"; // Coluna 'Ações'
            echo "<tbody>";

            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                
                // Coluna 'Ações' com botões para Editar e Excluir
                echo "<td>";
                // Link de Edição (Envia o ID do usuário para a página de edição)
                echo "<a href='editar.php?id=" . $row["id"] . "' class='button edit'>Editar</a> ";
                // Link de Exclusão (Envia o ID e uma confirmação via JavaScript)
                echo "<a href='crud.php?action=delete&id=" . $row["id"] . "' class='button delete' onclick=\"return confirm('Tem certeza que deseja excluir este usuário?');\">Excluir</a>";
                echo "</td>";

                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p class='no-results'>Nenhum resultado encontrado.</p>";
        }

        // --- Fechar a Conexão ---
        $conn->close();
        ?>
    </div>
</body>
</html>