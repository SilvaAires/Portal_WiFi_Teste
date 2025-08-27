<?php
    include_once __DIR__ . '/../Rotas/Constantes.php';
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Senha</title>

    <!-- Bootstrap + Material Icons -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estilo.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Redefinir Senha</h1>
        <br>

        <form id="formRedefinirSenha" method="post" action="#">
            <div class="form-group text-center">
                <div class="form-row justify-content-center">
                    <div class="col-md-6">
                        <label for="novaSenha">Nova Senha</label>
                        <input type="password" name="novaSenha" id="novaSenha" class="form-control" required>

                        <label for="confirmarSenha">Confirmar Nova Senha</label>
                        <input type="password" name="confirmarSenha" id="confirmarSenha" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-group text-center">
                <button type="submit" class="btn btn-primary mt-2">Salvar Nova Senha</button>
            </div>

            <div id="mensagemErro" class="mt-4 text-danger"></div>
            <div id="mensagemSucesso" class="mt-4 text-success"></div>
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
