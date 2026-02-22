<?php
$host     = "127.0.0.1";
$porta    = 32769; // substitua pela porta retornada pelo "docker port mysql-temp 3306"
$usuario  = "root";
$senha    = "senha123";
$banco    = "meubanco";

$conn = new mysqli(hostname: $host, username: $usuario, password: $senha, database: $banco, port: $porta);

if ($conn->connect_error) {
    die("Falha ao conectar com o banco" . $conn->connect_error);
}


// criacao da tarefa
//

$tarefas = [];

// criação de tarefas
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST["descricao"])) {
    $descricao = $conn->real_escape_string($_POST["descricao"]);

    $sqlInsert = "INSERT INTO tarefas (descricao) VALUES ('$descricao')";

    if ($conn->query($sqlInsert) === TRUE) {
        header("Location: 6_todo_crud.php");
        exit;
    }
}

// deletendo
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);

    $sqlDelete = "DELETE FROM tarefas WHERE id = $id";

    if ($conn->query($sqlDelete) === TRUE) {
        header("Location: 6_todo_crud.php");
        exit;
    }
}
// regatando as tarefas
$sqlSelect = "SELECT * FROM tarefas ORDER BY data_criacao DESC";
$result = $conn->query($sqlSelect);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tarefas[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de tarefas</title>
</head>

<body>

    <form action="6_todo_crud.php" method="POST">
        <input type="text" placeholder="Descrição da tarefa" name="descricao" id="descricao">
        <button type="submit">adicionar</button>
    </form>

    <h2>Suas tarefas</h2>

    <?php if (!empty($tarefas)): ?>
        <ul>
            <?php foreach ($tarefas as $tarefa): ?>
                <li>
                    <?php echo $tarefa['descricao']; ?>
                    <a href="6_todo_crud.php?delete=<?php echo $tarefa['id'] ?>">excluir</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>não há tarefas</p>
    <?php endif; ?>
</body>

</html>