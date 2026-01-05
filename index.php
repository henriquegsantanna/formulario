<?php
    $mensagemSucesso = "";
    if(isset($_POST['submit']))

    {

        include_once('config.php');

        $nome = $_POST['nome'];
        $data_nasc = $_POST['data_nasc'];
        $cpf = $_POST['cpf'];
        $sexo = $_POST['sexo'];
        $endereco = $_POST['endereco'];
        $celular = $_POST['celular'];
        $email = $_POST['email'];

        $result = mysqli_query($conexao, "INSERT INTO cadastros(nome,data_nasc,cpf,sexo,endereco,celular,email) 
        VALUES ('$nome','$data_nasc','$cpf','$sexo','$endereco','$celular','$email')");

        if($result) {
            $mensagemSucesso = "Cadastro realizado com sucesso!";
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Formulário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form id="formCadastro" method="POST">
    <h2>Cadastro de Usuário</h2>
    <input type="text" id="nome" name="nome" placeholder="Nome Completo" required>
    <input type="date" id="data_nasc" name="data_nasc" required>    
    <input type="text" id="cpf" name="cpf" placeholder="CPF (somente números)" maxlength="11" required>
    
    <div class="radio-group">
        <label>Sexo:</label>
        <input type="radio" id="masc" name="sexo" value="Masculino">
        <label for="masc">Masculino</label>
        <input type="radio" id="fem" name="sexo" value="Feminino">
        <label for="fem">Feminino</label>
    </div>

    <input type="text" id="endereco" name="endereco" placeholder="Endereço" required>
    <input type="tel" id="celular" name="celular" placeholder="Celular (DDD + Número)" required>
    <input type="email" id="email" name="email" placeholder="E-mail" required>
    
    <button type="submit" name="submit" id="submit">Enviar Cadastro</button>
    <?php 
        if ($mensagemSucesso != "") {
            echo '<div class="alerta-sucesso">' . $mensagemSucesso . '</div>';
        }
    ?>
</form>

    <script src="script.js"></script>
</body>
</html>