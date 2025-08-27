<?php
    include_once __DIR__ . '/../Rotas/Constantes.php';
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="pt-br"> <!-- Corrigido idioma -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap + Material Icons -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estilo.css"> <!-- padronizado nome da pasta -->
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Login</h1>
        <br>

        <form id="formLogin" method="post" action="#">
            <div class="form-group text-center">
                <label for="login"><b>Identificadores</b></label>
                <div class="form-row justify-content-center">
                    <div class="col-md-6">
                        <label for="login">Login</label>
                        <input type="text" name="login" id="login" class="form-control" required>

                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-group text-center">
                <button type="submit" class="btn btn-primary mt-2">Entrar</button>
                <br> 
            </div>

            <div id="mensagemErro" class="mt-4 text-danger"></div>
        </form>
    </div>

    <!-- JS -->
    <script src="<?=HOME?>src/View/Js/jquery-3.7.1.min.js"></script>
    <script src="<?=HOME?>src/View/Js/toast.js"></script>
    <script src="<?=HOME?>src/View/Js/comandosAjax.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
