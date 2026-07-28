<?php
echo "<h1>Adicionar Usuarios do Banco de Dados</h1>";
?> 


<form method="POST" action="inserir.php">
    <label for="nome">Nome:</label>
    <input type="text" name="nome" required><br><br>

    <label for="username">Username:</label>
    <input type="text" name="username" required><br><br>

    <label for="passwd">Password:</label>
    <input type="password" name="passwd" required><br><br>

    <input type="submit" value="Adicionar Usuario">
</form>

<?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $username = $_POST["username"];
        $passwd = $_POST["passwd"];

        $hashed_passwd = password_hash($passwd, PASSWORD_DEFAULT);

        require_once 'conexao.php';

        $sql = "INSERT INTO usuarios (nome, username, passwd) VALUES ('$nome', '$username', '$hashed_passwd')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "Usuário adicionado com sucesso!";
            echo "<br><a href='http://localhost:8080/listar.php'>Voltar para a lista de usuários</a>";
        } else {
            echo "Erro ao adicionar usuário: " . mysqli_error($conn);
        }
 
    }


?> 



